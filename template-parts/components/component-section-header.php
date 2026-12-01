<?php
/**
 * Sectiekop: label, titel en optioneel de pijlen van een slider.
 * Gebruik: get_template_part( 'template-parts/components/component', 'section-header', [ 'label' => '…', 'title' => '…', 'arrows' => true ] );
 */
?>
<div class="section-header d-flex justify-content-between align-items-end gap-2 mb-lg-3 mb-2">
	<div>
		<?php if ( ! empty( $args['label'] ) ) : ?>
			<span class="small fw-semibold d-block text-primary mb-1"><?php echo esc_html( $args['label'] ); ?></span>
		<?php endif; ?>
		<h2 class="display-5 mb-0"><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
	</div>
	<?php if ( ! empty( $args['arrows'] ) ) : ?>
		<?php get_template_part( 'template-parts/components/component', 'slider-arrows', [ 'icon' => 'chevron' ] ); ?>
	<?php endif; ?>
</div>
