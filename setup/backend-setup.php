<?php
// One-off backend setup for MAVE. Safe to re-run: it skips things that already exist.

function mave_p( $text ) { return "<!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph -->\n\n"; }
function mave_h( $text ) { return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$text</h2>\n<!-- /wp:heading -->\n\n"; }
function mave_ul( $items ) {
	$li = '';
	foreach ( $items as $i ) { $li .= "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->\n"; }
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">$li</ul>\n<!-- /wp:list -->\n\n";
}

// 1. Categories (Arabic names, English slugs for clean links)
// Copy One / Copymaster are NOT categories: the product description says if it is a copy.
$cats = array(
	'bags'          => 'حقائب',
	'beauty-makeup' => 'مكياج وجمال',
	'accessories'   => 'إكسسوارات',
	'shawls-scarves'=> 'شالات وأوشحة',
	'cups-drinkware'=> 'أكواب',
	'lifestyle-gifts'=> 'هدايا ولايف ستايل',
);
$order = 1;
foreach ( $cats as $slug => $name ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	$id = $t ? $t->term_id : wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) )['term_id'];
	update_term_meta( $id, 'order', $order++ );
	echo "cat $id $slug\n";
}
// Rename the default category so a product left without one is obvious
$unc = get_term_by( 'slug', 'uncategorized', 'product_cat' );
if ( $unc ) { wp_update_term( $unc->term_id, 'product_cat', array( 'name' => 'بدون قسم' ) ); }

// 2. Arabic titles for WooCommerce pages (slugs stay English)
foreach ( array( 7 => 'المتجر', 8 => 'السلة', 9 => 'إتمام الطلب', 10 => 'حسابي' ) as $id => $title ) {
	wp_update_post( array( 'ID' => $id, 'post_title' => $title ) );
}

