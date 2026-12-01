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
		<h3 class="display-6 mb-0">
			<a class="stretched-link text-reset text-decoration-none" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $target ); ?>"><?php echo esc_html( $link['title'] ); ?></a>
		</h3>
		<?php if ( $text ) : ?>
			<p class="block-link-text small opacity-75 mt-1 mb-0"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>
	<span class="block-link-icon d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true">
		<i class="fa-sharp fa-solid fa-arrow-right-long small"></i>
	</span>
</div>
