<?php
/* Template Name: Page - Projecten (overzicht) */
get_header();

// Bento-patroon: kolombreedte + kaartformaat per positie (herhaalt elke 7 projecten).
// Na de 4e kaart van elk blok komt de CTA-kaart (col-lg-4). 10 per pagina = het ontwerp.
$pattern = [
	[ 'col-12', 'block-project--large' ],
	[ 'col-lg-7', '' ],
	[ 'col-lg-5', '' ],
	[ 'col-lg-4', 'block-project--small' ],
	[ 'col-lg-4', 'block-project--small' ],
	[ 'col-lg-5', '' ],
	[ 'col-lg-7', '' ],
];

$projects = new WP_Query( [
	'post_type'      => 'project',
	'posts_per_page' => 10,
	'paged'          => max( 1, get_query_var( 'paged' ) ),
	'meta_query'     => isset( $_GET['toepassing'] ) ? [ [ 'key' => 'application', 'value' => absint( $_GET['toepassing'] ) ] ] : [],
] );
?>

<section class="projects pb-lg-10 pb-6">
	<div class="container">
		<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-2">
			<div>
				<h1 class="display-3 mb-1"><?php echo creators_title( get_field( 'alternative_title' ) ); ?></h1>
				<p class="projects-intro mb-0"><?php echo esc_html( get_field( 'intro' ) ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/components/component', 'rating' ); ?>
		</div>

		<nav class="projects-filter d-flex justify-content-between align-items-center gap-1 bg-white rounded-3 p-1 mb-2" aria-label="<?php esc_attr_e( 'Filter op toepassing', 'creators' ); ?>">
			<div class="projects-filter-list d-flex gap-1">
				<a class="projects-filter-link<?php echo isset( $_GET['toepassing'] ) ? '' : ' is-active'; ?> rounded-pill text-decoration-none" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Alle', 'creators' ); ?></a>
				<?php foreach ( get_posts( [ 'post_type' => 'application', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ] ) as $application ) : ?>
					<a class="projects-filter-link<?php echo absint( $_GET['toepassing'] ?? 0 ) === $application->ID ? ' is-active' : ''; ?> rounded-pill text-decoration-none" href="<?php echo esc_url( add_query_arg( 'toepassing', $application->ID, get_permalink() ) ); ?>"><?php echo esc_html( get_the_title( $application ) ); ?></a>
				<?php endforeach; ?>
			</div>
			<span class="projects-count px-1"><?php echo esc_html( $projects->found_posts . ' ' . __( 'projecten', 'creators' ) ); ?></span>
		</nav>

		<div class="row g-2">
			<?php while ( $projects->have_posts() ) : $projects->the_post(); $i = $projects->current_post % count( $pattern ); ?>
				<?php if ( 4 === $i ) : ?>
					<div class="col-lg-4 col-md-6">
						<?php get_template_part( 'template-parts/components/component', 'cta-card' ); ?>
					</div>
				<?php endif; ?>
				<div class="<?php echo esc_attr( $pattern[ $i ][0] ); ?>">
					<?php get_template_part( 'template-parts/blocks/block', 'project', [ 'class' => $pattern[ $i ][1] ] ); ?>
				</div>
			<?php endwhile; wp_reset_postdata(); ?>

			<?php if ( ! $projects->found_posts ) : ?>
				<p class="col-12 mb-0"><?php esc_html_e( 'Er zijn (nog) geen projecten voor deze toepassing.', 'creators' ); ?></p>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/components/component', 'pagination', [ 'total' => $projects->max_num_pages ] ); ?>
	</div>
</section>

<?php get_template_part( 'template-parts/components/component', 'faq', [ 'aside' => 'cta-card' ] ); ?>

<?php get_footer(); ?>