// 3. Pages
$fill = '<mark>[تعبّى لاحقاً]</mark>';
$pages = array(
	'shipping-policy' => array( 'سياسة التوصيل',
		mave_p( 'نوصّل طلباتكم لحد باب البيت، والدفع نقداً عند الاستلام.' ) .
		mave_h( 'مناطق وأسعار التوصيل' ) .
		mave_ul( array( 'الضفة الغربية: 20 ₪', 'القدس: 30 ₪', 'الداخل: 70 ₪' ) ) .
		mave_p( 'المناطق المتاحة بتظهر بصفحة إتمام الطلب.' ) .
		mave_h( 'مدة التوصيل' ) .
		mave_p( "بعد تأكيد الطلب، بيوصل خلال $fill أيام عمل." ) .
		mave_h( 'تأكيد الطلب' ) .
		mave_p( 'بعد ما تطلبوا، منتواصل معكم على الرقم اللي كتبتوه حتى نأكد الطلب والعنوان قبل الإرسال.' ) ),
	'refund_returns' => array( 'سياسة الإرجاع والاستبدال',
		mave_h( 'الاستبدال' ) .
		mave_p( "بتقدروا تستبدلوا المنتج خلال $fill أيام من الاستلام، بشرط يكون بحالته الأصلية وبتغليفه." ) .
		mave_h( 'الإرجاع' ) .
		mave_p( "سياسة الإرجاع واسترداد المبلغ: $fill" ) .
		mave_h( 'منتجات ما بتنرجع' ) .
		mave_ul( array( 'منتجات المكياج والعناية بعد فتحها، لأسباب صحية', "$fill" ) ) .
		mave_h( 'كيف بطلب استبدال؟' ) .
		mave_p( "تواصلوا معنا على واتساب $fill مع رقم الطلب." ) ),
	'privacy-policy' => array( 'سياسة الخصوصية',
		mave_h( 'شو المعلومات اللي منجمعها؟' ) .
		mave_p( 'لما تطلبوا: الاسم، رقم التلفون، العنوان، والإيميل. منستخدمها بس لتجهيز الطلب وتوصيله والتواصل معكم بخصوصه.' ) .
		mave_h( 'مع مين منشاركها؟' ) .
		mave_p( 'ما منبيع معلوماتكم لحدا. منعطي العنوان والرقم بس للي بيوصّل الطلب.' ) .
		mave_h( 'الدفع' ) .
		mave_p( 'الدفع نقداً عند الاستلام، وما منطلب أو منخزّن أي معلومات بطاقات.' ) .
		mave_h( 'حذف معلوماتكم' ) .
		mave_p( "بتقدروا تطلبوا حذف معلوماتكم بأي وقت على $fill." ) ),
	'terms' => array( 'الشروط والأحكام',
		mave_ul( array(
			'الأسعار بالشيكل (₪)، وسعر التوصيل بينضاف حسب المنطقة.',
			'الطلب بيتأكد بعد ما نتواصل معكم.',
			'الدفع نقداً عند الاستلام.',
			'ممكن تختلف ألوان المنتجات شوي عن الصور حسب الشاشة.',
			'الإرجاع والاستبدال حسب سياسة الإرجاع والاستبدال.',
		) ) ),
	'about' => array( 'من نحن',
		mave_p( 'MAVE متجر حقائب ومكياج وإكسسوارات، منختار كل قطعة بعناية.' ) . mave_p( $fill ) ),
	'contact' => array( 'تواصل معنا',
		mave_ul( array( "واتساب: $fill", "إيميل: $fill", "إنستغرام: $fill" ) ) ),
	'faq' => array( 'أسئلة شائعة',
		mave_h( 'كيف بدفع؟' ) . mave_p( 'نقداً عند الاستلام.' ) .
		mave_h( 'قديش التوصيل؟' ) . mave_p( 'الضفة 20 ₪، القدس 30 ₪، الداخل 70 ₪.' ) .
		mave_h( 'بقدر أطلب بدون حساب؟' ) . mave_p( 'آه، بتقدروا تطلبوا كضيف بدون ما تعملوا حساب.' ) .
		mave_h( 'بقدر أستبدل؟' ) . mave_p( 'آه، شوفوا سياسة الإرجاع والاستبدال.' ) ),
);
$ids = array();
foreach ( $pages as $slug => $pg ) {
	$existing = get_page_by_path( $slug );
	$data = array( 'post_title' => $pg[0], 'post_content' => $pg[1], 'post_status' => 'publish', 'post_type' => 'page', 'post_name' => $slug );
	if ( $existing ) { $data['ID'] = $existing->ID; $ids[ $slug ] = wp_update_post( $data ); }
	else { $ids[ $slug ] = wp_insert_post( $data ); }
	echo "page {$ids[$slug]} $slug\n";
}

// 4. Link policies
update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
update_option( 'woocommerce_terms_page_id', $ids['terms'] );

// 5. Emails in MAVE colours
update_option( 'woocommerce_email_from_name', 'MAVE' );
update_option( 'woocommerce_email_base_color', '#594638' );
update_option( 'woocommerce_email_background_color', '#F8F5F0' );
update_option( 'woocommerce_email_body_background_color', '#FFFFFF' );
update_option( 'woocommerce_email_text_color', '#594638' );
update_option( 'woocommerce_email_footer_text', 'MAVE · شكراً لتسوّقكم معنا' );

// 6. Prices in whole shekels, as in the design (69 ₪, not 69.00 ₪)
update_option( 'woocommerce_price_num_decimals', 0 );

// 7. Checkout: sell and deliver only to the delivery zone's countries, phone required (orders are confirmed by phone)
update_option( 'woocommerce_allowed_countries', 'specific' );
update_option( 'woocommerce_specific_allowed_countries', array( 'PS', 'IL' ) );
update_option( 'woocommerce_ship_to_countries', '' ); // = same as selling countries
update_option( 'woocommerce_checkout_phone_field', 'required' );
update_option( 'woocommerce_enable_coupons', 'no' ); // no coupons for now (turn on from WooCommerce settings if needed)
echo "done\n";
