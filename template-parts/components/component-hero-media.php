<?php
/**
 * Hero met tekst en afbeelding + medewerker-badge (velden uit de ACF-groep "Hero").
 * De afbeelding is de uitgelichte afbeelding van de pagina.
 * Gebruik: get_template_part( 'template-parts/components/component', 'hero-media', [ 'reverse' => true ] );
 * 'reverse' => true zet de afbeelding links.
 */
$reverse = ! empty( $args['reverse'] );
?>
<section class="hero-media pb-lg-3 pb-2">
	<div class="container">
		<div class="row align-items-center gy-4">
			<div class="<?php echo $reverse ? 'col-lg-5 offset-lg-1 order-lg-last' : 'col-lg-5'; ?>">
				<?php get_template_part( 'template-parts/components/component', 'breadcrumb' ); ?>

				<h1 class="display-1 mb-3">
					<?php echo get_field( 'hero_alternative_title' ) ? wp_kses( creators_markdown( get_field( 'hero_alternative_title' ) ), [ 'strong' => [], 'em' => [], 'br' => [] ] ) : get_the_title(); ?>
				</h1>

				<?php if ( get_field( 'hero_intro' ) ) : ?>
					<p class="hero-media-intro fw-bold mb-2"><?php echo esc_html( get_field( 'hero_intro' ) ); ?></p>
				<?php endif; ?>
				<p class="hero-media-text mb-3"><?php echo esc_html( get_field( 'hero_text' ) ); ?></p>

				<?php if ( get_field( 'hero_note_title' ) ) : ?>
					<div class="hero-media-note d-inline-flex align-items-center gap-1 bg-white rounded-2 p-1 mb-3">
						<?php echo wp_get_attachment_image( get_field( 'hero_note_image' ), 'thumbnail', false, [ 'class' => 'hero-media-note-image flex-shrink-0 rounded-1' ] ); ?>
						<div>
							<strong class="hero-media-note-title d-block"><?php echo esc_html( get_field( 'hero_note_title' ) ); ?></strong>
							<span class="hero-media-note-text d-block"><?php echo esc_html( get_field( 'hero_note_text' ) ); ?></span>
						</div>
					</div>
				<?php endif; ?>

				<?php spurt_add_btns( get_field( 'hero' )['buttons'] ?? [], 'd-flex flex-wrap gap-1' ); ?>

				<?php if ( get_field( 'hero_rating' ) ) : ?>
					<div class="mt-2">
						<?php get_template_part( 'template-parts/components/component', 'rating' ); ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="<?php echo $reverse ? 'col-lg-6' : 'col-lg-6 offset-lg-1'; ?>">
				<div class="hero-media-image-wrap position-relative overflow-hidden rounded-5">
					<?php the_post_thumbnail( 'large', [ 'class' => 'hero-media-image' ] ); ?>

					<?php if ( get_field( 'hero_badge_title' ) ) : ?>
						<div class="hero-media-badge position-absolute d-flex align-items-center gap-1 bg-white rounded-pill">
							<?php $employee = creators_employee( get_field( 'hero_employee' ) ); ?>
							<?php echo wp_get_attachment_image( $employee['image'], 'medium', false, [ 'class' => 'hero-media-badge-image flex-shrink-0 rounded-circle', 'alt' => $employee['name'] ] ); ?>
							<div class="pe-2">
								<strong class="hero-media-badge-title d-block"><?php echo esc_html( get_field( 'hero_badge_title' ) ); ?></strong>
								<span class="hero-media-badge-text d-block"><?php echo esc_html( get_field( 'hero_badge_text' ) ); ?></span>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
