<?php
/**
 * Vorige/volgende-knoppen van een slider (binnen .js-slider-section of .js-hero).
 * Gebruik: get_template_part( 'template-parts/components/component', 'slider-arrows', [ 'class' => 'slider-arrows--light', 'icon' => 'chevron' ] );
 */
$icon = $args['icon'] ?? 'arrow';
?>
<div class="slider-arrows <?php echo esc_attr( $args['class'] ?? '' ); ?> d-flex gap-1 flex-shrink-0">
	<button class="slider-arrow js-slider-prev d-flex justify-content-center align-items-center rounded-circle" type="button" aria-label="<?php esc_attr_e( 'Vorige', 'creators' ); ?>"><i class="fa-sharp fa-solid fa-<?php echo esc_attr( $icon ); ?>-left small" aria-hidden="true"></i></button>
	<button class="slider-arrow slider-arrow--next js-slider-next d-flex justify-content-center align-items-center rounded-circle" type="button" aria-label="<?php esc_attr_e( 'Volgende', 'creators' ); ?>"><i class="fa-sharp fa-solid fa-<?php echo esc_attr( $icon ); ?>-right small" aria-hidden="true"></i></button>
</div>
