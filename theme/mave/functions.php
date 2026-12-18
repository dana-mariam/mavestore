<?php
/**
 * MAVE theme: Arabic RTL WooCommerce theme built from the approved Lovable design.
 */

defined( 'ABSPATH' ) || exit;

const MAVE_VERSION = '0.1.0';
/** Design images (hero, categories, gift banner, logo) shipped with the theme. */
function mave_img( $file ) {
	return get_template_directory_uri() . '/assets/img/' . $file;
}

/* ---------- Setup ---------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 800,
		'single_image_width'    => 1100,
	) );
} );

/* ---------- Styles & scripts ---------- */
add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	$ver = fn( $f ) => MAVE_VERSION . '.' . filemtime( "$dir/$f" ); // cache-buster

	wp_enqueue_style( 'mave-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@400;500;600&family=El+Messiri:wght@400;500;600&family=Tajawal:wght@300;400;500&display=swap', array(), null );
	wp_enqueue_style( 'mave-lovable', "$uri/assets/lovable.css", array(), $ver( 'assets/lovable.css' ) );
	wp_enqueue_style( 'mave-rtl', "$uri/assets/rtl.css", array( 'mave-lovable' ), $ver( 'assets/rtl.css' ) );
	wp_enqueue_style( 'mave-theme', "$uri/assets/theme.css", array( 'mave-rtl' ), $ver( 'assets/theme.css' ) );
	wp_enqueue_script( 'mave', "$uri/assets/mave.js", array(), $ver( 'assets/mave.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	if ( function_exists( 'is_woocommerce' ) ) {
		wp_enqueue_script( 'wc-add-to-cart' ); // quick add on product cards
	}
} );

// WooCommerce's own look is replaced by the design, except on cart / checkout / account
add_filter( 'woocommerce_enqueue_styles', function ( $styles ) {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return $styles;
	}
	return array();
} );

/* ---------- Helpers ---------- */
function mave_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

function mave_category_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	return $term ? get_term_link( $term ) : mave_shop_url();
}

/** Categories in the store's order (the order set by setup/backend-setup.php), without "uncategorized". */
function mave_categories() {
	$terms = get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		'meta_key'   => 'order',
		'orderby'    => 'meta_value_num',
	) );
	return is_wp_error( $terms ) ? array() : $terms;
}

/** Category image: the one set in the dashboard, else the design's image for that category. */
function mave_category_image( $term ) {
	$id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $id ) {
		return wp_get_attachment_image_url( $id, 'large' );
	}
	$design = array(
		'bags'            => 'category-bags.webp',
		'beauty-makeup'   => 'category-beauty.webp',
		'accessories'     => 'category-accessories.webp',
		'shawls-scarves'  => 'category-shawls.webp',
		'cups-drinkware'  => 'category-cups.webp',
		'lifestyle-gifts' => 'category-lifestyle.webp',
	);
	return isset( $design[ $term->slug ] ) ? mave_img( $design[ $term->slug ] ) : wc_placeholder_img_src( 'large' );
}

function mave_logo_url() {
	return mave_img( 'MAVE-logo-transparent.webp' );
}

/** Price as in the design: current price, then the old price struck through. */
function mave_price( $product ) {
	if ( '' === $product->get_price() ) {
		return '';
	}
	if ( $product->is_type( 'variable' ) ) {
		$min = $product->get_variation_price( 'min', true );
		$max = $product->get_variation_price( 'max', true );
		$now = $min === $max ? wc_price( $min ) : wc_price( $min ) . ' – ' . wc_price( $max );
		return '<span>' . $now . '</span>';
	}
	$html = '<span>' . wc_price( wc_get_price_to_display( $product ) ) . '</span>';
	if ( $product->is_on_sale() ) {
		$html .= '<span class="text-muted-foreground line-through">' . wc_price( wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) ) ) . '</span>';
	}
	return $html;
}

