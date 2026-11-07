<?php
/**
 * Contactbalk: bellen, WhatsApp, e-mail en offerte (gegevens uit de opties).
 * Gebruik: get_template_part( 'template-parts/components/component', 'contact-channels' );
 */
?>
<div class="contact-channels row g-0 bg-white rounded-4 overflow-hidden">
	<?php if ( get_field( 'algemeen_telefoonnummer', 'option' ) ) : ?>
		<div class="contact-channel position-relative d-flex justify-content-between align-items-center gap-2 col-lg-3 col-sm-6 p-2">
			<div>
				<span class="contact-channel-label d-block"><?php esc_html_e( 'Bellen', 'creators' ); ?></span>
				<a class="contact-channel-title stretched-link d-block text-reset text-decoration-none" href="<?php echo esc_url( creators_tel( get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?>"><?php echo esc_html( get_field( 'algemeen_telefoonnummer', 'option' ) ); ?></a>
				<span class="contact-channel-text d-block"><?php echo esc_html( get_field( 'contact_phone_text', 'option' ) ); ?></span>
			</div>
			<span class="contact-channel-icon d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right small"></i></span>
		</div>
	<?php endif; ?>

	<?php if ( creators_whatsapp_url() ) : ?>
		<div class="contact-channel position-relative d-flex justify-content-between align-items-center gap-2 col-lg-3 col-sm-6 p-2">
			<div>
				<span class="contact-channel-label d-block"><?php esc_html_e( 'WhatsApp', 'creators' ); ?></span>
				<a class="contact-channel-title stretched-link d-block text-reset text-decoration-none" href="<?php echo esc_url( creators_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( get_field( 'algemeen_mobielnummer', 'option' ) ?: __( 'Stuur een appje', 'creators' ) ); ?></a>
				<span class="contact-channel-text d-block"><?php echo esc_html( get_field( 'contact_whatsapp_text', 'option' ) ); ?></span>
			</div>
			<span class="contact-channel-icon d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right small"></i></span>
		</div>
	<?php endif; ?>

	<?php if ( get_field( 'algemeen_mailadres', 'option' ) ) : ?>
		<div class="contact-channel position-relative d-flex justify-content-between align-items-center gap-2 col-lg-3 col-sm-6 p-2">
			<div>
				<span class="contact-channel-label d-block"><?php esc_html_e( 'E-mail', 'creators' ); ?></span>
				<a class="contact-channel-title stretched-link d-block text-reset text-decoration-none" href="mailto:<?php echo esc_attr( antispambot( get_field( 'algemeen_mailadres', 'option' ) ) ); ?>"><?php echo esc_html( antispambot( get_field( 'algemeen_mailadres', 'option' ) ) ); ?></a>
				<span class="contact-channel-text d-block"><?php echo esc_html( get_field( 'contact_email_text', 'option' ) ); ?></span>
			</div>
			<span class="contact-channel-icon d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right small"></i></span>
		</div>
	<?php endif; ?>

	<?php if ( get_field( 'contact_form_title', 'option' ) ) : ?>
		<div class="contact-channel position-relative d-flex justify-content-between align-items-center gap-2 col-lg-3 col-sm-6 p-2">
			<div>
				<span class="contact-channel-label d-block"><?php esc_html_e( 'Offerte', 'creators' ); ?></span>
				<a class="contact-channel-title stretched-link d-block text-reset text-decoration-none" href="<?php echo esc_url( get_field( 'contact_page', 'option' ) . '#contactformulier' ); ?>"><?php echo esc_html( get_field( 'contact_form_title', 'option' ) ); ?></a>
				<span class="contact-channel-text d-block"><?php echo esc_html( get_field( 'contact_form_text', 'option' ) ); ?></span>
			</div>
			<span class="contact-channel-icon d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right small"></i></span>
		</div>
	<?php endif; ?>
</div>
