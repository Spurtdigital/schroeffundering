<?php
/**
 * Kaart met vestigingen als pins (Contactpagina → Bezoek: kaart, pins aan/uit, pins met x/y in %).
 * Gebruik: get_template_part( 'template-parts/components/component', 'map', [ 'class' => 'h-100' ] );
 */
$page = creators_page_by_template( 'page-contact.php' );

if ( ! get_field( 'visit_map', $page ) ) {
	return;
}
?>
<div class="map <?php echo esc_attr( $args['class'] ?? '' ); ?> position-relative overflow-hidden rounded-5">
	<?php echo wp_get_attachment_image( get_field( 'visit_map', $page ), 'large', false, [ 'class' => 'map-image' ] ); ?>
	<?php if ( get_field( 'visit_show_pins', $page ) ) : while ( have_rows( 'visit_pins', $page ) ) : the_row(); ?>
		<span class="map-pin<?php echo get_sub_field( 'highlight' ) ? ' map-pin--highlight' : ''; ?> position-absolute d-flex align-items-center gap-1" style="left: <?php echo esc_attr( (float) get_sub_field( 'x' ) ); ?>%; top: <?php echo esc_attr( (float) get_sub_field( 'y' ) ); ?>%;">
			<span class="map-pin-dot rounded-circle"></span>
			<span class="map-pin-label fw-semibold rounded-pill"><?php echo esc_html( get_sub_field( 'name' ) ); ?></span>
		</span>
	<?php endwhile; endif; ?>
</div>