/** First category name of a product (shown above the name on cards). */
function mave_product_category( $product ) {
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}

function mave_card( $product ) {
	if ( $product ) {
		get_template_part( 'parts/product-card', null, array( 'product' => $product ) );
	}
}

/** Lucide icons used by the design (same paths as Lovable). */
function mave_icon( $name, $class = 'size-4', $stroke = '2' ) {
	$paths = array(
		'search'        => '<path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle>',
		'user-round'    => '<circle cx="12" cy="8" r="5"></circle><path d="M20 21a8 8 0 0 0-16 0"></path>',
		'shopping-bag'  => '<path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path>',
		'menu'          => '<path d="M4 5h16"></path><path d="M4 12h16"></path><path d="M4 19h16"></path>',
		'x'             => '<path d="M18 6 6 18"></path><path d="m6 6 12 12"></path>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"></path>',
		'arrow-right'   => '<path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>',
		'arrow-left'    => '<path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>',
		'arrow-up-right' => '<path d="M7 7h10v10"></path><path d="M7 17 17 7"></path>',
		'plus'          => '<path d="M5 12h14"></path><path d="M12 5v14"></path>',
		'minus'         => '<path d="M5 12h14"></path>',
		'sliders-horizontal' => '<path d="M10 5H3"></path><path d="M12 19H3"></path><path d="M14 3v4"></path><path d="M16 17v4"></path><path d="M21 12h-9"></path><path d="M21 19h-5"></path><path d="M21 5h-7"></path><path d="M8 10v4"></path><path d="M8 12H3"></path>',
	);
	return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . esc_attr( $stroke ) . '" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-' . esc_attr( $name ) . ' ' . esc_attr( $class ) . '" aria-hidden="true">' . ( $paths[ $name ] ?? '' ) . '</svg>';
}

/* ---------- WooCommerce behaviour ---------- */

// Cart count in the header updates after "quick add" without a reload
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	ob_start();
	mave_cart_count();
	$fragments['span.mave-cart-count'] = ob_get_clean();
	return $fragments;
} );

function mave_cart_count() {
	$n = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	printf(
		'<span class="mave-cart-count absolute -top-0.5 -left-0.5 flex size-4 items-center justify-center rounded-full bg-primary text-[0.55rem] text-primary-foreground%s">%d</span>',
		$n ? '' : ' hidden',
		$n
	);
}

// 12 products per page on the shop
add_filter( 'loop_shop_per_page', fn() => 12 );

// The design shows its own breadcrumbs / titles / result count
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

// Store search (header / shop) shows products in the shop layout
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_search() && empty( $_GET['post_type'] ) ) {
		$q->set( 'post_type', 'product' );
	}
} );

// Checkout form: no postcode or state for Palestine / Inside; the city field is what the courier needs
add_filter( 'woocommerce_get_country_locale', function ( $locale ) {
	foreach ( array( 'PS', 'IL' ) as $c ) {
		$locale[ $c ]['postcode'] = array( 'required' => false, 'hidden' => true );
		$locale[ $c ]['state']    = array( 'required' => false, 'hidden' => true );
		$locale[ $c ]['city']     = array( 'label' => 'المدينة / البلدة', 'required' => true );
		$locale[ $c ]['address_1'] = array( 'label' => 'العنوان بالتفصيل', 'required' => true );
		$locale[ $c ]['address_2'] = array( 'required' => false, 'hidden' => true );
	}
	return $locale;
} );

// Country names in the store's own words (delivery areas: West Bank & Jerusalem, Inside)
add_filter( 'woocommerce_countries', function ( $countries ) {
	$countries['PS'] = 'الضفة الغربية والقدس';
	$countries['IL'] = 'الداخل';
	return $countries;
} );

// Arabic labels for WooCommerce buttons that the design shows
add_filter( 'woocommerce_product_single_add_to_cart_text', fn() => 'أضيفي إلى السلة' );
