<?php
/**
 * Product card: the design's card with a real WooCommerce product.
 * Quick add uses WooCommerce's AJAX add to cart; products with options link to the product page.
 *
 * @var array $args { @type WC_Product $product }
 */
$product = $args['product'];
$url     = $product->get_permalink();
$name    = $product->get_name();
$img     = $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ) : wc_placeholder_img_src( 'woocommerce_thumbnail' );
$quick   = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
$btn     = 'absolute inset-x-3 bottom-3 flex min-h-10 translate-y-0 items-center justify-center gap-2 bg-background/95 px-3 text-[0.6rem] font-semibold uppercase tracking-[0.15em] opacity-100 shadow-lift transition-all duration-300 hover:bg-primary hover:text-primary-foreground group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:translate-y-0 group-focus-within:opacity-100 focus:translate-y-0 focus:opacity-100 [@media(hover:hover)]:translate-y-2 [@media(hover:hover)]:opacity-0';
?>
<article class="group min-w-0" data-testid="product-card">
	<div class="relative overflow-hidden bg-card">
		<a class="block overflow-hidden" aria-label="<?php echo esc_attr( 'عرض ' . $name ); ?>" href="<?php echo esc_url( $url ); ?>">
			<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" class="editorial-image aspect-square w-full object-cover">
		</a>
		<?php if ( ! $product->is_in_stock() ) : ?>
			<span class="eyebrow pointer-events-none absolute left-3 top-3 bg-background/90 px-2.5 py-1.5 text-[0.52rem] text-muted-foreground">نفدت الكمية</span>
		<?php elseif ( $product->is_on_sale() ) : ?>
			<span class="eyebrow pointer-events-none absolute left-3 top-3 bg-background/90 px-2.5 py-1.5 text-[0.52rem] text-muted-foreground">تخفيض</span>
		<?php endif; ?>
		<?php if ( $quick ) : ?>
			<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>" class="<?php echo esc_attr( $btn ); ?> add_to_cart_button ajax_add_to_cart" rel="nofollow" aria-label="<?php echo esc_attr( 'أضيفي ' . $name . ' إلى السلة' ); ?>"><?php echo mave_icon( 'plus', 'size-3.5' ); ?> إضافة سريعة</a>
		<?php elseif ( $product->is_in_stock() ) : ?>
			<a href="<?php echo esc_url( $url ); ?>" class="<?php echo esc_attr( $btn ); ?>"><?php echo mave_icon( 'arrow-right', 'size-3.5' ); ?> اختاري</a>
		<?php endif; ?>
	</div>
	<div class="pt-4 text-center">
		<p class="eyebrow mb-1.5 text-[0.52rem] text-muted-foreground"><?php echo esc_html( mave_product_category( $product ) ); ?></p>
		<a class="font-serif text-[1.35rem] leading-tight transition-colors hover:text-champagne" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a>
		<p class="mt-1.5 flex items-center justify-center gap-2 text-xs font-medium"><?php echo wp_kses_post( mave_price( $product ) ); ?></p>
	</div>
</article>
