<?php
/**
 * Lijst met andere toepassingen (de huidige niet), bedoeld als zijkolom van de FAQ.
 * Gebruik: get_template_part( 'template-parts/components/component', 'faq', [ 'aside' => 'other-applications' ] );
 */
$applications = new WP_Query( [ 'post_type' => 'application', 'posts_per_page' => 6, 'post__not_in' => [ get_the_ID() ], 'orderby' => 'menu_order title', 'order' => 'ASC', 'no_found_rows' => true ] );

if ( ! $applications->have_posts() ) {
	return;
}
?>
<span class="small fw-semibold d-block text-primary mb-1"><?php esc_html_e( 'Andere toepassingen', 'creators' ); ?></span>
<h2 class="display-4 mb-lg-3 mb-2"><?php esc_html_e( 'Ook bouwen op', 'creators' ); ?></h2>
<ul class="other-applications reset-list d-flex flex-column gap-1">
	<?php while ( $applications->have_posts() ) : $applications->the_post(); ?>
		<li>
			<a class="other-applications-link d-flex align-items-center gap-2 bg-white rounded-4 text-decoration-none" href="<?php the_permalink(); ?>">
				<span class="other-applications-media flex-shrink-0 overflow-hidden rounded-3"><?php the_post_thumbnail( 'thumbnail', [ 'class' => 'w-100 h-100 object-fit-cover', 'alt' => '' ] ); ?></span>
				<strong class="small fw-semibold flex-grow-1"><?php the_title(); ?></strong>
				<i class="other-applications-arrow fa-sharp fa-solid fa-arrow-right small text-primary" aria-hidden="true"></i>
			</a>
		</li>
	<?php endwhile; wp_reset_postdata(); ?>
</ul>
