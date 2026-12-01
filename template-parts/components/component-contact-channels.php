<?php
/**
 * Contactbalk: bellen, WhatsApp, e-mail en offerte (gegevens uit de opties).
 * Gebruik: get_template_part( 'template-parts/components/component', 'contact-channels' );
 */
$channels = [
	[ 'label' => __( 'Bellen', 'creators' ), 'url' => creators_tel( get_field( 'algemeen_telefoonnummer', 'option' ) ), 'title' => get_field( 'algemeen_telefoonnummer', 'option' ), 'text' => get_field( 'contact_phone_text', 'option' ) ],
	[ 'label' => __( 'WhatsApp', 'creators' ), 'url' => creators_whatsapp_url(), 'title' => get_field( 'algemeen_mobielnummer', 'option' ) ?: __( 'Stuur een appje', 'creators' ), 'text' => get_field( 'contact_whatsapp_text', 'option' ), 'external' => true ],
	[ 'label' => __( 'E-mail', 'creators' ), 'url' => 'mailto:' . creators_email(), 'title' => creators_email(), 'text' => get_field( 'contact_email_text', 'option' ) ],
	[ 'label' => __( 'Offerte', 'creators' ), 'url' => creators_quote_url(), 'title' => get_field( 'contact_form_title', 'option' ), 'text' => get_field( 'contact_form_text', 'option' ) ],
];
?>
<div class="contact-channels row g-0 bg-white rounded-4 overflow-hidden">
	<?php foreach ( $channels as $channel ) : if ( ! $channel['title'] || ! $channel['url'] ) continue; ?>
		<div class="contact-channel position-relative d-flex justify-content-between align-items-center gap-2 col-lg col-sm-6 p-2">
			<div>
				<span class="contact-channel-label small opacity-50 d-block"><?php echo esc_html( $channel['label'] ); ?></span>
				<a class="contact-channel-title fw-bold stretched-link d-block text-reset text-decoration-none" href="<?php echo esc_url( $channel['url'] ); ?>"<?php echo empty( $channel['external'] ) ? '' : ' target="_blank" rel="noopener"'; ?>><?php echo esc_html( $channel['title'] ); ?></a>
				<span class="contact-channel-text small opacity-50 d-block"><?php echo esc_html( $channel['text'] ); ?></span>
			</div>
			<span class="contact-channel-icon d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right small"></i></span>
		</div>
	<?php endforeach; ?>
</div>
