<?php /* Template Name: Page - Werkgebied */ get_header(); ?>

<section class="area pt-lg-4 pt-2 pb-lg-9 pb-6">
	<div class="container">
		<?php get_template_part( 'template-parts/components/component', 'breadcrumb' ); ?>

		<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-lg-4 mb-3">
			<div>
				<h1 class="display-3 mb-1"><?php echo creators_title( get_field( 'alternative_title' ) ); ?></h1>
				<?php if ( get_field( 'intro' ) ) : ?>
					<p class="area-intro small opacity-75 mb-0"><?php echo esc_html( get_field( 'intro' ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php get_template_part( 'template-parts/components/component', 'rating' ); ?>
		</div>

		<div class="row g-lg-3 g-2">
			<div class="area-aside col-lg-5 align-self-lg-start">
				<?php get_template_part( 'template-parts/components/component', 'map', [ 'class' => 'area-map' ] ); ?>
			</div>

			<div class="col-lg-7">
				<div class="row g-2">
					<?php foreach ( get_posts( [ 'post_type' => 'local', 'post_parent' => 0, 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ] ) as $region ) : ?>
						<div class="col-md-6">
							<div class="area-region h-100 bg-white rounded-4 p-lg-3 p-2">
								<a class="area-region-title d-flex justify-content-between align-items-center gap-1 text-decoration-none" href="<?php echo esc_url( get_permalink( $region ) ); ?>">
									<h2 class="display-6 mb-0"><?php echo esc_html( get_the_title( $region ) ); ?></h2>
									<i class="fa-sharp fa-solid fa-arrow-right text-primary" aria-hidden="true"></i>
								</a>
								<?php $places = get_posts( [ 'post_type' => 'local', 'post_parent' => $region->ID, 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ] ); ?>
								<?php if ( $places ) : ?>
									<ul class="area-places small reset-list mt-1 mb-0">
										<?php foreach ( $places as $place ) : ?>
											<li>
												<a class="area-place d-flex justify-content-between align-items-center gap-1 text-decoration-none py-1" href="<?php echo esc_url( get_permalink( $place ) ); ?>">
													<?php echo esc_html( get_the_title( $place ) ); ?>
													<i class="fa-sharp fa-solid fa-chevron-right xs opacity-50" aria-hidden="true"></i>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/components/component', 'faq', [ 'aside' => 'cta-card' ] ); ?>

<?php get_footer(); ?>
