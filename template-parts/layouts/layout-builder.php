<?php
/**
 * Contentbuilder (ACF flexible content "builder").
 * Gebruik: get_template_part( 'template-parts/layouts/layout', 'builder' );
 * Elke rij heeft de optie "Achtergrond: wit" (builder-row--white).
 */
while ( have_rows( 'builder' ) ) : the_row();
	$white = 'white' === get_sub_field( 'background' ) ? ' builder-row--white' : '';

	if ( 'split' === get_row_layout() ) : ?>
		<section class="builder-row builder-split<?php echo $white; ?>">
			<div class="container d-flex flex-column gap-lg-5 gap-4">
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
					<div class="row align-items-center gy-3">
						<div class="col-lg-5 offset-lg-1<?php echo 'right' === get_sub_field( 'image_position' ) ? ' order-lg-last' : ''; ?>">
							<?php echo wp_get_attachment_image( get_sub_field( 'image' ), 'large', false, [ 'class' => 'builder-split-image rounded-4' ] ); ?>
						</div>
						<div class="col-lg-5 offset-lg-1">
							<?php if ( get_sub_field( 'number' ) || get_sub_field( 'label' ) ) : ?>
								<span class="builder-split-label small fw-semibold d-flex align-items-center gap-1 text-primary mb-1">
									<?php if ( get_sub_field( 'number' ) ) : ?>
										<span class="builder-split-number small d-flex justify-content-center align-items-center rounded-circle"><?php echo esc_html( get_sub_field( 'number' ) ); ?></span>
									<?php endif; ?>
									<?php echo esc_html( get_sub_field( 'label' ) ); ?>
								</span>
							<?php endif; ?>
							<h2 class="display-4 mb-2"><?php echo creators_heading( get_sub_field( 'title' ) ); ?></h2>
							<div class="builder-split-text small opacity-75"><?php echo wp_kses_post( get_sub_field( 'text' ) ); ?></div>
							<?php spurt_add_btns( get_sub_field( 'buttons' ), 'mt-3' ); ?>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
		</section>

	<?php elseif ( 'text' === get_row_layout() ) : ?>
		<section class="builder-row builder-text<?php echo $white; ?>">
			<div class="container">
				<div class="row gy-3">
					<div class="col-lg-4 offset-lg-1">
						<span class="builder-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_sub_field( 'label' ) ); ?></span>
						<h2 class="display-4 mb-0"><?php echo creators_heading( get_sub_field( 'title' ) ); ?></h2>
					</div>
					<div class="builder-content col-lg-6 offset-lg-1">
						<?php echo wp_kses_post( get_sub_field( 'text' ) ); ?>
					</div>
				</div>
			</div>
		</section>

	<?php elseif ( 'gallery' === get_row_layout() ) : ?>
		<section class="builder-row builder-gallery<?php echo $white; ?>">
			<div class="container">
				<?php if ( get_sub_field( 'label' ) ) : ?>
					<span class="builder-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_sub_field( 'label' ) ); ?></span>
				<?php endif; ?>
				<?php if ( get_sub_field( 'title' ) ) : ?>
					<h2 class="display-4 mb-lg-3 mb-2"><?php echo creators_heading( get_sub_field( 'title' ) ); ?></h2>
				<?php endif; ?>
				<div class="row g-2">
					<?php $show_caption = get_sub_field( 'show_caption' ); ?>
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
						<figure class="<?php echo 1 === get_row_index() ? 'col-lg-8' : 'col-lg-4 col-sm-6'; ?> mb-0">
							<?php echo wp_get_attachment_image( get_sub_field( 'image' ), 'large', false, [ 'class' => get_row_index() <= 2 ? 'builder-gallery-image builder-gallery-image--large rounded-4' : 'builder-gallery-image rounded-4' ] ); ?>
							<?php if ( $show_caption && ( get_sub_field( 'caption' ) ?: wp_get_attachment_caption( get_sub_field( 'image' ) ) ) ) : ?>
								<figcaption class="builder-caption small opacity-50 mt-1"><?php echo esc_html( get_sub_field( 'caption' ) ?: wp_get_attachment_caption( get_sub_field( 'image' ) ) ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endwhile; ?>
				</div>
			</div>
		</section>

	<?php elseif ( 'quote' === get_row_layout() ) : ?>
		<section class="builder-row builder-quote<?php echo $white; ?>">
			<div class="container">
				<div class="row g-2">
					<div class="col-lg-8">
						<figure class="builder-quote-card d-flex flex-column justify-content-center h-100 bg-secondary text-white rounded-4 p-lg-5 p-3 mb-0">
							<?php get_template_part( 'template-parts/components/component', 'stars', [ 'class' => 'd-block mb-2' ] ); ?>
							<blockquote class="builder-quote-text fw-bold mb-3">&ldquo;<?php echo esc_html( get_sub_field( 'quote' ) ); ?>&rdquo;</blockquote>
							<figcaption class="builder-quote-author small opacity-75"><strong><?php echo esc_html( get_sub_field( 'name' ) ); ?></strong> <?php echo esc_html( get_sub_field( 'meta' ) ? '· ' . get_sub_field( 'meta' ) : '' ); ?></figcaption>
						</figure>
					</div>
					<div class="col-lg-4">
						<?php get_template_part( 'template-parts/components/component', 'cta-card' ); ?>
					</div>
				</div>
			</div>
		</section>

	<?php elseif ( 'content' === get_row_layout() ) : ?>
		<section class="builder-row builder-article<?php echo $white; ?>">
			<div class="container">
				<div class="row">
					<div class="builder-content <?php echo 'wide' === get_sub_field( 'width' ) ? 'col-lg-10' : 'col-lg-7'; ?> mx-auto">
						<?php echo wp_kses_post( get_sub_field( 'text' ) ); ?>
						<?php spurt_add_btns( get_sub_field( 'buttons' ), 'mt-3' ); ?>
					</div>
				</div>
			</div>
		</section>

	<?php elseif ( 'highlights' === get_row_layout() ) : ?>
		<section class="builder-row builder-highlights<?php echo $white; ?>">
			<div class="container">
				<div class="row">
					<div class="col-lg-10 mx-auto">
						<div class="bg-secondary text-white rounded-5 p-lg-4 p-3">
							<div class="row align-items-center gy-3 gx-lg-4">
								<div class="col-lg-5">
									<h2 class="display-5 mb-0"><?php echo creators_heading( get_sub_field( 'title' ) ); ?></h2>
								</div>
								<?php if ( have_rows( 'items' ) ) : ?>
									<div class="col-lg-7">
										<ul class="row g-1 reset-list mb-0">
											<?php while ( have_rows( 'items' ) ) : the_row(); ?>
												<li class="col-sm-6">
													<span class="builder-highlights-item small fw-medium d-flex align-items-center gap-1 h-100 rounded-3 p-2">
														<span class="builder-highlights-check d-flex justify-content-center align-items-center flex-shrink-0 bg-primary rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-check"></i></span>
														<?php echo esc_html( get_sub_field( 'text' ) ); ?>
													</span>
												</li>
											<?php endwhile; ?>
										</ul>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

	<?php elseif ( 'toc' === get_row_layout() ) : ?>
		<section class="builder-row builder-toc<?php echo $white; ?>">
			<div class="container">
				<div class="row">
					<nav class="col-lg-7 mx-auto" aria-label="<?php esc_attr_e( 'Inhoudsopgave', 'creators' ); ?>">
						<div class="builder-toc-card bg-white rounded-4 p-lg-3 p-2">
							<strong class="builder-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_sub_field( 'title' ) ?: __( 'In dit artikel', 'creators' ) ); ?></strong>
							<ol class="builder-toc-list small js-toc reset-list mb-0"></ol>
						</div>
					</nav>
				</div>
			</div>
		</section>

	<?php elseif ( 'image' === get_row_layout() ) : ?>
		<section class="builder-row builder-image<?php echo $white; ?>">
			<div class="container">
				<div class="row">
					<figure class="<?php echo 'wide' === get_sub_field( 'width' ) ? 'col-12' : 'col-lg-9'; ?> mx-auto mb-0">
						<?php echo wp_get_attachment_image( get_sub_field( 'image' ), 'full', false, [ 'class' => 'builder-image-image rounded-4' ] ); ?>
						<?php if ( get_sub_field( 'show_caption' ) && ( get_sub_field( 'caption' ) ?: wp_get_attachment_caption( get_sub_field( 'image' ) ) ) ) : ?>
							<figcaption class="builder-caption small opacity-50 mt-1"><?php echo esc_html( get_sub_field( 'caption' ) ?: wp_get_attachment_caption( get_sub_field( 'image' ) ) ); ?></figcaption>
						<?php endif; ?>
					</figure>
				</div>
			</div>
		</section>

	<?php elseif ( 'faq' === get_row_layout() ) : ?>
		<section class="builder-row builder-faq<?php echo $white; ?>">
			<div class="container">
				<div class="row">
					<div class="col-lg-7 mx-auto">
						<h2 class="display-4 mb-2"><?php echo creators_heading( get_sub_field( 'title' ) ); ?></h2>
						<?php get_template_part( 'template-parts/components/component', 'faq-list', [ 'field' => 'questions' ] ); ?>
					</div>
				</div>
			</div>
		</section>

	<?php endif;
endwhile;
