<?php
/**
 * FAQ-blok met label, titel, tekst en uitklapbare vragen (velden van de huidige pagina).
 * Gebruik: get_template_part( 'template-parts/components/component', 'faq' );
 * Met een component rechts ernaast (titel + vragen dan links onder elkaar):
 * get_template_part( 'template-parts/components/component', 'faq', [ 'aside' => 'cta-card', 'aside_args' => get_field( 'cta' ) ] );
 * Met belknop en twee gelijke kolommen: get_template_part( ..., 'faq', [ 'call' => true ] );
 */
if ( ! have_rows( 'faq_questions' ) ) {
	return;
}

$aside = $args['aside'] ?? '';
$call  = ! empty( $args['call'] ) && get_field( 'algemeen_telefoonnummer', 'option' );
?>
<section class="faq pb-lg-10 pb-6">
	<div class="container">
		<?php if ( $aside ) : ?>
			<div class="row gy-4 gx-lg-4">
				<div class="col-lg-7">
					<span class="faq-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'faq_label' ) ); ?></span>
					<h2 class="display-4 mb-3"><?php echo esc_html( get_field( 'faq_title' ) ); ?></h2>
					<?php get_template_part( 'template-parts/components/component', 'faq-list' ); ?>
				</div>
				<div class="col-lg-5">
					<?php get_template_part( 'template-parts/components/component', $aside, $args['aside_args'] ?? [] ); ?>
				</div>
			</div>
		<?php else : ?>
			<div class="row gy-4 gx-lg-10">
				<div class="<?php echo $call ? 'col-lg-6' : 'col-lg-4'; ?>">
					<span class="faq-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'faq_label' ) ); ?></span>
					<h2 class="display-4 mb-2"><?php echo esc_html( get_field( 'faq_title' ) ); ?></h2>
					<p class="faq-intro opacity-75 mb-0"><?php echo esc_html( get_field( 'faq_text' ) ); ?></p>
					<?php if ( $call ) : ?>
						<a class="btn btn-secondary mt-3" href="<?php echo esc_url( creators_tel( get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?>"><?php echo esc_html( sprintf( __( 'Bel %s', 'creators' ), get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?></a>
					<?php endif; ?>
				</div>
				<div class="<?php echo $call ? 'col-lg-6' : 'col-lg-8'; ?>">
					<?php get_template_part( 'template-parts/components/component', 'faq-list' ); ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
