<?php get_header(); ?>

<section class="not-found px-lg-3 px-2">
	<div class="not-found-hero bg-secondary text-white rounded-5 overflow-hidden">
		<div class="container">
			<div class="row">
				<div class="col-lg-7 py-lg-7 py-5">
					<div class="d-flex flex-wrap align-items-center gap-1 mb-3">
						<span class="not-found-badge small fw-semibold bg-primary text-white rounded-pill"><?php echo esc_html( get_field( 'not_found_label', 'option' ) ?: __( 'Fout 404', 'creators' ) ); ?></span>
						<span class="small fw-semibold text-primary"><?php echo esc_html( get_field( 'not_found_subtitle', 'option' ) ?: __( 'Pagina niet gevonden', 'creators' ) ); ?></span>
					</div>

					<h1 class="display-1 mb-3">
						<?php echo esc_html( get_field( 'not_found_title', 'option' ) ?: __( 'Deze pagina staat niet op', 'creators' ) ); ?>
						<span class="text-primary d-block"><?php echo esc_html( get_field( 'not_found_highlight', 'option' ) ?: __( 'een stevige fundering', 'creators' ) ); ?></span>
					</h1>

					<p class="lead mb-4"><?php echo esc_html( get_field( 'not_found_text', 'option' ) ?: __( 'De pagina is verplaatst of bestaat niet meer. Zoek wat je nodig hebt of kies hieronder een toepassing.', 'creators' ) ); ?></p>

					<form class="not-found-search d-flex bg-white rounded-3 p-1 mb-3" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="visually-hidden" for="not-found-search"><?php esc_html_e( 'Zoeken', 'creators' ); ?></label>
						<input id="not-found-search" class="not-found-search-input form-control border-0 shadow-none bg-transparent" type="search" name="s" placeholder="<?php esc_attr_e( 'Zoek op toepassing, product of vraag', 'creators' ); ?>">
						<button class="btn btn-primary" type="submit"><?php esc_html_e( 'Zoeken', 'creators' ); ?></button>
					</form>

					<?php spurt_add_btns( get_field( 'not_found_buttons', 'option' ) ?: [], 'not-found-buttons' ); ?>
				</div>

				<div class="not-found-media col-lg-5 position-relative d-none d-lg-flex justify-content-center align-items-end">
					<span class="not-found-number" aria-hidden="true">404</span>
					<?php $employee = creators_employee( get_field( 'not_found_employee', 'option' ) ); ?>
					<?php echo wp_get_attachment_image( $employee['image'], 'full', false, [ 'class' => 'not-found-image position-relative', 'alt' => $employee['name'] ] ); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ( have_rows( 'not_found_links', 'option' ) ) : ?>
	<section class="not-found-links py-lg-9 py-6">
		<div class="container">
			<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-lg-4 mb-3">
				<?php if ( get_field( 'not_found_links_title', 'option' ) ) : ?>
					<h2 class="display-3 mb-0"><?php echo creators_heading( get_field( 'not_found_links_title', 'option' ) ); ?></h2>
				<?php endif; ?>
				<?php if ( get_field( 'not_found_links_link', 'option' ) ) : ?>
					<a class="not-found-more small d-inline-flex align-items-center gap-1 fw-semibold text-secondary text-decoration-none" href="<?php echo esc_url( get_field( 'not_found_links_link', 'option' )['url'] ); ?>" target="<?php echo esc_attr( get_field( 'not_found_links_link', 'option' )['target'] ?: '_self' ); ?>">
						<?php echo esc_html( get_field( 'not_found_links_link', 'option' )['title'] ); ?>
						<i class="fa-sharp fa-solid fa-arrow-right-long" aria-hidden="true"></i>
					</a>
				<?php endif; ?>
			</div>
			<div class="row g-3">
				<?php while ( have_rows( 'not_found_links', 'option' ) ) : the_row(); ?>
					<div class="col-xl-3 col-md-6">
						<?php get_template_part( 'template-parts/blocks/block', 'link', [ 'link' => get_sub_field( 'link' ), 'text' => get_sub_field( 'text' ) ] ); ?>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_footer(); ?>
