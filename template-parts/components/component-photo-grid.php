<?php
/**
 * Drie foto's: één grote links en twee kleinere rechts.
 * Gebruik: get_template_part( 'template-parts/components/component', 'photo-grid', [ 'images' => get_field( 'gallery' ) ] );
 */
if ( empty( $args['images'] ) ) {
	return;
}
?>
<div class="photo-grid row g-2">
	<div class="col-lg-8">
		<?php echo wp_get_attachment_image( $args['images'][0], 'large', false, [ 'class' => 'photo-grid-image photo-grid-image--large rounded-4' ] ); ?>
	</div>
	<div class="col-lg-4 d-flex flex-column gap-2">
		<?php foreach ( array_slice( $args['images'], 1, 2 ) as $image ) : ?>
			<?php echo wp_get_attachment_image( $image, 'large', false, [ 'class' => 'photo-grid-image rounded-4' ] ); ?>
		<?php endforeach; ?>
	</div>
</div>
