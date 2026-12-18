<?php
/**
 * Pages: cart, checkout, my account (WooCommerce) and text pages (policies, FAQ, about, contact).
 */
get_header();
$is_wc = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
while ( have_posts() ) :
	the_post();
	?>
	<section class="mave-page-head">
		<div class="container-boutique py-12 md:py-16">
			<p class="eyebrow mb-4 text-champagne">MAVE</p>
			<h1 class="font-serif text-5xl font-medium leading-[0.98] tracking-[-0.03em] sm:text-6xl"><?php the_title(); ?></h1>
		</div>
	</section>
	<div class="container-boutique py-10 md:py-16 <?php echo $is_wc ? 'mave-wc' : 'mave-prose max-w-3xl'; ?>">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;
get_footer();
