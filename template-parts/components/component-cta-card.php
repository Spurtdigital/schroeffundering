<?php
/**
 * Oranje CTA-kaart met medewerker rechtsonder (Thema opties → CTA-kaart).
 * Gebruik: get_template_part( 'template-parts/components/component', 'cta-card' );
 * Eenvoudig (alleen titel + button onderin): get_template_part( ..., 'cta-card', [ 'plain' => true ] );
 */
if ( ! get_field( 'cta_title', 'option' ) ) {
	return;
}

$plain    = ! empty( $args['plain'] );
$employee = creators_employee( get_field( 'cta_employee', 'option' ) );
?>
<div class="cta-card<?php echo $plain ? ' cta-card--plain justify-content-end' : ' justify-content-between'; ?> position-relative d-flex flex-column h-100 bg-primary text-white rounded-4 overflow-hidden p-lg-3 p-2">
	<div class="cta-card-content position-relative">
		<?php if ( ! $plain ) : ?>
			<span class="cta-card-label small opacity-75 d-block mb-1"><?php echo esc_html( get_field( 'cta_label', 'option' ) ); ?></span>
		<?php endif; ?>
		<h2 class="cta-card-title display-4<?php echo $plain ? ' mb-2' : ' mb-3'; ?>"><?php echo creators_heading( get_field( 'cta_title', 'option' ) ); ?></h2>
	</div>

	<?php spurt_add_btns( get_field( 'cta', 'option' )['buttons'] ?? [], 'cta-card-buttons position-relative' ); ?>

	<?php if ( ! $plain ) : ?>
		<?php echo wp_get_attachment_image( $employee['image'], 'medium', false, [ 'class' => 'cta-card-image position-absolute', 'alt' => $employee['name'] ] ); ?>
	<?php endif; ?>
</div>
