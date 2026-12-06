<?php
/**
 * Offertewizard: vragen (Thema opties → Toepassingen) en als laatste stap het contactformulier van de contactpagina.
 * Vraag 1 gebruikt de antwoorden van de toepassing, anders de lijst met toepassingen. De antwoorden komen in het berichtveld (app.js).
 * Gebruik: get_template_part( 'template-parts/components/component', 'quote-wizard' );
 */
$form      = absint( get_field( 'form_form', creators_page_by_template( 'page-contact.php' ) ) );
$questions = get_field( 'applications_quote_questions', 'option' ) ?: [];

if ( ! $form || ! $questions ) {
	return;
}

$questions[0]['answers'] = get_field( 'answers' ) ?: array_map( fn( $id ) => [ 'title' => html_entity_decode( get_the_title( $id ), ENT_QUOTES ), 'text' => get_field( 'subtitle', $id ) ], get_posts( [ 'post_type' => 'application', 'posts_per_page' => -1, 'fields' => 'ids', 'orderby' => 'menu_order title', 'order' => 'ASC' ] ) );

$total    = count( $questions ) + 1;
$employee = creators_employee( get_field( 'applications_employee', 'option' ) );
?>
<section id="offerte" class="wizard pb-lg-7 pb-6">
	<div class="container">
		<div class="bg-secondary text-white rounded-5 overflow-hidden px-lg-4 px-3 py-lg-5 py-3">
			<div class="row gx-lg-4 gy-4">
				<div class="col-lg-5 d-flex flex-column">
					<span class="small fw-semibold d-block text-primary mb-1"><?php echo esc_html( sprintf( __( 'Offerte voor je %s', 'creators' ), mb_strtolower( html_entity_decode( get_the_title(), ENT_QUOTES ) ) ) ); ?></span>
					<h2 class="display-4 mb-2"><?php echo creators_title( get_field( 'applications_quote_title', 'option' ) ); ?></h2>
					<p class="small opacity-75 mb-3"><?php echo esc_html( get_field( 'applications_quote_text', 'option' ) ); ?></p>

					<?php if ( have_rows( 'applications_quote_steps', 'option' ) ) : ?>
						<ol class="wizard-steps reset-list d-flex flex-column gap-2">
							<?php while ( have_rows( 'applications_quote_steps', 'option' ) ) : the_row(); ?>
								<li class="wizard-step position-relative d-flex align-items-center gap-2">
									<span class="wizard-number xs fw-semibold position-relative d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle"><?php echo esc_html( get_row_index() ); ?></span>
									<span>
										<strong class="small fw-semibold d-block"><?php echo esc_html( get_sub_field( 'title' ) ); ?></strong>
										<span class="xs opacity-50 d-block"><?php echo esc_html( get_sub_field( 'text' ) ); ?></span>
									</span>
								</li>
							<?php endwhile; ?>
						</ol>
					<?php endif; ?>

					<?php if ( get_field( 'algemeen_telefoonnummer', 'option' ) ) : ?>
						<div class="wizard-call d-flex align-items-end gap-2 mt-auto pt-3">
							<?php echo wp_get_attachment_image( $employee['image'], 'medium', false, [ 'class' => 'wizard-image flex-shrink-0', 'alt' => $employee['name'] ] ); ?>
							<a class="wizard-bubble flex-grow-1 bg-white rounded-3 text-decoration-none p-2 mb-3" href="<?php echo esc_url( creators_tel( get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?>">
								<strong class="small fw-semibold d-block"><?php esc_html_e( 'Liever even bellen?', 'creators' ); ?></strong>
								<span class="xs opacity-75 d-block"><?php echo esc_html( implode( ' · ', array_filter( [ get_field( 'algemeen_telefoonnummer', 'option' ), get_field( 'contact_phone_text', 'option' ) ] ) ) ); ?></span>
							</a>
						</div>
					<?php endif; ?>
				</div>

				<div class="col-lg-7">
					<div class="wizard-card js-wizard d-flex flex-column h-100 bg-white rounded-4 p-lg-4 p-3">
						<div class="xs fw-semibold d-flex justify-content-between gap-2 mb-1">
							<span><?php printf( esc_html__( 'Vraag %1$s van %2$d', 'creators' ), '<span class="js-wizard-current">1</span>', $total ); ?></span>
							<span class="text-primary"><?php esc_html_e( '± 30 seconden', 'creators' ); ?></span>
						</div>
						<div class="d-flex gap-1 mb-3" aria-hidden="true">
							<?php for ( $i = 0; $i < $total; $i++ ) : ?>
								<span class="wizard-bar js-wizard-bar<?php echo 0 === $i ? ' is-active' : ''; ?> flex-grow-1"></span>
							<?php endfor; ?>
						</div>

						<?php foreach ( $questions as $i => $question ) : ?>
							<div class="js-wizard-step" data-question="<?php echo esc_attr( $question['question'] ); ?>"<?php echo $i ? ' hidden' : ''; ?>>
								<h3 class="wizard-title js-wizard-title display-5 fs-4 mb-2" tabindex="-1"><?php echo esc_html( $question['question'] ); ?></h3>
								<div class="row g-1">
									<?php foreach ( $question['answers'] ?: [] as $answer ) : ?>
										<div class="col-sm-6">
											<button class="wizard-answer js-wizard-answer d-flex justify-content-between align-items-center gap-2 w-100 h-100 bg-white rounded-3 p-2" type="button" data-answer="<?php echo esc_attr( $answer['title'] ); ?>">
												<span>
													<strong class="small fw-semibold d-block"><?php echo esc_html( $answer['title'] ); ?></strong>
													<?php if ( $answer['text'] ) : ?>
														<span class="xs opacity-75 d-block"><?php echo esc_html( $answer['text'] ); ?></span>
													<?php endif; ?>
												</span>
												<span class="wizard-arrow d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right small"></i></span>
											</button>
										</div>
									<?php endforeach; ?>
								</div>
								<p class="xs opacity-50 mt-2 mb-0"><?php esc_html_e( 'Kies een antwoord, je gaat automatisch door.', 'creators' ); ?></p>
							</div>
						<?php endforeach; ?>

						<div class="js-wizard-step" hidden>
							<h3 class="wizard-title js-wizard-title display-5 fs-4 mb-2" tabindex="-1"><?php esc_html_e( 'Waar mogen we je offerte naartoe sturen?', 'creators' ); ?></h3>
							<div class="contact-form">
								<?php echo do_shortcode( '[contact-form-7 id="' . $form . '"]' ); ?>
							</div>
						</div>

						<div class="mt-auto">
							<button class="wizard-back js-wizard-back xs fw-semibold mt-2" type="button" hidden><i class="fa-sharp fa-solid fa-arrow-left" aria-hidden="true"></i> <?php esc_html_e( 'Vorige vraag', 'creators' ); ?></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
