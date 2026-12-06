<?php get_header(); ?>

<?php
/**
 * Toepassing: galerij + kaart met offerteknop, USP-strook, tekst met voordelen, dagplanning, offertewizard, reviews,
 * praktijkfoto's, veelgestelde vragen en andere toepassingen.
 * Gedeelde inhoud (label, USP's, voordelen, hulpblokken) komt uit Thema opties → Toepassingen.
 */
$images = array_unique( array_filter( array_merge( [ get_post_thumbnail_id() ], get_field( 'gallery' ) ?: [] ) ) );
?>

<section class="application-hero pt-lg-4 pt-2 pb-lg-4 pb-3">
	<div class="container">
		<?php get_template_part( 'template-parts/components/component', 'breadcrumb' ); ?>

		<div class="row gx-lg-4 gy-3">
			<div class="col-lg-7">
				<div class="js-slider-section">
					<div class="application-gallery js-gallery swiper position-relative rounded-5 overflow-hidden">
						<div class="swiper-wrapper">
							<?php foreach ( $images as $image ) : ?>
								<div class="swiper-slide">
									<?php echo wp_get_attachment_image( $image, 'full', false, [ 'class' => 'w-100 h-100 object-fit-cover', 'sizes' => '(min-width: 992px) 60vw, 100vw' ] ); ?>
								</div>
							<?php endforeach; ?>
						</div>

						<?php if ( get_field( 'applications_badge', 'option' ) ) : ?>
							<span class="application-badge fw-semibold position-absolute bg-primary text-white rounded-pill"><?php echo esc_html( get_field( 'applications_badge', 'option' ) ); ?></span>
						<?php endif; ?>

						<?php if ( count( $images ) > 1 ) : ?>
							<?php get_template_part( 'template-parts/components/component', 'slider-arrows', [ 'class' => 'slider-arrows--overlay position-absolute start-0 end-0 justify-content-between px-2' ] ); ?>
						<?php endif; ?>
					</div>

					<?php if ( count( $images ) > 1 ) : ?>
						<div class="application-thumbs js-gallery-thumbs d-flex gap-2 mt-lg-3 mt-2">
							<?php foreach ( array_values( $images ) as $i => $image ) : ?>
								<button class="application-thumb<?php echo 0 === $i ? ' is-active' : ''; ?> flex-shrink-0 overflow-hidden rounded-4 p-0" type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Toon foto %d', 'creators' ), $i + 1 ) ); ?>">
									<?php echo wp_get_attachment_image( $image, 'thumbnail', false, [ 'class' => 'w-100 h-100 object-fit-cover' ] ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="col-lg-5">
				<div class="application-card bg-white rounded-5 p-lg-4 p-3">
					<?php get_template_part( 'template-parts/components/component', 'rating' ); ?>

					<?php if ( get_field( 'applications_label', 'option' ) ) : ?>
						<span class="small fw-medium d-block text-primary mt-2"><?php echo esc_html( get_field( 'applications_label', 'option' ) ); ?></span>
					<?php endif; ?>
					<h1 class="display-4 mb-1"><?php echo creators_title( get_field( 'alternative_title' ) ?: sprintf( __( 'Schroeffundering voor **%s**', 'creators' ), get_the_title() ) ); ?></h1>
					<p class="application-intro small mb-3"><?php echo esc_html( get_field( 'intro' ) ?: get_field( 'subtitle' ) ); ?></p>

					<?php if ( creators_quote_url() ) : ?>
						<a class="application-button btn btn-primary mb-3" href="<?php echo esc_url( add_query_arg( 'toepassing', rawurlencode( html_entity_decode( get_the_title(), ENT_QUOTES ) ), creators_quote_url() ) ); ?>"><?php esc_html_e( 'Gratis offerte aanvragen', 'creators' ); ?></a>
					<?php endif; ?>

					<?php get_template_part( 'template-parts/components/component', 'usp-list', [ 'class' => 'usp-list--success gap-2 fw-medium' ] ); ?>
					<?php get_template_part( 'template-parts/components/component', 'help-link', [ 'class' => 'help-link--pill bg-body rounded-pill mt-3', 'title' => get_field( 'applications_question_title', 'option' ), 'text' => get_field( 'applications_question_text', 'option' ) ] ); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ( have_rows( 'applications_usps', 'option' ) ) : ?>
	<section class="application-usps pb-lg-5 pb-6">
		<div class="container">
			<div class="row g-1">
				<?php while ( have_rows( 'applications_usps', 'option' ) ) : the_row(); ?>
					<div class="col-xl-3 col-sm-6">
						<div class="application-usp d-flex align-items-center gap-2 h-100 bg-white rounded-4 p-2">
							<span class="application-usp-badge xs fw-semibold d-flex justify-content-center align-items-center flex-shrink-0 <?php echo get_sub_field( 'featured' ) ? 'bg-primary' : 'bg-secondary'; ?> text-white rounded-3"><?php echo esc_html( get_sub_field( 'badge' ) ); ?></span>
							<div>
								<strong class="small fw-semibold d-block"><?php echo esc_html( get_sub_field( 'title' ) ); ?></strong>
								<span class="xs opacity-75 d-block"><?php echo esc_html( get_sub_field( 'text' ) ); ?></span>
							</div>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( get_field( 'about_text' ) ) : ?>
	<section class="application-about pb-lg-5 pb-6">
		<div class="container">
			<div class="row gx-lg-4 gy-4">
				<div class="col-lg-7">
					<h2 class="display-4 mb-lg-3 mb-2"><?php echo creators_title( get_field( 'about_title' ) ?: sprintf( __( 'Een schroeffundament voor **%s**', 'creators' ), get_the_title() ) ); ?></h2>
					<div class="application-text builder-content small"><?php echo wp_kses_post( get_field( 'about_text' ) ); ?></div>
				</div>

				<div class="col-lg-5">
					<?php if ( have_rows( 'applications_advantages', 'option' ) ) : ?>
						<div class="bg-white rounded-5 p-lg-4 p-3 mb-1">
							<h2 class="display-5 fs-4 mb-2"><?php echo creators_heading( get_field( 'applications_advantages_title', 'option' ) ); ?></h2>
							<ul class="application-advantages small reset-list">
								<?php while ( have_rows( 'applications_advantages', 'option' ) ) : the_row(); ?>
									<li class="d-flex align-items-center gap-1 fw-medium py-1">
										<span class="application-check d-flex justify-content-center align-items-center flex-shrink-0 bg-primary text-white rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-check"></i></span>
										<?php echo esc_html( get_sub_field( 'text' ) ); ?>
									</li>
								<?php endwhile; ?>
							</ul>
						</div>
					<?php endif; ?>
					<?php get_template_part( 'template-parts/components/component', 'help-link', [ 'class' => 'help-link--dark bg-secondary text-white rounded-5', 'label' => get_field( 'applications_help_label', 'option' ), 'title' => get_field( 'applications_help_title', 'option' ), 'text' => get_field( 'applications_help_text', 'option' ) ] ); ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/components/component', 'timeline' ); ?>

<?php get_template_part( 'template-parts/components/component', 'quote-wizard' ); ?>

<?php get_template_part( 'template-parts/components/component', 'reviews', [ 'class' => 'pb-lg-7 pb-6', 'large' => true ] ); ?>

<?php if ( get_field( 'practice_gallery' ) ?: get_field( 'applications_practice_gallery', 'option' ) ) : ?>
	<section class="application-practice pb-lg-7 pb-6">
		<div class="bg-white rounded-5 py-lg-7 py-5">
			<div class="container">
				<div class="row g-2 align-items-end mb-lg-3 mb-2">
					<div class="col-lg-8">
						<h2 class="display-3 mb-0"><?php echo creators_title( get_field( 'practice_title' ) ?: sprintf( __( '%s in de **praktijk**', 'creators' ), get_the_title() ) ); ?></h2>
					</div>
					<div class="col-lg-4">
						<p class="application-practice-intro small opacity-75 mb-0"><?php echo esc_html( get_field( 'practice_text' ) ?: get_field( 'applications_practice_text', 'option' ) ); ?></p>
					</div>
				</div>
				<?php get_template_part( 'template-parts/components/component', 'photo-grid', [ 'images' => get_field( 'practice_gallery' ) ?: get_field( 'applications_practice_gallery', 'option' ) ] ); ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/components/component', 'faq', [ 'aside' => 'other-applications', 'global' => true ] ); ?>

<?php get_footer(); ?>
