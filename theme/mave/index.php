<?php
/**
 * Fallback for anything without its own template (blog posts, 404, other archives).
 */
get_header();
?>
<section class="mave-page-head">
	<div class="container-boutique py-12 md:py-16">
		<h1 class="font-serif text-5xl font-medium sm:text-6xl"><?php echo is_404() ? 'الصفحة غير موجودة' : esc_html( wp_strip_all_tags( get_the_archive_title() ?: get_the_title() ) ); ?></h1>
	</div>
</section>
<div class="container-boutique mave-prose max-w-3xl py-10 md:py-16">
	<?php if ( ! is_404() && have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article class="mb-10">
			<?php if ( ! is_singular() ) : ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php endif; ?>
			<?php is_singular() ? the_content() : the_excerpt(); ?>
		</article>
	<?php endwhile; else : ?>
		<p>الرابط اللي فتحتيه مش موجود.</p>
		<a class="button-outline mt-4" href="<?php echo esc_url( mave_shop_url() ); ?>">تسوّقي من المتجر</a>
	<?php endif; ?>
</div>
<?php
get_footer();
