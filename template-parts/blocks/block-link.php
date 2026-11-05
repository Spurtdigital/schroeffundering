<?php
$link = $args['link'] ?? null;

if ( empty( $link['url'] ) || empty( $link['title'] ) ) {
	return;
}

$text   = $args['text'] ?? '';
$target = ! empty( $link['target'] ) ? $link['target'] : '_self';
?>
<div class="block-link position-relative d-flex justify-content-between align-items-center gap-2 h-100 bg-white rounded-4 p-3">
	<div>
		<h3 class="block-link__title h5 mb-0">
			<a class="stretched-link text-reset text-decoration-none" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $target ); ?>"><?php echo esc_html( $link['title'] ); ?></a>
		</h3>
		<?php if ( $text ) : ?>
			<p class="block-link__text mt-1 mb-0"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>
	<span class="block-link__icon d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true">
		<svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M1 8h13m0 0L9 3m5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
	</span>
</div>
