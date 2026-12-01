<?php
/**
 * Uitklapbare FAQ-vragen. Standaard de repeater faq_questions van de pagina; in de builder een sub-veld.
 * Gebruik: get_template_part( 'template-parts/components/component', 'faq-list', [ 'field' => 'questions' ] );
 */
$field = $args['field'] ?? 'faq_questions';
?>
<div class="faq-list d-flex flex-column gap-1">
	<?php while ( have_rows( $field ) ) : the_row(); ?>
		<details class="faq-item bg-white rounded-3"<?php echo 1 === get_row_index() ? ' open' : ''; ?>>
			<summary class="faq-question fw-semibold d-flex justify-content-between align-items-center gap-3 px-2 py-2">
				<?php echo esc_html( get_sub_field( 'question' ) ); ?>
				<span class="faq-toggle position-relative flex-shrink-0 rounded-circle" aria-hidden="true"></span>
			</summary>
			<div class="faq-answer opacity-75 px-2 pb-2">
				<?php echo wp_kses_post( get_sub_field( 'answer' ) ); ?>
			</div>
		</details>
	<?php endwhile; ?>
</div>
