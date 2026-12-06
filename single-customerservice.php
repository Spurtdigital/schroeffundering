<?php get_header(); ?>

<?php
/**
 * Klantenservice-artikel: content (tekst + afbeelding, flexibel) met links een navigatie.
 * Navigatie als boom (component-customer-service-nav): alleen het huidige pad klapt uit tot subonderwerpen en artikelen.
 */
?>

<section class="customer-service-single pt-lg-4 pt-2 pb-lg-9 pb-6">
	<div class="container">
		<div class="row gy-4 gx-xl-5">
			<article class="col-xl-9">
				<?php get_template_part( 'template-parts/components/component', 'breadcrumb' ); ?>

				<h1 class="display-3 mb-lg-4 mb-3"><?php the_title(); ?></h1>

				<?php if ( have_rows( 'content' ) ) : ?>
					<?php while ( have_rows( 'content' ) ) : the_row(); ?>
						<?php if ( 'text' === get_row_layout() ) : ?>
							<div class="customer-service-single-row builder-content">
								<?php echo wp_kses_post( get_sub_field( 'text' ) ); ?>
							</div>
						<?php elseif ( 'image' === get_row_layout() ) : ?>
							<figure class="customer-service-single-row mb-0">
								<?php echo wp_get_attachment_image( get_sub_field( 'image' ), 'large', false, [ 'class' => 'customer-service-single-image rounded-4' ] ); ?>
								<?php if ( get_sub_field( 'caption' ) ) : ?>
									<figcaption class="builder-caption small opacity-50 mt-1"><?php echo esc_html( get_sub_field( 'caption' ) ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>
					<?php endwhile; ?>
				<?php else : ?>
					<div class="builder-content">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>

				<div class="customer-service-single-help pt-lg-5 pt-4 mt-lg-5 mt-4">
					<h2 class="display-6 mb-2"><?php esc_html_e( 'Staat je antwoord er niet tussen?', 'creators' ); ?></h2>
					<?php get_template_part( 'template-parts/components/component', 'contact-cards', [ 'column' => 'col-12' ] ); ?>
				</div>
			</article>

			<aside class="col-xl-3 order-xl-first">
				<nav class="customer-service-nav bg-white rounded-3 p-3" aria-label="<?php esc_attr_e( 'Onderwerpen klantenservice', 'creators' ); ?>">
					<h2 class="display-6 mb-1"><?php esc_html_e( 'Onderwerpen', 'creators' ); ?></h2>

					<?php get_template_part( 'template-parts/components/component', 'customer-service-nav', [ 'trail' => creators_customer_service_trail() ] ); ?>

					<a class="customer-service-nav-back small fw-semibold d-flex align-items-center gap-1 text-decoration-none pt-2 mt-1" href="<?php echo esc_url( get_permalink( creators_page_by_template( 'page-klantenservice.php' ) ) ); ?>">
						<i class="fa-sharp fa-solid fa-arrow-left-long" aria-hidden="true"></i>
						<?php esc_html_e( 'Alle onderwerpen', 'creators' ); ?>
					</a>
				</nav>
			</aside>
		</div>
	</div>
</section>

<?php get_footer(); ?>
