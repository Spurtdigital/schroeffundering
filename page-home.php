<?php /* Template Name: Page - Home */ get_header(); ?>

<?php
$applications = new WP_Query( [ 'post_type' => 'application', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ] );
?>

<section class="home-hero px-1">
	<div class="home-hero-card js-hero swiper position-relative bg-secondary text-white rounded-5 overflow-hidden">
		<div class="swiper-wrapper">
			<?php if ( have_rows( 'slides' ) ) : ?>
				<?php while ( have_rows( 'slides' ) ) : the_row(); $tag = 1 === get_row_index() ? 'h1' : 'h2'; ?>
					<div class="home-hero-slide swiper-slide position-relative d-flex align-items-end">
						<?php echo wp_get_attachment_image( get_sub_field( 'image' ), 'full', false, [ 'class' => 'home-hero-image position-absolute top-0 start-0 w-100 h-100 object-fit-cover', 'sizes' => '100vw', 'loading' => 1 === get_row_index() ? 'eager' : 'lazy', 'fetchpriority' => 1 === get_row_index() ? 'high' : 'auto' ] ); ?>
						<div class="home-hero-content container position-relative">
							<?php if ( get_sub_field( 'label' ) ) : ?>
								<span class="home-hero-badge d-inline-flex align-items-center gap-1 rounded-pill mb-2"><?php echo esc_html( get_sub_field( 'label' ) ); ?></span>
							<?php endif; ?>
							<<?php echo $tag; ?> class="home-hero-title display-1 mb-1"><?php echo creators_title( get_sub_field( 'title' ) ); ?></<?php echo $tag; ?>>
							<?php if ( get_sub_field( 'text' ) ) : ?>
								<p class="home-hero-text mb-0"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				<?php endwhile; ?>
			<?php else : ?>
				<div class="home-hero-slide swiper-slide position-relative d-flex align-items-end">
					<div class="home-hero-content container position-relative">
						<h1 class="home-hero-title display-1 mb-0"><?php the_title(); ?></h1>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( count( get_field( 'slides' ) ?: [] ) > 1 ) : ?>
			<div class="home-hero-controls position-absolute start-0 end-0">
				<div class="container d-flex justify-content-end">
					<div class="home-hero-nav">
						<div class="d-flex justify-content-between align-items-center gap-3 mb-1">
							<span class="xs" aria-hidden="true"><span class="js-hero-current">01</span> / <strong><?php echo esc_html( sprintf( '%02d', count( get_field( 'slides' ) ) ) ); ?></strong></span>
							<?php get_template_part( 'template-parts/components/component', 'slider-arrows', [ 'class' => 'slider-arrows--light', 'icon' => 'chevron' ] ); ?>
						</div>
						<div class="home-hero-bars js-hero-bars d-flex gap-1"></div>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="home-quote position-relative">
	<div class="container">
		<form class="home-quote-form bg-white rounded-4" method="get" action="<?php echo esc_url( creators_quote_url() ); ?>">
			<div class="row g-1">
				<div class="col-lg-3 col-sm-6">
					<label class="home-quote-field d-flex flex-column justify-content-center h-100 bg-body rounded-3 px-2">
						<span class="xs opacity-75"><?php esc_html_e( 'Wat bouw je', 'creators' ); ?></span>
						<select class="home-quote-select form-select form-select-sm fw-semibold border-0 shadow-none bg-transparent p-0" name="toepassing">
							<option value=""><?php esc_html_e( 'Kies toepassing', 'creators' ); ?></option>
							<?php foreach ( $applications->posts as $application ) : ?>
								<option><?php echo esc_html( get_the_title( $application ) ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				</div>
				<div class="col-lg-3 col-sm-6">
					<label class="home-quote-field d-flex flex-column justify-content-center h-100 bg-body rounded-3 px-2">
						<span class="xs opacity-75"><?php esc_html_e( 'Postcode', 'creators' ); ?></span>
						<input class="form-control form-control-sm fw-semibold border-0 shadow-none bg-transparent p-0" type="text" name="postcode" autocomplete="postal-code" placeholder="<?php esc_attr_e( '1234 AB', 'creators' ); ?>">
					</label>
				</div>
				<div class="col-lg-3 col-sm-6">
					<label class="home-quote-field d-flex flex-column justify-content-center h-100 bg-body rounded-3 px-2">
						<span class="xs opacity-75"><?php esc_html_e( 'Omvang', 'creators' ); ?></span>
						<input class="form-control form-control-sm fw-semibold border-0 shadow-none bg-transparent p-0" type="text" name="omvang" placeholder="<?php esc_attr_e( 'Bijv. 40 m²', 'creators' ); ?>">
					</label>
				</div>
				<div class="col-lg-3 col-sm-6">
					<button class="home-quote-button btn btn-primary btn-arrow w-100 h-100" type="submit">
						<?php esc_html_e( 'Offerte aanvragen', 'creators' ); ?>
						<span class="btn-arrow-icon rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right"></i></span>
					</button>
				</div>
			</div>
		</form>
		<?php get_template_part( 'template-parts/components/component', 'promises', [ 'class' => 'xs opacity-75 mt-2 mb-0' ] ); ?>
	</div>
</section>

<?php if ( $applications->have_posts() ) : ?>
	<section class="home-applications js-slider-section pt-lg-5 pt-4 pb-lg-9 pb-6 overflow-hidden">
		<div class="container">
			<?php get_template_part( 'template-parts/components/component', 'section-header', [ 'label' => get_field( 'applications_label' ), 'title' => get_field( 'applications_title' ) ?: __( 'Wat ga je bouwen?', 'creators' ), 'arrows' => true ] ); ?>

			<div class="slider js-slider swiper overflow-visible">
				<div class="swiper-wrapper row gx-2 flex-nowrap">
					<?php while ( $applications->have_posts() ) : $applications->the_post(); ?>
						<div class="swiper-slide col-10 col-md-6 col-xl-3 h-auto">
							<?php get_template_part( 'template-parts/blocks/block', 'application', [ 'number' => $applications->current_post + 1 ] ); ?>
						</div>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( have_rows( 'steps_items' ) ) : ?>
	<section class="home-steps js-steps pb-lg-9 pb-6">
		<div class="container">
			<div class="home-steps-card bg-secondary text-white rounded-5 p-lg-5 p-3">
				<div class="d-lg-flex justify-content-between align-items-end gap-4 mb-lg-4 mb-3">
					<div>
						<?php if ( get_field( 'steps_label' ) ) : ?>
							<span class="small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'steps_label' ) ); ?></span>
						<?php endif; ?>
						<h2 class="display-4 mb-lg-0 mb-1"><?php echo creators_heading( get_field( 'steps_title' ) ); ?></h2>
					</div>
					<p class="home-steps-intro small opacity-75 mb-0"><?php echo esc_html( get_field( 'steps_text' ) ); ?></p>
				</div>

				<div class="row gx-lg-3 gy-2">
					<div class="col-lg-6 order-last order-lg-first">
						<div class="d-flex flex-column justify-content-between h-100">
							<?php while ( have_rows( 'steps_items' ) ) : the_row(); $active = 1 === get_row_index(); ?>
								<button class="home-steps-item js-step<?php echo $active ? ' is-active' : ''; ?> d-flex align-items-center gap-2 w-100 rounded-3 px-2 py-1" type="button" aria-pressed="<?php echo $active ? 'true' : 'false'; ?>">
									<span class="home-steps-number xs flex-shrink-0"><?php echo esc_html( sprintf( '%02d', get_row_index() ) ); ?></span>
									<span class="flex-grow-1">
										<span class="small fw-semibold d-block"><?php echo esc_html( get_sub_field( 'title' ) ); ?></span>
										<span class="xs d-block opacity-50"><?php echo esc_html( get_sub_field( 'subtitle' ) ); ?></span>
									</span>
									<i class="home-steps-arrow fa-sharp fa-solid fa-arrow-right small" aria-hidden="true"></i>
								</button>
							<?php endwhile; ?>
						</div>
					</div>

					<div class="col-lg-6">
						<div class="home-steps-media position-relative overflow-hidden rounded-4" aria-live="polite">
							<?php while ( have_rows( 'steps_items' ) ) : the_row(); ?>
								<div class="step-panel js-step-panel<?php echo 1 === get_row_index() ? ' is-active' : ''; ?> position-absolute top-0 start-0 w-100 h-100">
									<?php echo wp_get_attachment_image( get_sub_field( 'image' ), 'large', false, [ 'class' => 'w-100 h-100 object-fit-cover' ] ); ?>
									<div class="home-steps-content position-absolute bg-white rounded-3 p-2">
										<span class="xs fw-semibold d-block text-primary"><?php echo esc_html( sprintf( __( 'Stap %02d', 'creators' ), get_row_index() ) ); ?></span>
										<h3 class="display-6 mb-1"><?php echo creators_heading( get_sub_field( 'title' ) ); ?></h3>
										<p class="xs opacity-75 mb-0"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
									</div>
								</div>
							<?php endwhile; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( have_rows( 'quality_items' ) ) : ?>
	<section class="home-quality js-slider-section pb-lg-9 pb-6">
		<div class="container">
			<?php get_template_part( 'template-parts/components/component', 'section-header', [ 'label' => get_field( 'quality_label' ), 'title' => get_field( 'quality_title' ), 'arrows' => count( get_field( 'quality_items' ) ) > 1 ] ); ?>

			<div class="home-quality-slider js-quality swiper">
				<div class="swiper-wrapper">
					<?php while ( have_rows( 'quality_items' ) ) : the_row(); ?>
						<div class="swiper-slide h-auto">
							<div class="home-quality-row row g-0 h-100">
								<div class="col-lg-6">
									<div class="home-quality-media overflow-hidden rounded-5">
										<?php echo wp_get_attachment_image( get_sub_field( 'image' ), 'large', false, [ 'class' => 'w-100 h-100 object-fit-cover' ] ); ?>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="home-quality-content d-flex flex-column justify-content-center align-items-start h-100 bg-white rounded-5 px-lg-6 px-3 py-lg-5 py-4">
										<span class="xs mb-2" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', get_row_index() ) ); ?><strong>/<?php echo esc_html( sprintf( '%02d', count( get_field( 'quality_items' ) ) ) ); ?></strong></span>
										<h3 class="home-quality-title display-4 mb-2"><?php echo creators_heading( get_sub_field( 'title' ) ); ?></h3>
										<p class="home-quality-text small mb-0"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
										<?php spurt_add_btns( get_sub_field( 'buttons' ) ?: [], 'mt-2' ); ?>
									</div>
								</div>
							</div>
						</div>
					<?php endwhile; ?>
				</div>
			</div>

			<?php if ( count( get_field( 'quality_items' ) ) > 1 ) : ?>
				<div class="home-quality-tabs js-quality-tabs d-flex gap-1 mt-2">
					<?php while ( have_rows( 'quality_items' ) ) : the_row(); ?>
						<button class="home-quality-tab slider-bar<?php echo 1 === get_row_index() ? ' is-active' : ''; ?> xs fw-semibold" type="button"><?php echo esc_html( get_sub_field( 'name' ) ); ?></button>
					<?php endwhile; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php $projects = new WP_Query( [ 'post_type' => 'project', 'posts_per_page' => 6, 'no_found_rows' => true ] ); ?>
<?php if ( $projects->have_posts() ) : ?>
	<section class="home-projects js-slider-section px-1 pb-lg-9 pb-6">
		<div class="home-projects-card bg-white rounded-5 overflow-hidden py-lg-7 py-5">
			<div class="container">
				<?php get_template_part( 'template-parts/components/component', 'section-header', [ 'label' => get_field( 'projects_label' ), 'title' => get_field( 'projects_title' ) ?: __( 'Recent gefundeerd', 'creators' ), 'arrows' => true ] ); ?>

				<div class="slider js-slider swiper overflow-visible">
					<div class="swiper-wrapper row gx-2 flex-nowrap">
						<?php while ( $projects->have_posts() ) : $projects->the_post(); ?>
							<div class="swiper-slide col-11 col-md-8 col-lg-6 h-auto">
								<?php get_template_part( 'template-parts/blocks/block', 'project', [ 'class' => 'block-project--pills', 'pills' => true ] ); ?>
							</div>
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php $articles = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true ] ); ?>
<?php if ( $articles->have_posts() ) : ?>
	<section class="home-news js-slider-section pb-lg-9 pb-6 overflow-hidden">
		<div class="container">
			<?php get_template_part( 'template-parts/components/component', 'section-header', [ 'label' => get_field( 'news_label' ), 'title' => get_field( 'news_title' ) ?: __( 'Lees je in voordat je bouwt', 'creators' ), 'arrows' => true ] ); ?>

			<div class="slider js-slider swiper overflow-visible">
				<div class="swiper-wrapper row gx-2 flex-nowrap">
					<?php while ( $articles->have_posts() ) : $articles->the_post(); ?>
						<div class="swiper-slide col-10 col-md-6 col-lg-4 h-auto">
							<?php get_template_part( 'template-parts/blocks/block', 'article' ); ?>
						</div>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/components/component', 'faq', [ 'call' => true ] ); ?>

<?php get_footer(); ?>
