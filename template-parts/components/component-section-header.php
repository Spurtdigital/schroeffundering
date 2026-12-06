<?php
/**
 * Sectiekop: label, titel en optioneel de pijlen van een slider of een link rechts.
 * Gebruik: get_template_part( 'template-parts/components/component', 'section-header', [ 'label' => '…', 'title' => '…', 'arrows' => true ] );
 * Met link: [ …, 'link' => [ 'title' => 'Alle artikelen', 'url' => '…' ] ]
 */
?>
<div class="section-header d-flex justify-content-between align-items-end gap-2 mb-lg-3 mb-2">
	<div>
		<?php if ( ! empty( $args['label'] ) ) : ?>
			<span class="small fw-semibold d-block text-primary mb-1"><?php echo esc_html( $args['label'] ); ?></span>
		<?php endif; ?>
		<h2 class="display-5 mb-0"><?php echo creators_heading( $args['title'] ?? '' ); ?></h2>
	</div>
	<?php if ( ! empty( $args['arrows'] ) ) : ?>
		<?php get_template_part( 'template-parts/components/component', 'slider-arrows', [ 'icon' => 'chevron' ] ); ?>
	<?php elseif ( ! empty( $args['link']['url'] ) ) : ?>
		<a class="section-header-link small fw-semibold d-inline-flex align-items-center gap-1 flex-shrink-0 text-secondary text-decoration-none" href="<?php echo esc_url( $args['link']['url'] ); ?>">
			<?php echo esc_html( $args['link']['title'] ); ?>
			<i class="fa-sharp fa-solid fa-arrow-right-long" aria-hidden="true"></i>
		</a>
	<?php endif; ?>
</div>
