<?php get_header(); ?>

<?php
/**
 * Zoekresultaten (?s=): elk resultaat met de kaart van zijn eigen type (project, toepassing, anders bericht/pagina).
 */
global $wp_query;
?>

<section class="search pb-lg-9 pb-6">
	<div class="container">
		<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-lg-4 mb-3">
			<div>
				<h1 class="display-3 mb-1">
					<?php esc_html_e( 'Zoekresultaten voor', 'creators' ); ?>
					<span class="text-primary">&lsquo;<?php echo esc_html( get_search_query( false ) ); ?>&rsquo;</span>
				</h1>
				<p class="search-intro small opacity-75 mb-0"><?php echo esc_html( sprintf( _n( '%d resultaat gevonden', '%d resultaten gevonden', $wp_query->found_posts, 'creators' ), $wp_query->found_posts ) ); ?></p>
			</div>

			<form class="search-form d-flex bg-white rounded-3 p-1" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="visually-hidden" for="search-input"><?php esc_html_e( 'Zoeken', 'creators' ); ?></label>
				<input id="search-input" class="search-form-input form-control border-0 shadow-none bg-transparent" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Zoek op toepassing, product of vraag', 'creators' ); ?>">
				<button class="btn btn-primary" type="submit"><?php esc_html_e( 'Zoeken', 'creators' ); ?></button>
			</form>
		</div>

		<?php if ( have_posts() ) : ?>
			<?php
			// Per type een eigen blok met titel erboven; projecten en toepassingen eerst.
			$types = array_unique( array_merge( [ 'project', 'application', 'page', 'post' ], get_post_types( [ 'public' => true, 'exclude_from_search' => false ] ) ) );

			foreach ( array_diff( $types, [ 'attachment' ] ) as $type ) :
				$results = new WP_Query( [ 's' => get_search_query( false ), 'post_type' => $type, 'posts_per_page' => -1 ] );

				if ( ! $results->have_posts() ) {
					continue;
				}
				?>
				<div class="search-group">
					<div class="d-flex justify-content-between align-items-end gap-2 mb-2">
						<h2 class="display-5 mb-0"><?php echo esc_html( get_post_type_object( $type )->labels->name ); ?></h2>
						<span class="search-intro small opacity-75"><?php echo esc_html( sprintf( _n( '%d resultaat', '%d resultaten', $results->found_posts, 'creators' ), $results->found_posts ) ); ?></span>
					</div>
					<div class="row g-2">
						<?php while ( $results->have_posts() ) : $results->the_post(); ?>
							<div class="col-lg-4 col-md-6">
								<?php get_template_part( 'template-parts/blocks/block', in_array( $type, [ 'project', 'application' ], true ) ? $type : 'post', [ 'class' => 'block-project--small' ] ); ?>
							</div>
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
				</div>
			<?php endforeach; ?>
		<?php else : ?>
			<div class="row g-2">
				<div class="col-lg-8">
					<div class="search-empty d-flex flex-column justify-content-center h-100 bg-white rounded-4 p-lg-5 p-3">
						<span class="search-empty-icon d-flex justify-content-center align-items-center rounded-circle mb-3" aria-hidden="true"><i class="fa-sharp fa-solid fa-magnifying-glass"></i></span>
						<h2 class="display-5 mb-1"><?php esc_html_e( 'Geen resultaten gevonden', 'creators' ); ?></h2>
						<p class="mb-0"><?php esc_html_e( 'Probeer een ander zoekwoord, controleer de spelling of neem contact met ons op. We denken graag met je mee.', 'creators' ); ?></p>
					</div>
				</div>
				<div class="col-lg-4">
					<?php get_template_part( 'template-parts/components/component', 'cta-card' ); ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
