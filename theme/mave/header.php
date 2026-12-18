<?php
/**
 * Header: same markup as the approved design. Links point to the store; the cart shows a live count.
 */
$nav_link = 'relative py-2 text-[0.68rem] font-semibold uppercase tracking-[0.15em] transition-colors after:absolute after:inset-x-0 after:bottom-0 after:h-px after:origin-left after:scale-x-0 after:bg-champagne after:transition-transform hover:after:scale-x-100';
$shop     = mave_shop_url();
$links    = array(
	'المتجر'        => $shop,
	'وصل حديثاً'    => add_query_arg( 'orderby', 'date', $shop ),
	'الأكثر مبيعاً' => add_query_arg( 'orderby', 'popularity', $shop ),
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="sticky top-0 z-40 border-b border-border/70 bg-background/95 backdrop-blur-md">
	<div class="flex min-h-8 items-center justify-center bg-secondary px-4 py-1.5 text-center text-[0.57rem] font-semibold uppercase tracking-[0.2em] text-secondary-foreground"><span>توصيل لكل الضفة الغربية · الدفع عند الاستلام</span></div>
	<div class="container-boutique">
		<div class="grid h-[5.5rem] grid-cols-[1fr_auto_1fr] items-center lg:h-24">
			<nav class="hidden items-center gap-7 lg:flex" aria-label="القائمة الرئيسية">
				<?php foreach ( $links as $label => $url ) : ?>
					<a class="<?php echo esc_attr( $nav_link ); ?>" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
				<details class="mave-dropdown relative">
					<summary class="<?php echo esc_attr( $nav_link ); ?> flex cursor-pointer list-none items-center gap-1.5">الأقسام <?php echo mave_icon( 'chevron-down', 'size-3', '1.5' ); ?></summary>
					<div class="absolute top-full z-50 mt-3 min-w-[13rem] border border-border bg-background p-2 shadow-lift">
						<?php foreach ( mave_categories() as $cat ) : ?>
							<a class="block px-3 py-2.5 text-sm transition-colors hover:bg-secondary hover:text-champagne" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
						<?php endforeach; ?>
					</div>
				</details>
			</nav>
			<button class="mave-menu-open flex size-10 items-center justify-start lg:hidden" aria-label="فتح القائمة" aria-controls="mave-menu" aria-expanded="false" type="button"><?php echo mave_icon( 'menu', 'size-5', '1.4' ); ?></button>
			<a aria-label="MAVE — الصفحة الرئيسية" class="block shrink-0 w-[6.8rem] lg:w-[7.8rem]" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( mave_logo_url() ); ?>" alt="MAVE — حقائب وجمال" class="h-auto w-full object-contain" loading="eager" width="1600" height="987">
			</a>
			<div class="flex items-center justify-end gap-0.5 sm:gap-1.5">
				<button class="mave-search-open flex size-9 items-center justify-center transition-colors hover:text-champagne" aria-label="بحث" aria-controls="mave-search" aria-expanded="false" type="button"><?php echo mave_icon( 'search', 'size-[1.1rem]', '1.4' ); ?></button>
				<a class="hidden size-9 items-center justify-center transition-colors hover:text-champagne sm:flex" aria-label="حسابي" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo mave_icon( 'user-round', 'size-[1.1rem]', '1.4' ); ?></a>
				<a class="relative flex size-9 items-center justify-center transition-colors hover:text-champagne" aria-label="السلة" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo mave_icon( 'shopping-bag', 'size-[1.1rem]', '1.4' ); ?><?php mave_cart_count(); ?></a>
			</div>
		</div>
	</div>
	<form id="mave-search" class="hidden border-t border-border bg-background" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<div class="container-boutique flex h-14 items-center gap-3">
			<?php echo mave_icon( 'search', 'size-4 shrink-0 text-champagne', '1.4' ); ?>
			<label for="mave-search-input" class="sr-only">ابحثي في المتجر</label>
			<input id="mave-search-input" type="search" name="s" placeholder="ابحثي في المجموعة" class="min-w-0 flex-1 bg-transparent text-sm outline-hidden placeholder:text-muted-foreground/60">
			<input type="hidden" name="post_type" value="product">
			<button type="submit" class="text-[0.6rem] font-semibold uppercase tracking-[0.13em]">بحث</button>
		</div>
	</form>
</header>
<div id="mave-menu" class="mave-menu fixed inset-0 z-50 hidden bg-foreground/30" role="dialog" aria-modal="true" aria-label="القائمة">
	<div class="absolute inset-y-0 right-0 flex w-[82%] max-w-xs flex-col bg-background p-6">
		<button class="mave-menu-close mb-8 flex size-10 items-center justify-center self-start" aria-label="إغلاق القائمة" type="button"><?php echo mave_icon( 'x', 'size-5', '1.4' ); ?></button>
		<nav class="flex flex-col gap-1" aria-label="قائمة الموبايل">
			<?php foreach ( $links as $label => $url ) : ?>
				<a class="border-b border-border py-3 font-serif text-2xl" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
			<p class="eyebrow mt-6 mb-2 text-champagne">الأقسام</p>
			<?php foreach ( mave_categories() as $cat ) : ?>
				<a class="py-2 text-sm" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
			<?php endforeach; ?>
			<a class="mt-6 py-2 text-sm" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">حسابي</a>
		</nav>
	</div>
</div>
<main>
