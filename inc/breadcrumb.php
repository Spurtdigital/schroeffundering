<?php
/**
 * Yoast-breadcrumb: overzichtspagina als tussenstap en een eigen scheidingsteken.
 */

// Projecten, toepassingen, klantenservice-artikelen en Local hebben geen archief: voeg de overzichtspagina (paginatemplate) toe als tussenstap.
add_filter( 'wpseo_breadcrumb_links', function ( $links ) {
	$templates = [
		'project'         => 'page-project.php',
		'application'     => 'page-toepassingen.php',
		'customerservice' => 'page-klantenservice.php',
		'local'           => 'page-werkgebied.php',
	];

	if ( ! is_singular( array_keys( $templates ) ) ) {
		return $links;
	}

	$extra = [];
	$page  = creators_page_by_template( $templates[ get_post_type() ] );

	if ( $page ) {
		$extra[] = [ 'url' => get_permalink( $page ), 'text' => get_the_title( $page ), 'id' => $page ];
	}

	// Klantenservice: Home / Klantenservice / hoofdonderwerp / subonderwerp / artikel. Het onderwerp linkt naar zijn eerste artikel (zoals in de aside).
	if ( is_singular( 'customerservice' ) ) {
		$links = array_values( array_filter( $links, fn( $link ) => empty( $link['term'] ) && empty( $link['term_id'] ) ) );

		foreach ( creators_customer_service_trail() as $term_id ) {
			$first   = get_posts( [ 'post_type' => 'customerservice', 'posts_per_page' => 1, 'fields' => 'ids', 'orderby' => 'menu_order title', 'order' => 'ASC', 'tax_query' => [ [ 'taxonomy' => 'categorie', 'terms' => $term_id ] ] ] );
			$extra[] = [ 'url' => get_permalink( $first[0] ?? get_the_ID() ), 'text' => get_term( $term_id )->name ];
		}
	}

	array_splice( $links, 1, 0, $extra );

	return $links;
} );

add_filter( 'wpseo_breadcrumb_separator', fn() => '<span class="mx-1" aria-hidden="true">/</span>' );
