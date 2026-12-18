<?php
/**
 * Shop, category and product-search pages: the design's shop page with the real catalogue.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$current = is_product_category() ? get_queried_object() : null;
$title   = $current ? $current->name : 'كل الأشياء الجميلة، في مكان واحد.';
$intro   = $current && $current->description ? $current->description : 'تصفّحي مختاراتنا من الحقائب والجمال وقطع كل يوم.';
$orderby = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : 'menu_order';
$sorts   = array(
	'menu_order' => 'المميّز',
	'date'       => 'الأحدث',
	'popularity' => 'الأكثر شعبية',
	'price'      => 'السعر: من الأقل للأعلى',
	'price-desc' => 'السعر: من الأعلى للأقل',
);
$chip    = 'shrink-0 border px-4 py-2 text-[0.64rem] font-semibold uppercase tracking-[0.12em] transition-colors ';
$on      = 'border-primary bg-primary text-primary-foreground';
$off     = 'border-border bg-transparent hover:border-champagne';
$total   = (int) $GLOBALS['wp_query']->found_posts;
?>
<section class="border-b border-border bg-secondary/55">
	<div class="container-boutique grid gap-8 py-14 md:grid-cols-[1fr_0.6fr] md:items-end md:py-20">
		<div>
			<p class="eyebrow mb-5 text-champagne"><?php echo $current ? 'قسم' : 'مجموعة MAVE'; ?></p>
			<h1 class="max-w-3xl font-serif text-5xl font-medium leading-[0.98] tracking-[-0.03em] sm:text-6xl md:text-7xl"><?php echo esc_html( is_search() ? 'نتائج البحث: ' . get_search_query() : $title ); ?></h1>
		</div>
		<p class="max-w-md text-sm leading-7 text-muted-foreground md:justify-self-end"><?php echo esc_html( wp_strip_all_tags( $intro ) ); ?></p>
	</div>
</section>
<section class="container-boutique py-8 md:py-12">
	<div class="flex flex-col gap-5 border-b border-border pb-7 lg:flex-row lg:items-center lg:justify-between">
		<form class="flex h-12 w-full max-w-md items-center border border-input bg-card px-4" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php echo mave_icon( 'search', 'size-4 shrink-0 text-champagne', '1.4' ); ?>
			<label for="catalogue-search" class="sr-only">ابحثي في المتجر</label>
			<input id="catalogue-search" name="s" placeholder="ابحثي في المجموعة" class="min-w-0 flex-1 bg-transparent px-3 text-sm outline-hidden placeholder:text-muted-foreground/60" value="<?php echo esc_attr( get_search_query() ); ?>">
			<input type="hidden" name="post_type" value="product">
			<button type="submit" class="text-[0.6rem] font-semibold uppercase tracking-[0.13em]">بحث</button>
		</form>
		<form class="flex items-center gap-3 self-end lg:self-auto" method="get">
			<?php echo mave_icon( 'sliders-horizontal', 'size-4 text-champagne', '1.4' ); ?>
			<label for="sort-products" class="text-xs text-muted-foreground">ترتيب حسب</label>
			<select id="sort-products" name="orderby" class="h-10 border-b border-border bg-transparent pr-6 text-xs font-medium outline-hidden" onchange="this.form.submit()">
				<?php foreach ( $sorts as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $orderby, $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<?php if ( is_search() ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"><input type="hidden" name="post_type" value="product">
			<?php endif; ?>
		</form>
	</div>
	<div class="hide-scrollbar -mx-5 flex gap-2 overflow-x-auto px-5 py-6 md:-mx-10 md:px-10 lg:mx-0 lg:flex-wrap lg:px-0">
		<a class="<?php echo esc_attr( $chip . ( $current ? $off : $on ) ); ?>" href="<?php echo esc_url( mave_shop_url() ); ?>" <?php echo $current ? '' : 'aria-current="page"'; ?>>الكل</a>
		<?php foreach ( mave_categories() as $cat ) : $active = $current && $current->term_id === $cat->term_id; ?>
			<a class="<?php echo esc_attr( $chip . ( $active ? $on : $off ) ); ?>" href="<?php echo esc_url( get_term_link( $cat ) ); ?>" <?php echo $active ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $cat->name ); ?></a>
		<?php endforeach; ?>
	</div>
	<div class="mb-7 flex items-center justify-between border-t border-border pt-5 text-xs text-muted-foreground">
		<p><?php echo esc_html( $total ); ?> قطعة</p>
	</div>
	<?php woocommerce_output_all_notices(); ?>
	<?php if ( woocommerce_product_loop() && have_posts() ) : ?>
		<div class="grid grid-cols-2 gap-x-3 gap-y-12 pb-20 md:grid-cols-3 md:gap-x-5 lg:grid-cols-4 lg:pb-28">
			<?php
			while ( have_posts() ) {
				the_post();
				mave_card( wc_get_product( get_the_ID() ) );
			}
			?>
		</div>
		<div class="mave-pagination pb-20"><?php woocommerce_pagination(); ?></div>
	<?php else : ?>
		<p class="pb-28 pt-6 text-sm text-muted-foreground">ما في منتجات هون لسا.</p>
	<?php endif; ?>
</section>
<section class="bg-secondary">
	<div class="container-boutique flex flex-col items-start justify-between gap-6 py-10 sm:flex-row sm:items-center">
		<div><p class="eyebrow mb-2 text-champagne">تبحثين عن شيء معيّن؟</p><p class="font-serif text-2xl">اكتشفي فنّ الهدية المدروسة.</p></div>
		<a class="button-outline shrink-0" href="<?php echo esc_url( mave_category_url( 'lifestyle-gifts' ) ); ?>">اكتشفي الهدايا <?php echo mave_icon( 'arrow-right', 'size-4' ); ?></a>
	</div>
</section>
<?php
get_footer();
