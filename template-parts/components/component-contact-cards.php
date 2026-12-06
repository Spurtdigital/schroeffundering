<?php
/**
 * Contactkaartjes met gekleurd icoon: contactformulier, WhatsApp, telefoon en e-mail (gegevens uit de opties).
 * Gebruik: get_template_part( 'template-parts/components/component', 'contact-cards' );
 * Onder elkaar: get_template_part( ..., 'contact-cards', [ 'column' => 'col-12' ] );
 */
$cards = [
	[ 'icon' => 'contact-card-icon bg-secondary', 'glyph' => 'fa-sharp fa-solid fa-envelope', 'url' => creators_contact_url(), 'title' => __( 'Contactformulier', 'creators' ), 'text' => get_field( 'contact_form_text', 'option' ) ],
	[ 'icon' => 'contact-card-icon bg-success', 'glyph' => 'fa-brands fa-whatsapp', 'url' => creators_whatsapp_url(), 'title' => __( 'WhatsApp', 'creators' ), 'text' => get_field( 'contact_whatsapp_text', 'option' ), 'external' => true ],
	[ 'icon' => 'contact-card-icon bg-primary', 'glyph' => 'fa-sharp fa-solid fa-phone', 'url' => creators_tel( get_field( 'algemeen_telefoonnummer', 'option' ) ), 'title' => get_field( 'algemeen_telefoonnummer', 'option' ), 'text' => get_field( 'contact_phone_text', 'option' ) ],
	[ 'icon' => 'contact-card-icon bg-secondary', 'glyph' => 'fa-sharp fa-solid fa-at', 'url' => 'mailto:' . creators_email(), 'title' => creators_email(), 'text' => get_field( 'contact_email_text', 'option' ) ],
];
?>
<div class="contact-cards row g-1">
	<?php foreach ( $cards as $card ) : if ( ! $card['title'] || ! $card['url'] || 'tel:' === $card['url'] ) continue; ?>
		<div class="<?php echo esc_attr( $args['column'] ?? 'col-lg-4' ); ?>">
			<div class="contact-card position-relative d-flex align-items-center gap-2 h-100 bg-white rounded-4 p-2">
				<span class="<?php echo esc_attr( $card['icon'] ); ?> d-flex justify-content-center align-items-center flex-shrink-0 rounded-3" aria-hidden="true"><i class="<?php echo esc_attr( $card['glyph'] ); ?>"></i></span>
				<div class="flex-grow-1 text-break">
					<a class="contact-card-title small fw-semibold stretched-link d-block text-reset text-decoration-none" href="<?php echo esc_url( $card['url'] ); ?>"<?php echo empty( $card['external'] ) ? '' : ' target="_blank" rel="noopener"'; ?>><?php echo esc_html( $card['title'] ); ?></a>
					<span class="contact-card-text small opacity-50 d-block"><?php echo esc_html( $card['text'] ); ?></span>
				</div>
				<i class="contact-card-arrow small fa-sharp fa-solid fa-arrow-right-long" aria-hidden="true"></i>
			</div>
		</div>
	<?php endforeach; ?>
</div>
