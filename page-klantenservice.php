<?php /* Template Name: Page - Klantenservice */ get_header(); ?>

<section class="customer-service-hero">
	<div class="container">
		<div class="customer-service-hero-card position-relative bg-secondary text-white rounded-5 overflow-hidden">
			<div class="row g-0">
				<div class="col-lg-7 px-lg-10 px-3 py-lg-6 py-5">
					<?php get_template_part( 'template-parts/components/component', 'breadcrumb' ); ?>

					<h1 class="display-1 mb-2"><?php echo get_field( 'hero_alternative_title' ) ? wp_kses( creators_markdown( get_field( 'hero_alternative_title' ) ), [ 'strong' => [], 'em' => [], 'br' => [] ] ) : get_the_title(); ?></h1>

					<?php if ( get_field( 'hero_text' ) ) : ?>
						<p class="customer-service-hero-text mb-3"><?php echo esc_html( get_field( 'hero_text' ) ); ?></p>
					<?php endif; ?>

					<form class="customer-service-search d-flex align-items-center bg-white rounded-3 p-1 mb-2" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<i class="fa-sharp fa-solid fa-magnifying-glass text-secondary px-2" aria-hidden="true"></i>
						<label class="visually-hidden" for="customer-service-search"><?php esc_html_e( 'Zoek een vraag', 'creators' ); ?></label>
						<input id="customer-service-search" class="customer-service-search-input form-control border-0 shadow-none bg-transparent px-0" type="search" name="s" placeholder="<?php esc_attr_e( 'Zoek een vraag, bijvoorbeeld levertijd', 'creators' ); ?>">
						<input type="hidden" name="post_type" value="customerservice">
						<button class="btn btn-primary" type="submit"><?php esc_html_e( 'Zoeken', 'creators' ); ?></button>
					</form>

					<?php if ( have_rows( 'hero_popular' ) ) : ?>
						<div class="customer-service-popular d-flex flex-wrap align-items-center gap-1">
							<span><?php esc_html_e( 'Veel gezocht:', 'creators' ); ?></span>
							<?php while ( have_rows( 'hero_popular' ) ) : the_row(); ?>
								<a class="customer-service-tag rounded-pill text-decoration-none" href="<?php echo esc_url( add_query_arg( [ 's' => get_sub_field( 'text' ), 'post_type' => 'customerservice' ], home_url( '/' ) ) ); ?>"><?php echo esc_html( get_sub_field( 'text' ) ); ?></a>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="col-lg-5 d-none d-lg-flex justify-content-center align-items-end">
					<?php $employee = creators_employee( get_field( 'hero_employee' ) ); ?>
					<?php echo wp_get_attachment_image( $employee['image'], 'large', false, [ 'class' => 'customer-service-hero-image', 'alt' => $employee['name'] ] ); ?>
				</div>
			</div>
		</div>

		<div class="mt-1">
			<?php get_template_part( 'template-parts/components/component', 'contact-cards' ); ?>
		</div>
	</div>
</section>

<section class="customer-service-knowledge pt-4 pb-lg-10 pb-6">
	<div class="container">
		<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-lg-3 mb-2">
			<div>
				<span class="customer-service-label d-block mb-1"><?php echo esc_html( get_field( 'knowledge_label' ) ); ?></span>
				<h2 class="display-2 mb-0"><?php echo esc_html( get_field( 'knowledge_title' ) ); ?></h2>
			</div>
			<span class="customer-service-count"><?php echo esc_html( wp_count_posts( 'customerservice' )->publish . ' ' . __( 'artikelen', 'creators' ) ); ?></span>
		</div>

		<div class="row g-2">
			<?php foreach ( get_terms( [ 'taxonomy' => 'categorie' ] ) as $i => $term ) : ?>
				<div class="col-xl-3 col-md-6">
					<div class="customer-service-topic h-100 bg-white rounded-4 p-lg-3 p-2">
						<div class="d-flex align-items-center gap-2 mb-2">
							<span class="customer-service-number d-flex justify-content-center align-items-center flex-shrink-0 rounded-3"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<div>
								<h3 class="customer-service-topic-title mb-0"><?php echo esc_html( $term->name ); ?></h3>
								<span class="customer-service-topic-count"><?php echo esc_html( $term->count . ' ' . __( 'artikelen', 'creators' ) ); ?></span>
							</div>
						</div>
						<ul class="customer-service-articles reset-list mb-0">
							<?php foreach ( get_posts( [ 'post_type' => 'customerservice', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'tax_query' => [ [ 'taxonomy' => 'categorie', 'terms' => $term->term_id ] ] ] ) as $article ) : ?>
								<li>
									<a class="customer-service-article d-flex justify-content-between align-items-center gap-2 text-reset text-decoration-none py-1" href="<?php echo esc_url( get_permalink( $article ) ); ?>">
										<?php echo esc_html( get_the_title( $article ) ); ?>
										<i class="customer-service-arrow fa-sharp fa-solid fa-arrow-right-long" aria-hidden="true"></i>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/components/component', 'usps' ); ?>

<?php get_template_part( 'template-parts/components/component', 'faq' ); ?>

<?php get_footer(); ?>
