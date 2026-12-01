<?php /* Template Name: Page - Over ons */ get_header(); ?>

<?php get_template_part( 'template-parts/components/component', 'hero-media', [ 'reverse' => true ] ); ?>

<?php if ( have_rows( 'values_items' ) ) : ?>
	<section class="about-values pt-lg-6 pt-4 pb-lg-3 pb-2">
		<div class="container">
			<span class="about-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'values_label' ) ); ?></span>
			<h2 class="display-3 mb-lg-3 mb-2"><?php echo esc_html( get_field( 'values_title' ) ); ?></h2>

			<div class="row g-2">
				<?php while ( have_rows( 'values_items' ) ) : the_row(); ?>
					<div class="col-lg-4">
						<div class="about-value h-100 bg-white rounded-4 p-lg-3 p-2">
							<span class="about-number small fw-bold d-flex justify-content-center align-items-center rounded-2 mb-2"><?php echo esc_html( sprintf( '%02d', get_row_index() ) ); ?></span>
							<h3 class="about-value-title display-6 mb-1"><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3>
							<p class="about-value-text small opacity-75 mb-0"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( get_field( 'team_title' ) ) : ?>
	<section class="about-team py-lg-3 py-2">
		<div class="container">
			<div class="about-team-card position-relative bg-secondary text-white rounded-5 overflow-hidden">
				<div class="row g-0 align-items-end">
					<div class="col-lg-3 d-none d-lg-flex justify-content-center align-self-end">
						<?php $employee = creators_employee( get_field( 'team_employee' ) ); ?>
						<?php echo wp_get_attachment_image( $employee['image'], 'large', false, [ 'class' => 'about-team-image', 'alt' => $employee['name'] ] ); ?>
					</div>
					<div class="col-lg-9 px-lg-6 px-3 py-lg-6 py-4 align-self-center">
						<span class="about-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'team_label' ) ); ?></span>
						<h2 class="display-3 mb-2"><?php echo esc_html( get_field( 'team_title' ) ); ?></h2>
						<p class="about-team-text small opacity-75 mb-3"><?php echo esc_html( get_field( 'team_text' ) ); ?></p>

						<?php if ( have_rows( 'team_steps' ) ) : ?>
							<ol class="about-steps reset-list row g-1 mb-0">
								<?php while ( have_rows( 'team_steps' ) ) : the_row(); ?>
									<li class="col-6 col-md">
										<div class="about-step h-100 rounded-3 p-2">
											<span class="about-step-number small fw-bold d-block"><?php echo esc_html( sprintf( '%02d', get_row_index() ) ); ?></span>
											<strong class="about-step-text small d-block"><?php echo esc_html( get_sub_field( 'text' ) ); ?></strong>
										</div>
									</li>
								<?php endwhile; ?>
							</ol>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( get_field( 'gallery' ) ) : ?>
	<section class="about-gallery bg-white rounded-5 py-lg-6 py-4 my-lg-6 my-4">
		<div class="container">
			<div class="row g-2">
				<div class="col-lg-8">
					<?php echo wp_get_attachment_image( get_field( 'gallery' )[0], 'large', false, [ 'class' => 'about-gallery-image about-gallery-image--large rounded-4' ] ); ?>
				</div>
				<div class="col-lg-4 d-flex flex-column gap-2">
					<?php foreach ( array_slice( get_field( 'gallery' ), 1, 2 ) as $image ) : ?>
						<?php echo wp_get_attachment_image( $image, 'large', false, [ 'class' => 'about-gallery-image rounded-4' ] ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/components/component', 'reviews' ); ?>

<?php if ( get_field( 'cta_title' ) ) : ?>
	<section class="about-cta pb-lg-10 pb-6">
		<div class="container">
			<div class="about-cta-card d-md-flex justify-content-between align-items-center gap-3 bg-white rounded-5 p-lg-4 p-3">
				<div class="mb-md-0 mb-2">
					<span class="about-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'cta_label' ) ); ?></span>
					<h2 class="display-4 mb-1"><?php echo esc_html( get_field( 'cta_title' ) ); ?></h2>
					<p class="about-cta-text small opacity-75 mb-0"><?php echo esc_html( get_field( 'cta_text' ) ); ?></p>
				</div>
				<?php spurt_add_btns( get_field( 'cta' )['buttons'] ?? [], 'flex-shrink-0' ); ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_footer(); ?>
