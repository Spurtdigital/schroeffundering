<?php
/**
 * Uitklapbare FAQ-vragen. Standaard de repeater faq_questions van de pagina; in de builder een sub-veld.
 * Gebruik: get_template_part( 'template-parts/components/component', 'faq-list', [ 'field' => 'questions' ] );
 * Eigen vragen + de algemene uit Thema opties: [ 'sources' => [ false, 'option' ] ]
 */
$field = $args['field'] ?? 'faq_questions';
$open  = true;
?>
<div class="faq-list d-flex flex-column gap-1">
	<?php foreach ( $args['sources'] ?? [ false ] as $source ) : ?>
		<?php while ( have_rows( $field, $source ) ) : the_row(); ?>
			<details class="faq-item bg-white rounded-4"<?php echo $open ? ' open' : ''; ?>>
				<summary class="faq-question small fw-semibold d-flex justify-content-between align-items-center gap-3 px-lg-3 px-2">
					<?php echo esc_html( get_sub_field( 'question' ) ); ?>
					<span class="faq-toggle position-relative flex-shrink-0 rounded-circle" aria-hidden="true"></span>
				</summary>
				<div class="faq-answer small opacity-75 px-lg-3 px-2 pb-2">
					<?php echo wp_kses_post( get_sub_field( 'answer' ) ); ?>
				</div>
			</details>
			<?php $open = false; ?>
		<?php endwhile; ?>
	<?php endforeach; ?>
</div>
