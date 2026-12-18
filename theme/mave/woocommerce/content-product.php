<?php
/**
 * Any WooCommerce product loop (related products, shortcodes) uses the design's card.
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( $product && $product->is_visible() ) {
	mave_card( $product );
}
