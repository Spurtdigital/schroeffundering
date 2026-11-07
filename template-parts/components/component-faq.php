<?php
/**
 * FAQ-blok met label, titel, tekst en uitklapbare vragen (velden van de huidige pagina).
 * Gebruik: get_template_part( 'template-parts/components/component', 'faq' );
 */
if ( ! have_rows( 'faq_questions' ) ) {
	return;
}
?>
<section class="faq pb-lg-10 pb-6">
	<div class="container">
		<div class="row gy-4 gx-lg-10">
			<div class="col-lg-4">
				<span class="faq-label d-block mb-1"><?php echo esc_html( get_field( 'faq_label' ) ); ?></span>
				<h2 class="display-4 fw-bold mb-2"><?php echo esc_html( get_field( 'faq_title' ) ); ?></h2>
				<p class="faq-intro mb-0"><?php echo esc_html( get_field( 'faq_text' ) ); ?></p>
			</div>

			<div class="col-lg-8">
				<div class="faq-list d-flex flex-column gap-1">
					<?php while ( have_rows( 'faq_questions' ) ) : the_row(); ?>
						<details class="faq-item bg-white rounded-3"<?php echo 1 === get_row_index() ? ' open' : ''; ?>>
							<summary class="faq-question d-flex justify-content-between align-items-center gap-3 px-2 py-2">
								<?php echo esc_html( get_sub_field( 'question' ) ); ?>
								<span class="faq-toggle position-relative flex-shrink-0 rounded-circle" aria-hidden="true"></span>
							</summary>
							<div class="faq-answer px-2 pb-2">
								<?php echo wp_kses_post( get_sub_field( 'answer' ) ); ?>
							</div>
						</details>
					<?php endwhile; ?>
				</div>
			</div>
		</div>
	</div>
</section>
