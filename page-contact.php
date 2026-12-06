<?php /* Template Name: Page - Contact */ get_header(); ?>

<?php get_template_part( 'template-parts/components/component', 'hero-media' ); ?>

<section class="contact-channels-section py-lg-3 py-2">
	<div class="container">
		<?php get_template_part( 'template-parts/components/component', 'contact-channels' ); ?>
	</div>
</section>

<section id="contactformulier" class="contact-form-section py-lg-3 py-2">
	<div class="container">
		<div class="contact-form-card bg-gray-200 rounded-5 p-lg-3 p-2">
			<div class="row gy-3">
				<div class="col-lg-5 d-flex flex-column px-lg-2 pt-lg-3">
					<span class="contact-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'form_label' ) ); ?></span>
					<h2 class="display-3 mb-1"><?php echo creators_heading( get_field( 'form_title' ) ); ?></h2>
					<p class="contact-text small opacity-75 mb-2"><?php echo esc_html( get_field( 'form_text' ) ); ?></p>

					<div class="mb-lg-3">
						<?php get_template_part( 'template-parts/components/component', 'usp-list' ); ?>
					</div>

					<?php if ( get_field( 'form_image' ) ) : ?>
						<div class="contact-quote position-relative flex-grow-1 overflow-hidden rounded-4 d-none d-lg-block">
							<?php echo wp_get_attachment_image( get_field( 'form_image' ), 'large', false, [ 'class' => 'contact-quote-image' ] ); ?>
							<?php if ( get_field( 'form_quote' ) ) : ?>
								<blockquote class="contact-quote-card position-absolute bg-white rounded-3 p-2 mb-0">
									<p class="contact-quote-text small fw-semibold mb-1"><?php echo esc_html( get_field( 'form_quote' ) ); ?></p>
									<cite class="contact-quote-author small opacity-50 d-block"><?php echo esc_html( get_field( 'form_quote_author' ) ); ?></cite>
								</blockquote>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="col-lg-7">
					<div class="contact-form h-100 bg-white rounded-4 p-lg-3 p-2">
						<?php echo do_shortcode( '[contact-form-7 id="' . absint( get_field( 'form_form' ) ) . '"]' ); ?>
						<?php get_template_part( 'template-parts/components/component', 'promises', [ 'class' => 'contact-form-note xs opacity-50 mt-lg-3 mt-1 mb-0' ] ); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="contact-visit pt-lg-3 pt-2 pb-lg-9 pb-6">
	<div class="container">
		<div class="row g-2">
			<div class="col-lg-7">
				<div class="contact-map position-relative h-100 overflow-hidden rounded-5">
					<?php echo wp_get_attachment_image( get_field( 'visit_map' ), 'large', false, [ 'class' => 'contact-map-image' ] ); ?>
					<?php if ( get_field( 'visit_show_pins' ) ) : while ( have_rows( 'visit_pins' ) ) : the_row(); ?>
						<span class="contact-pin<?php echo get_sub_field( 'highlight' ) ? ' contact-pin--highlight' : ''; ?> position-absolute d-flex align-items-center gap-1" style="left: <?php echo esc_attr( (float) get_sub_field( 'x' ) ); ?>%; top: <?php echo esc_attr( (float) get_sub_field( 'y' ) ); ?>%;">
							<span class="contact-pin-dot rounded-circle"></span>
							<span class="contact-pin-label fw-semibold rounded-pill"><?php echo esc_html( get_sub_field( 'name' ) ); ?></span>
						</span>
					<?php endwhile; endif; ?>
				</div>
			</div>

			<div class="col-lg-5">
				<div class="contact-visit-card h-100 bg-white rounded-5 p-lg-3 p-2">
					<span class="contact-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'visit_label' ) ); ?></span>
					<h2 class="display-4 mb-1"><?php echo esc_html( get_field( 'algemeen_bedrijfsnaam', 'option' ) ); ?></h2>
					<div class="contact-details small row gx-2 gy-1 pb-2 mb-2">
						<address class="col-auto mb-0">
							<?php echo esc_html( get_field( 'algemeen_straatnaam', 'option' ) ); ?><br>
							<?php echo esc_html( get_field( 'algemeen_postcode', 'option' ) . ' ' . get_field( 'algemeen_plaats', 'option' ) ); ?>
						</address>
						<div class="col">
							<a class="contact-details-link" href="<?php echo esc_url( creators_tel( get_field( 'algemeen_telefoonnummer', 'option' ) ) ); ?>"><?php echo esc_html( get_field( 'algemeen_telefoonnummer', 'option' ) ); ?></a><br>
							<a class="contact-details-link" href="mailto:<?php echo esc_attr( creators_email() ); ?>"><?php echo esc_html( creators_email() ); ?></a>
						</div>
						<?php if ( get_field( 'kvk_nummer', 'option' ) || get_field( 'btw_nummer', 'option' ) ) : ?>
							<span class="contact-details-small small opacity-50 col-12">
								<?php echo esc_html( implode( ' · ', array_filter( [ get_field( 'kvk_nummer', 'option' ) ? 'KvK ' . get_field( 'kvk_nummer', 'option' ) : '', get_field( 'btw_nummer', 'option' ) ? 'Btw ' . get_field( 'btw_nummer', 'option' ) : '' ] ) ) ); ?>
							</span>
						<?php endif; ?>
					</div>

					<div class="mb-3">
						<?php get_template_part( 'template-parts/components/component', 'opening-hours' ); ?>
					</div>

					<a class="btn btn-secondary w-100" href="<?php echo esc_url( creators_route_url() ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( 'Plan je route', 'creators' ); ?> <i class="fa-sharp fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
