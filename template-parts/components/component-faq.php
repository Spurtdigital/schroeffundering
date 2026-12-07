<?php
/**
 * FAQ-blok met label, titel, tekst en uitklapbare vragen (velden van de huidige pagina).
 * Gebruik: get_template_part( 'template-parts/components/component', 'faq' );
 * Met een component rechts ernaast (titel + vragen dan links onder elkaar):
 * get_template_part( 'template-parts/components/component', 'faq', [ 'aside' => 'cta-card', 'aside_args' => get_field( 'cta' ) ] );
 * Met belknop en twee gelijke kolommen: get_template_part( ..., 'faq', [ 'call' => true ] );
 * Eigen vragen aangevuld met de algemene (Thema opties → Veelgestelde vragen): [ 'global' => true ]
 * Met aside: intro onder de titel [ 'intro' => true ], balk naar de klantenservice onder de vragen [ 'more' => true ]
 */
$source  = empty( $args['global'] ) ? false : 'option';
$sources = $source ? [ false, 'option' ] : [ false ];

if ( ! have_rows( 'faq_questions' ) && ! ( $source && have_rows( 'faq_questions', $source ) ) ) {
	return;
}

$aside = $args['aside'] ?? '';
$call  = ! empty( $args['call'] ) && get_field( 'algemeen_telefoonnummer', 'option' );
?>
<section class="faq pb-lg-9 pb-6">
	<div class="container">
		<?php if ( $aside ) : ?>
			<div class="row gy-4 gx-lg-3">
				<div class="col-lg-7">
					<span class="faq-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'faq_label', $source ) ); ?></span>
					<h2 class="display-4 mb-lg-3 mb-2"><?php echo creators_heading( get_field( 'faq_title', $source ) ); ?></h2>
					<?php if ( ! empty( $args['intro'] ) && get_field( 'faq_text', $source ) ) : ?>
						<p class="faq-intro faq-intro--wide opacity-75 mt-n1 mb-lg-3 mb-2"><?php echo esc_html( get_field( 'faq_text', $source ) ); ?></p>
					<?php endif; ?>
					<?php get_template_part( 'template-parts/components/component', 'faq-list', [ 'sources' => $sources ] ); ?>
					<?php if ( ! empty( $args['more'] ) && creators_page_by_template( 'page-klantenservice.php' ) ) : ?>
						<a class="faq-more small fw-semibold d-flex justify-content-between align-items-center gap-2 rounded-4 text-decoration-none px-lg-3 px-2 mt-1" href="<?php echo esc_url( get_permalink( creators_page_by_template( 'page-klantenservice.php' ) ) ); ?>">
							<span class="fw-normal"><?php esc_html_e( 'Staat je vraag er niet tussen?', 'creators' ); ?></span>
							<span><?php esc_html_e( 'Bekijk de klantenservice', 'creators' ); ?> <i class="fa-sharp fa-solid fa-arrow-right" aria-hidden="true"></i></span>
						</a>
					<?php endif; ?>
				</div>
				<div class="col-lg-5">
					<?php get_template_part( 'template-parts/components/component', $aside, $args['aside_args'] ?? [] ); ?>
				</div>
			</div>
		<?php else : ?>
			<div class="row gy-4 gx-lg-9">
				<div class="<?php echo $call ? 'col-lg-6' : 'col-lg-4'; ?>">
					<span class="faq-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'faq_label', $source ) ); ?></span>
					<h2 class="<?php echo $call ? 'display-5' : 'display-4'; ?> mb-2"><?php echo creators_heading( get_field( 'faq_title', $source ) ); ?></h2>
					<p class="faq-intro opacity-75 mb-0"><?php echo esc_html( get_field( 'faq_text', $source ) ); ?></p>
					<?php if ( $call ) : ?>
						<a class="btn btn-secondary mt-3" href="<?php echo esc_url( creators_tel( get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?>"><?php echo esc_html( sprintf( __( 'Bel %s', 'creators' ), get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?></a>
					<?php endif; ?>
				</div>
				<div class="<?php echo $call ? 'col-lg-6' : 'col-lg-8'; ?>">
					<?php get_template_part( 'template-parts/components/component', 'faq-list', [ 'sources' => $sources ] ); ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
