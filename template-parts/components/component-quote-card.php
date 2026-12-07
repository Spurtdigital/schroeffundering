<?php
/**
 * Offertekaart: kies een toepassing (eerste 4, met foto) en ga door naar het offerteformulier (Thema opties → Local).
 * Gebruik: get_template_part( 'template-parts/components/component', 'quote-card' );
 */
if ( ! creators_quote_url() ) {
	return;
}
?>
<form class="quote-card bg-white rounded-4 text-secondary p-2" method="get" action="<?php echo esc_url( creators_quote_url() ); ?>">
	<div class="d-flex justify-content-between align-items-start gap-2 px-1 pt-1 mb-2">
		<div>
			<h2 class="display-6 mb-0"><?php echo creators_heading( get_field( 'local_quote_title', 'option' ) ?: __( 'Wat wil je funderen?', 'creators' ) ); ?></h2>
			<p class="xs opacity-75 mb-0"><?php echo esc_html( get_field( 'local_quote_text', 'option' ) ?: __( 'Kies je project, binnen 24 uur je offerte', 'creators' ) ); ?></p>
		</div>
		<?php if ( get_field( 'reviews_score', 'option' ) ) : ?>
			<span class="xs fw-semibold d-flex align-items-center gap-1 flex-shrink-0">
				<?php get_template_part( 'template-parts/components/component', 'stars' ); ?>
				<?php echo esc_html( get_field( 'reviews_score', 'option' ) ); ?>
			</span>
		<?php endif; ?>
	</div>

	<fieldset class="row g-1 mb-1">
		<legend class="visually-hidden"><?php esc_html_e( 'Kies je project', 'creators' ); ?></legend>
		<?php foreach ( get_posts( [ 'post_type' => 'application', 'posts_per_page' => 4, 'orderby' => 'menu_order title', 'order' => 'ASC' ] ) as $application ) : ?>
			<div class="col-6">
				<label class="quote-card-option d-flex align-items-center gap-1 h-100 rounded-3 p-1">
					<input class="visually-hidden" type="radio" name="toepassing" value="<?php echo esc_attr( html_entity_decode( get_the_title( $application ), ENT_QUOTES ) ); ?>">
					<?php echo get_the_post_thumbnail( $application, 'thumbnail', [ 'class' => 'quote-card-image flex-shrink-0 rounded-2 object-fit-cover', 'alt' => '' ] ); ?>
					<span class="small fw-semibold"><?php echo esc_html( get_the_title( $application ) ); ?></span>
				</label>
			</div>
		<?php endforeach; ?>
	</fieldset>

	<button class="btn btn-primary btn-lg w-100" type="submit"><?php esc_html_e( 'Vraag je offerte aan', 'creators' ); ?> <i class="fa-sharp fa-solid fa-arrow-right" aria-hidden="true"></i></button>
	<?php get_template_part( 'template-parts/components/component', 'promises', [ 'class' => 'xs opacity-75 mt-1 mb-0' ] ); ?>
</form>
