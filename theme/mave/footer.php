<?php
/**
 * Footer: same markup as the approved design. Contact details are still placeholders
 * until the store's WhatsApp / email / social links are confirmed.
 */
$page_link = function ( $slug ) {
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : '#';
};
$service = array(
	'أسئلة شائعة'       => $page_link( 'faq' ),
	'التوصيل والإرجاع' => $page_link( 'shipping-policy' ),
	'حسابي'             => wc_get_page_permalink( 'myaccount' ),
	'سياسة الخصوصية'    => get_privacy_policy_url() ?: '#',
);
?>
</main>
<footer class="bg-primary text-primary-foreground">
	<div class="container-boutique py-16 md:py-20">
		<div class="grid gap-12 border-b border-primary-foreground/15 pb-14 md:grid-cols-2 lg:grid-cols-[1.35fr_0.8fr_0.8fr_1fr]">
			<div>
				<a aria-label="MAVE — الصفحة الرئيسية" class="block shrink-0 w-40" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( mave_logo_url() ); ?>" alt="MAVE — حقائب وجمال" class="h-auto w-full object-contain" loading="lazy" width="1600" height="987"></a>
				<p class="mt-6 max-w-xs font-serif text-2xl leading-snug">تفاصيل صغيرة، مختارة بعناية.</p>
				<p class="mt-4 max-w-sm text-xs leading-relaxed text-primary-foreground/65">مختارات مدروسة من الأزياء والجمال وقطع كل يوم، تجتمع ببساطة وأناقة.</p>
			</div>
			<div>
				<p class="eyebrow mb-5 text-primary-foreground/55">تسوّقي</p>
				<ul class="space-y-2.5 text-sm">
					<?php foreach ( mave_categories() as $cat ) : ?>
						<li><a class="text-primary-foreground/80 transition-colors hover:text-champagne" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div>
				<p class="eyebrow mb-5 text-primary-foreground/55">خدمة العملاء</p>
				<ul class="space-y-2.5 text-sm">
					<?php foreach ( $service as $label => $url ) : ?>
						<li><a class="text-primary-foreground/80 hover:text-champagne" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div>
				<p class="eyebrow mb-5 text-primary-foreground/55">تواصلي معنا</p>
				<p class="text-sm text-primary-foreground/80">واتساب وإيميل خدمة العملاء: [بانتظار التأكيد]</p>
				<p class="mt-5 text-xs leading-relaxed text-primary-foreground/55">إنستغرام · فيسبوك · تيك توك<br>الروابط: [بانتظار التأكيد]</p>
				<a class="mt-6 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.15em] text-champagne" href="<?php echo esc_url( $page_link( 'contact' ) ); ?>">خدمة العملاء <?php echo mave_icon( 'arrow-up-right', 'size-3.5' ); ?></a>
			</div>
		</div>
		<div class="flex flex-col gap-3 pt-7 text-[0.65rem] uppercase tracking-[0.12em] text-primary-foreground/45 sm:flex-row sm:items-center sm:justify-between">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> MAVE — حقائب وجمال</p>
			<p>الدفع عند الاستلام · توصيل لكل الضفة</p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
