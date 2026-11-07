<?php
/**
 * Contactkaartjes met gekleurd icoon: contactformulier, WhatsApp en telefoon (gegevens uit de opties).
 * Gebruik: get_template_part( 'template-parts/components/component', 'contact-cards' );
 */
?>
<div class="contact-cards row g-1">
	<?php if ( get_field( 'contact_page', 'option' ) ) : ?>
		<div class="col-lg-4">
			<div class="contact-card position-relative d-flex align-items-center gap-2 h-100 bg-white rounded-4 p-2">
				<span class="contact-card-icon bg-secondary d-flex justify-content-center align-items-center flex-shrink-0 rounded-3" aria-hidden="true"><i class="fa-sharp fa-solid fa-envelope"></i></span>
				<div class="flex-grow-1">
					<a class="contact-card-title stretched-link d-block text-reset text-decoration-none" href="<?php echo esc_url( get_field( 'contact_page', 'option' ) . '#contactformulier' ); ?>"><?php esc_html_e( 'Contactformulier', 'creators' ); ?></a>
					<span class="contact-card-text d-block"><?php echo esc_html( get_field( 'contact_form_text', 'option' ) ); ?></span>
				</div>
				<i class="contact-card-arrow fa-sharp fa-solid fa-arrow-right-long" aria-hidden="true"></i>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( creators_whatsapp_url() ) : ?>
		<div class="col-lg-4">
			<div class="contact-card position-relative d-flex align-items-center gap-2 h-100 bg-white rounded-4 p-2">
				<span class="contact-card-icon bg-success d-flex justify-content-center align-items-center flex-shrink-0 rounded-3" aria-hidden="true"><i class="fa-brands fa-whatsapp"></i></span>
				<div class="flex-grow-1">
					<a class="contact-card-title stretched-link d-block text-reset text-decoration-none" href="<?php echo esc_url( creators_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'creators' ); ?></a>
					<span class="contact-card-text d-block"><?php echo esc_html( get_field( 'contact_whatsapp_text', 'option' ) ); ?></span>
				</div>
				<i class="contact-card-arrow fa-sharp fa-solid fa-arrow-right-long" aria-hidden="true"></i>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( get_field( 'algemeen_telefoonnummer', 'option' ) ) : ?>
		<div class="col-lg-4">
			<div class="contact-card position-relative d-flex align-items-center gap-2 h-100 bg-white rounded-4 p-2">
				<span class="contact-card-icon bg-primary d-flex justify-content-center align-items-center flex-shrink-0 rounded-3" aria-hidden="true"><i class="fa-sharp fa-solid fa-phone"></i></span>
				<div class="flex-grow-1">
					<a class="contact-card-title stretched-link d-block text-reset text-decoration-none" href="<?php echo esc_url( creators_tel( get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?>"><?php echo esc_html( get_field( 'algemeen_telefoonnummer', 'option' ) ); ?></a>
					<span class="contact-card-text d-block"><?php echo esc_html( get_field( 'contact_phone_text', 'option' ) ); ?></span>
				</div>
				<i class="contact-card-arrow fa-sharp fa-solid fa-arrow-right-long" aria-hidden="true"></i>
			</div>
		</div>
	<?php endif; ?>
</div>
