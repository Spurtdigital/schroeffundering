<?php
/**
 * Drie artikelen met sectiekop en link naar het blogoverzicht. Gekozen artikelen (ids), anders de 3 nieuwste.
 * Gebruik: get_template_part( 'template-parts/components/component', 'read-more', [ 'label' => 'Verder lezen', 'title' => 'Meer uit de blog', 'posts' => get_field( 'related' ) ] );
 */
$articles = new WP_Query( [
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'post__in'            => $args['posts'] ?? [] ?: [],
	'post__not_in'        => [ get_the_ID() ],
	'orderby'             => empty( $args['posts'] ) ? 'date' : 'post__in',
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
] );

if ( ! $articles->have_posts() ) {
	return;
}
?>
<section class="read-more pb-lg-9 pb-6">
	<div class="container">
		<?php get_template_part( 'template-parts/components/component', 'section-header', [ 'label' => $args['label'] ?? '', 'title' => $args['title'] ?? '', 'link' => get_option( 'page_for_posts' ) ? [ 'title' => __( 'Alle artikelen', 'creators' ), 'url' => get_permalink( get_option( 'page_for_posts' ) ) ] : [] ] ); ?>

		<div class="row g-2">
			<?php while ( $articles->have_posts() ) : $articles->the_post(); ?>
				<div class="col-lg-4 col-md-6">
					<?php get_template_part( 'template-parts/blocks/block', 'article' ); ?>
				</div>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
