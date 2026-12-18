<?php
/**
 * Homepage: the approved design's sections. Hero, gift banner and quote are static parts;
 * categories, new arrivals and bestsellers come from the store.
 */
get_header();

$section_head = function ( $eyebrow, $title, $intro, $more_url ) {
	?>
	<div class="mb-10 flex items-end justify-between gap-5 md:mb-14">
		<div class="max-w-2xl">
			<p class="eyebrow mb-4 flex items-center gap-3 text-champagne"><span class="h-px w-7 bg-champagne"></span><?php echo esc_html( $eyebrow ); ?></p>
			<h2 class="font-serif text-4xl font-medium leading-[1.05] tracking-[-0.02em] sm:text-5xl lg:text-6xl"><?php echo esc_html( $title ); ?></h2>
			<?php if ( $intro ) : ?><p class="mt-5 max-w-lg text-sm leading-relaxed text-muted-foreground"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
		</div>
		<?php if ( $more_url ) : ?>
			<a class="group hidden shrink-0 items-center gap-2 border-b border-primary pb-1 text-[0.62rem] font-semibold uppercase tracking-[0.15em] sm:flex" href="<?php echo esc_url( $more_url ); ?>">عرض الكل <?php echo mave_icon( 'arrow-up-right', 'size-3.5 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5' ); ?></a>
		<?php endif; ?>
	</div>
	<?php
};

$grid = function ( $products ) {
	if ( ! $products ) {
		echo '<p class="text-sm text-muted-foreground">المنتجات بتنضاف قريباً.</p>';
		return;
	}
	echo '<div class="grid grid-cols-2 gap-x-3 gap-y-10 md:gap-x-5 lg:grid-cols-4">';
	foreach ( $products as $p ) {
		mave_card( $p );
	}
	echo '</div>';
};

$shop   = mave_shop_url();
$newest = wc_get_products( array( 'status' => 'publish', 'visibility' => 'catalog', 'limit' => 4, 'orderby' => 'date', 'order' => 'DESC' ) );
$best   = wc_get_products( array( 'status' => 'publish', 'visibility' => 'catalog', 'limit' => 4, 'orderby' => 'meta_value_num', 'meta_key' => 'total_sales', 'order' => 'DESC' ) );

get_template_part( 'parts/motes' );
get_template_part( 'parts/hero' );
?>
<div class="reveal-section">
<section id="categories" class="container-boutique py-20 md:py-28">
	<div class="mb-10 flex items-end justify-between gap-6 md:mb-14">
		<div class="max-w-2xl">
			<p class="eyebrow mb-4 flex items-center gap-3 text-champagne"><span class="h-px w-7 bg-champagne"></span>تسوّقي حسب القسم</p>
			<h2 class="font-serif text-4xl font-medium leading-[1.05] tracking-[-0.02em] sm:text-5xl lg:text-6xl">اكتشفي جمالك على طريقتك</h2>
		</div>
		<p class="hidden max-w-[14rem] text-right font-serif text-lg italic leading-snug text-muted-foreground md:block">مختارات لكل لحظة من يومك.</p>
	</div>
	<div class="grid grid-cols-2 gap-x-3 gap-y-8 md:grid-cols-3 md:gap-x-5 md:gap-y-10">
		<?php foreach ( mave_categories() as $i => $cat ) : ?>
			<a class="group block" href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
				<div class="relative overflow-hidden bg-secondary">
					<img src="<?php echo esc_url( mave_category_image( $cat ) ); ?>" alt="<?php echo esc_attr( 'قسم ' . $cat->name ); ?>" loading="lazy" class="editorial-image aspect-[4/5] w-full object-cover">
					<span class="absolute left-3 top-3 font-serif text-sm italic text-primary/70"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<span class="absolute bottom-3 right-3 flex size-9 translate-y-2 items-center justify-center bg-background opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100"><?php echo mave_icon( 'arrow-up-right', 'size-4' ); ?></span>
				</div>
				<div class="mt-4 flex items-center justify-between gap-2 border-t border-border pt-3">
					<h3 class="font-serif text-xl leading-tight sm:text-2xl"><?php echo esc_html( $cat->name ); ?></h3>
					<?php echo mave_icon( 'arrow-right', 'size-3.5 shrink-0 text-champagne' ); ?>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>
</div>
<div class="reveal-section">
<section class="border-y border-border/60 py-20 md:py-28">
	<div class="container-boutique">
		<?php $section_head( 'وصل حديثاً', 'جديد يستحق الانتباه', 'تفاصيل صغيرة جديدة لخزانتك، ولروتين جمالك، ولبيتك.', add_query_arg( 'orderby', 'date', $shop ) ); ?>
		<?php $grid( $newest ); ?>
		<a class="button-outline mt-10 w-full sm:hidden" href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $shop ) ); ?>">عرض كل الجديد <?php echo mave_icon( 'arrow-right', 'size-4' ); ?></a>
	</div>
</section>
</div>
<div class="reveal-section"><?php get_template_part( 'parts/gift' ); ?></div>
<div class="reveal-section">
<section class="bg-secondary py-20 md:py-28">
	<div class="container-boutique">
		<?php $section_head( 'الأكثر حبّاً', 'مفضّلات كل يوم', 'مختارات من الأكثر مبيعاً، بجمال لا يبهت مع الوقت.', add_query_arg( 'orderby', 'popularity', $shop ) ); ?>
		<?php $grid( $best ); ?>
	</div>
</section>
</div>
<div class="reveal-section"><?php get_template_part( 'parts/quote' ); ?></div>
<?php
get_footer();
