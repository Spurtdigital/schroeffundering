<?php
get_header();

$not_found = get_field( 'not_found', 'option' ) ?: [];
$label     = $not_found['label'] ?? '' ?: __( 'Fout 404', 'creators' );
$subtitle  = $not_found['subtitle'] ?? '' ?: __( 'Pagina niet gevonden', 'creators' );
$title     = $not_found['title'] ?? '' ?: __( 'Deze pagina staat niet op', 'creators' );
$highlight = $not_found['highlight'] ?? '' ?: __( 'een stevige fundering', 'creators' );
$text      = $not_found['text'] ?? '' ?: __( 'De pagina is verplaatst of bestaat niet meer. Zoek wat je nodig hebt of kies hieronder een toepassing.', 'creators' );
$links     = $not_found['links'] ?? [];
$more      = $not_found['links_link'] ?? null;
?>

<section class="not-found px-lg-3 px-2">
	<div class="not-found-hero bg-secondary text-white rounded-5 overflow-hidden">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 py-lg-8 py-5">
					<div class="d-flex flex-wrap align-items-center gap-1 mb-3">
						<span class="not-found-badge bg-primary text-white rounded-pill"><?php echo esc_html( $label ); ?></span>
						<span class="not-found-subtitle text-primary"><?php echo esc_html( $subtitle ); ?></span>
					</div>

					<h1 class="not-found-title display-1 fw-bold mb-3">
						<?php echo esc_html( $title ); ?>
						<span class="text-primary"><?php echo esc_html( $highlight ); ?></span>
					</h1>

					<p class="not-found-text mb-4"><?php echo esc_html( $text ); ?></p>

					<form class="not-found-search d-flex bg-white rounded-3 p-1 mb-3" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="visually-hidden" for="not-found-search"><?php esc_html_e( 'Zoeken', 'creators' ); ?></label>
						<input id="not-found-search" class="not-found-search-input form-control border-0 shadow-none bg-transparent" type="search" name="s" placeholder="<?php esc_attr_e( 'Zoek op toepassing, product of vraag', 'creators' ); ?>">
						<button class="btn btn-primary" type="submit"><?php esc_html_e( 'Zoeken', 'creators' ); ?></button>
					</form>

					<?php spurt_add_btns( $not_found['buttons'] ?? [], 'not-found-buttons' ); ?>
				</div>

				<div class="not-found-media col-lg-6 position-relative d-none d-lg-flex justify-content-center align-items-end">
					<span class="not-found-number" aria-hidden="true">404</span>
					<?php if ( ! empty( $not_found['image'] ) ) : ?>
						<?php echo wp_get_attachment_image( $not_found['image'], 'full', false, [ 'class' => 'not-found-image position-relative' ] ); ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ( $links ) : ?>
	<section class="not-found-links py-lg-10 py-6">
		<div class="container">
			<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-lg-4 mb-3">
				<?php if ( ! empty( $not_found['links_title'] ) ) : ?>
					<h2 class="not-found-links-title mb-0"><?php echo esc_html( $not_found['links_title'] ); ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $more['url'] ) ) : ?>
					<a class="not-found-more d-inline-flex align-items-center gap-1 fw-semibold text-secondary text-decoration-none" href="<?php echo esc_url( $more['url'] ); ?>" target="<?php echo esc_attr( $more['target'] ?: '_self' ); ?>">
						<?php echo esc_html( $more['title'] ); ?>
						<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M1 8h13m0 0L9 3m5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</a>
				<?php endif; ?>
			</div>
			<div class="row g-3">
				<?php foreach ( $links as $item ) : ?>
					<div class="col-xl-3 col-md-6">
						<?php get_template_part( 'template-parts/blocks/block', 'link', $item ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_footer(); ?>
