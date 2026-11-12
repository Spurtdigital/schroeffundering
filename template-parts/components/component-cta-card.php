<?php
/**
 * Oranje CTA-kaart met medewerker rechtsonder (Thema opties → CTA-kaart).
 * Gebruik: get_template_part( 'template-parts/components/component', 'cta-card' );
 */
if ( ! get_field( 'cta_title', 'option' ) ) {
	return;
}

$employee = creators_employee( get_field( 'cta_employee', 'option' ) );
?>
<div class="cta-card position-relative d-flex flex-column justify-content-between h-100 bg-primary text-white rounded-4 overflow-hidden p-lg-3 p-2">
	<div class="cta-card-content position-relative">
		<span class="cta-card-label d-block mb-1"><?php echo esc_html( get_field( 'cta_label', 'option' ) ); ?></span>
		<h2 class="cta-card-title mb-3"><?php echo esc_html( get_field( 'cta_title', 'option' ) ); ?></h2>
	</div>

	<?php spurt_add_btns( get_field( 'cta', 'option' )['buttons'] ?? [], 'cta-card-buttons position-relative' ); ?>

	<?php echo wp_get_attachment_image( $employee['image'], 'medium', false, [ 'class' => 'cta-card-image position-absolute', 'alt' => $employee['name'] ] ); ?>
</div>
