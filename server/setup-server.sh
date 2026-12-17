#!/usr/bin/env bash
# MAVE: prepares a fresh Ubuntu 22.04/24.04 server (Oracle Cloud Always Free) for WordPress.
# Installs Nginx + PHP + MariaDB + WP-CLI, creates the database, downloads WordPress.
#
# Usage (on the server, as a sudo user):
#   sudo DOMAIN=mavestore.com bash setup-server.sh
#
# Optional, to bring the store from Studio in the same run:
#   sudo DOMAIN=mavestore.com DB_DUMP=/home/ubuntu/mave-db.sql WP_CONTENT=/home/ubuntu/wp-content \
#        OLD_URL=http://localhost:8881 bash setup-server.sh
#
# Database password is generated and saved to /root/mave-credentials.txt (readable by root only).
set -euo pipefail

: "${DOMAIN:?Set DOMAIN, for example DOMAIN=mavestore.com}"
WEBROOT="/var/www/mave"
DB_NAME="mave"
DB_USER="mave"
CRED_FILE="/root/mave-credentials.txt"

[ "$(id -u)" -eq 0 ] || { echo "Run with sudo"; exit 1; }
export DEBIAN_FRONTEND=noninteractive

echo "==> 1/8 Swap (the free 1 GB machines need it)"
if ! swapon --show | grep -q /swapfile; then
  fallocate -l 2G /swapfile && chmod 600 /swapfile && mkswap /swapfile && swapon /swapfile
  grep -q '/swapfile' /etc/fstab || echo '/swapfile none swap sw 0 0' >> /etc/fstab
fi

echo "==> 2/8 Packages"
apt-get update -y
apt-get install -y nginx mariadb-server unzip curl certbot python3-certbot-nginx \
  rsync php-fpm php-mysql php-curl php-gd php-intl php-mbstring php-xml php-zip php-bcmath php-imagick
PHP_VER="$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')"
PHP_SOCK="/run/php/php${PHP_VER}-fpm.sock"

echo "==> 3/8 Firewall (Oracle images block 80/443 in iptables by default)"
for port in 80 443; do
  iptables -C INPUT -p tcp --dport "$port" -m state --state NEW -j ACCEPT 2>/dev/null \
    || iptables -I INPUT 6 -p tcp --dport "$port" -m state --state NEW -j ACCEPT
done
if command -v netfilter-persistent >/dev/null; then netfilter-persistent save; fi
echo "    Also open ports 80 and 443 in the Oracle console: VCN > Security List > Ingress Rules."

echo "==> 4/8 PHP limits"
PHP_INI="/etc/php/${PHP_VER}/fpm/php.ini"
sed -i -e 's/^upload_max_filesize.*/upload_max_filesize = 64M/' \
       -e 's/^post_max_size.*/post_max_size = 64M/' \
       -e 's/^memory_limit.*/memory_limit = 256M/' \
       -e 's/^max_execution_time.*/max_execution_time = 120/' "$PHP_INI"
systemctl restart "php${PHP_VER}-fpm"

echo "==> 5/8 Database"
if [ -f "$CRED_FILE" ]; then
  DB_PASS="$(grep '^DB_PASS=' "$CRED_FILE" | cut -d= -f2-)"
else
  DB_PASS="$(openssl rand -base64 24 | tr -d '/+=')"
  umask 077; printf 'DB_NAME=%s\nDB_USER=%s\nDB_PASS=%s\n' "$DB_NAME" "$DB_USER" "$DB_PASS" > "$CRED_FILE"
fi
mysql <<SQL
CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
ALTER USER '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON \`${DB_NAME}\`.* TO '${DB_USER}'@'localhost';
FLUSH PRIVILEGES;
SQL

echo "==> 6/8 WP-CLI and WordPress"
if ! command -v wp >/dev/null; then
  curl -fsSL -o /usr/local/bin/wp https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
  chmod +x /usr/local/bin/wp
fi
WP="wp --path=${WEBROOT} --allow-root"
mkdir -p "$WEBROOT"
[ -f "$WEBROOT/wp-includes/version.php" ] || $WP core download --locale=ar
if [ ! -f "$WEBROOT/wp-config.php" ]; then
  $WP config create --dbname="$DB_NAME" --dbuser="$DB_USER" --dbpass="$DB_PASS" --dbcharset=utf8mb4 --skip-check
  $WP config set DISALLOW_FILE_EDIT true --raw
  $WP config set WP_POST_REVISIONS 10 --raw
fi

echo "==> 7/8 Nginx"
cat > /etc/nginx/sites-available/mave <<NGINX
server {
    listen 80;
    server_name ${DOMAIN} www.${DOMAIN};
    root ${WEBROOT};
    index index.php;
    client_max_body_size 64M;

    location / { try_files \$uri \$uri/ /index.php?\$args; }
    location ~ \.php\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:${PHP_SOCK};
    }
    location ~* \.(jpg|jpeg|png|webp|gif|svg|css|js|woff2?)\$ { expires 30d; access_log off; }
    location ~ /\.(?!well-known) { deny all; }
    location = /xmlrpc.php { deny all; }
    location ~* /wp-content/uploads/.*\.php\$ { deny all; }
}
NGINX
ln -sf /etc/nginx/sites-available/mave /etc/nginx/sites-enabled/mave
rm -f /etc/nginx/sites-enabled/default
nginx -t && systemctl reload nginx

echo "==> 8/8 Store data"
if [ -n "${DB_DUMP:-}" ] && [ -f "$DB_DUMP" ]; then
  $WP db import "$DB_DUMP"
  if [ -n "${WP_CONTENT:-}" ] && [ -d "$WP_CONTENT" ]; then
    rsync -a --delete --exclude 'database/' --exclude 'db.php' --exclude 'mu-plugins/sqlite-database-integration*' --exclude 'mu-plugins/99-studio-loader*' --exclude 'jetpack-waf/' --exclude 'upgrade/' \
      "$WP_CONTENT/" "$WEBROOT/wp-content/"
  fi
  rm -f "$WEBROOT/wp-content/db.php"   # Studio's SQLite drop-in must not run on MySQL
  $WP search-replace "${OLD_URL:-http://localhost:8881}" "http://${DOMAIN}" --all-tables --skip-columns=guid
  $WP rewrite flush
  echo "    Store imported. WooCommerce stays in Coming soon mode until launch."
else
  echo "    No DB_DUMP given: open http://${DOMAIN} to finish a fresh install, or rerun with DB_DUMP."
fi
chown -R www-data:www-data "$WEBROOT"
find "$WEBROOT" -type d -exec chmod 755 {} \; && find "$WEBROOT" -type f -exec chmod 644 {} \;
chmod 640 "$WEBROOT/wp-config.php"

cat <<DONE

Done.
Next, once ${DOMAIN} points to this server's IP:
  sudo certbot --nginx -d ${DOMAIN} -d www.${DOMAIN}
  sudo wp --path=${WEBROOT} --allow-root search-replace 'http://${DOMAIN}' 'https://${DOMAIN}' --all-tables --skip-columns=guid
Database credentials: ${CRED_FILE}
DONE
