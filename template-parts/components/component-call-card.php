<?php
/**
 * Donkere belkaart met medewerker: label, titel en knoppen Bel + WhatsApp (Thema opties → Local).
 * Gebruik: get_template_part( 'template-parts/components/component', 'call-card' );
 */
$employee = creators_employee( get_field( 'local_employee', 'option' ) );
?>
<div class="call-card position-relative bg-secondary text-white rounded-5 overflow-hidden p-lg-3 p-2">
	<div class="call-card-content position-relative">
		<span class="small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'local_call_label', 'option' ) ?: __( 'Contact opnemen met ons?', 'creators' ) ); ?></span>
		<h2 class="call-card-title display-4 mb-3"><?php echo creators_heading( sprintf( get_field( 'local_call_title', 'option' ) ?: __( 'Ook een tof project draaien in **%s**?', 'creators' ), get_the_title() ) ); ?></h2>
		<div class="d-flex flex-wrap gap-1">
			<?php if ( get_field( 'algemeen_telefoonnummer', 'option' ) ) : ?>
				<a class="btn btn-primary" href="<?php echo esc_url( creators_tel( get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?>"><?php echo esc_html( sprintf( __( 'Bel %s', 'creators' ), get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?></a>
			<?php endif; ?>
			<?php if ( creators_whatsapp_url() ) : ?>
				<a class="call-card-whatsapp btn text-white" href="<?php echo esc_url( creators_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'creators' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<?php echo wp_get_attachment_image( $employee['image'], 'medium', false, [ 'class' => 'call-card-image position-absolute', 'alt' => $employee['name'] ] ); ?>
</div>
