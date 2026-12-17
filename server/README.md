# تجهيز السيرفر (Oracle Cloud المجاني)

`setup-server.sh` بيجهّز سيرفر Ubuntu جديد لووردبريس بأمر واحد:
Nginx + PHP + MariaDB (MySQL) + WP-CLI، وبيعمل قاعدة البيانات بكلمة سر عشوائية، وبينزّل ووردبريس بالعربي، وبيفتح البورتات، وبيضيف Swap للأجهزة الصغيرة.

## الخطوات
1. **بالـ Oracle Console:** اعملي سيرفر Ubuntu (Always Free)، وافتحي بورت 80 و443 (VCN ← Security List ← Ingress Rules).
2. **على جهازك:** صدّري المتجر:
   ```
   studio export mave-db.sql --path <مسار موقع mave> --mode db
   ```
   وارفعي `mave-db.sql` ومجلد `wp-content` (من موقع mave) للسيرفر.
3. **على السيرفر:**
   ```
   sudo DOMAIN=mavestore.com DB_DUMP=/home/ubuntu/mave-db.sql WP_CONTENT=/home/ubuntu/wp-content bash setup-server.sh
   ```
4. **لما الدومين يأشّر على السيرفر:** شهادة SSL (الأمر بيطلع بآخر السكربت).

## ملاحظات
- كلمة سر قاعدة البيانات بتنحفظ بـ `/root/mave-credentials.txt` على السيرفر، **مش بالريبو**.
- السكربت آمن نعيد تشغيله.
- بيحذف ملفات Studio الخاصة (SQLite) حتى ما تتعارض مع MySQL.
- ⚠️ السكربت **انفحص كتابةً (syntax) بس**، ولسه ما انجرّب على سيرفر حقيقي. أول تشغيل نتابعه سطر بسطر.
