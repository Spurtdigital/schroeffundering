<?php
/**
 * Hulpblok met medewerker (Thema opties → Toepassingen): linkt naar WhatsApp, anders naar het contactformulier.
 * Gebruik: get_template_part( 'template-parts/components/component', 'help-link', [ 'class' => 'help-link--pill bg-body rounded-pill', 'label' => '…', 'title' => '…', 'text' => '…' ] );
 */
$whatsapp = creators_whatsapp_url();
$url      = $whatsapp ?: creators_contact_url();

if ( empty( $args['title'] ) || ! $url ) {
	return;
}

$employee = creators_employee( get_field( 'applications_employee', 'option' ) );
?>
<a class="help-link <?php echo esc_attr( $args['class'] ?? '' ); ?> d-flex align-items-center gap-2 text-decoration-none" href="<?php echo esc_url( $url ); ?>"<?php echo $whatsapp ? ' target="_blank" rel="noopener"' : ''; ?>>
	<?php echo wp_get_attachment_image( $employee['image'], 'thumbnail', false, [ 'class' => 'help-link-image flex-shrink-0 bg-primary object-fit-cover', 'alt' => $employee['name'] ] ); ?>
	<span class="flex-grow-1">
		<?php if ( ! empty( $args['label'] ) ) : ?>
			<span class="xs d-block text-primary"><?php echo esc_html( $args['label'] ); ?></span>
		<?php endif; ?>
		<strong class="small fw-semibold d-block"><?php echo esc_html( $args['title'] ); ?></strong>
		<span class="xs d-block opacity-75"><?php echo esc_html( $args['text'] ?? '' ); ?></span>
	</span>
	<span class="help-link-arrow d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right small"></i></span>
</a>
