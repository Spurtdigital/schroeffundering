<?php get_header(); ?>

<section class="project-hero pb-lg-6 pb-4">
	<div class="container">
		<div class="project-hero-card position-relative d-flex flex-column justify-content-between text-white rounded-5 overflow-hidden px-lg-10 px-3 py-lg-5 py-3">
			<?php the_post_thumbnail( 'full', [ 'class' => 'project-hero-image js-project-hero-image position-absolute' ] ); ?>

			<div class="project-hero-top position-relative d-flex flex-wrap justify-content-between align-items-start gap-2">
				<?php get_template_part( 'template-parts/components/component', 'breadcrumb', [ 'parent' => creators_page_by_template( 'page-project.php' ) ] ); ?>

				<?php if ( get_field( 'hero_gallery' ) ) : ?>
					<div class="project-hero-thumbs d-none d-md-flex gap-1">
						<?php foreach ( array_merge( [ get_post_thumbnail_id() ], get_field( 'hero_gallery' ) ) as $i => $image ) : ?>
							<button class="project-hero-thumb js-project-hero-thumb<?php echo 0 === $i ? ' is-active' : ''; ?> overflow-hidden rounded-3 p-0" type="button" data-src="<?php echo esc_url( wp_get_attachment_image_url( $image, 'full' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Toon foto %d', 'creators' ), $i + 1 ) ); ?>">
								<?php echo wp_get_attachment_image( $image, 'thumbnail', false, [ 'class' => 'project-hero-thumb-image' ] ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="row position-relative align-items-end gy-3">
				<div class="col-xl-7 col-lg-6">
					<div class="d-flex flex-wrap gap-1 mb-2">
						<?php if ( get_field( 'application' ) ) : ?>
							<span class="project-hero-badge bg-primary rounded-pill"><?php echo esc_html( get_the_title( get_field( 'application' ) ) ); ?></span>
						<?php endif; ?>
						<?php if ( get_field( 'location' ) ) : ?>
							<span class="project-hero-badge project-hero-badge--location d-flex align-items-center gap-1 bg-white rounded-pill"><?php echo esc_html( get_field( 'location' ) ); ?></span>
						<?php endif; ?>
					</div>
					<h1 class="project-hero-title display-1 mb-2"><?php echo creators_title( get_field( 'hero_alternative_title' ) ); ?></h1>
					<p class="project-hero-intro mb-0"><?php echo esc_html( get_field( 'hero_intro' ) ); ?></p>
				</div>

				<div class="col-xl-5 col-lg-6">
					<div class="project-hero-panel bg-white rounded-4 p-1">
						<?php if ( have_rows( 'hero_specs' ) ) : ?>
							<dl class="row g-1 mb-1">
								<?php while ( have_rows( 'hero_specs' ) ) : the_row(); ?>
									<div class="col">
										<div class="project-hero-spec h-100 rounded-3 p-2">
											<dt class="project-hero-spec-label"><?php echo esc_html( get_sub_field( 'label' ) ); ?></dt>
											<dd class="project-hero-spec-value mb-0"><?php echo esc_html( get_sub_field( 'value' ) ); ?></dd>
										</div>
									</div>
								<?php endwhile; ?>
							</dl>
						<?php endif; ?>

						<a class="project-hero-button btn btn-primary w-100" href="<?php echo esc_url( get_field( 'contact_page', 'option' ) . '#contactformulier' ); ?>">
							<?php esc_html_e( 'Ook zo\'n project? Vraag je offerte aan', 'creators' ); ?> <i class="fa-sharp fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
						</a>
						<p class="project-hero-note d-flex justify-content-center flex-wrap gap-2 mt-1 mb-1">
							<span><i class="fa-sharp fa-solid fa-check" aria-hidden="true"></i> <?php esc_html_e( 'Binnen 24 uur een offerte', 'creators' ); ?></span>
							<span><i class="fa-sharp fa-solid fa-check" aria-hidden="true"></i> <?php esc_html_e( '100% vrijblijvend', 'creators' ); ?></span>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/layouts/layout', 'builder' ); ?>

<?php get_footer(); ?>
