<?php
/**
 * Algemene helpers.
 */

/**
 * Eerste gepubliceerde pagina met een bepaalde template, bijv. het projectenoverzicht.
 */
function creators_page_by_template( $template ) {
	$pages = get_pages( [ 'meta_key' => '_wp_page_template', 'meta_value' => $template, 'number' => 1 ] );

	return $pages ? $pages[0]->ID : 0;
}

/**
 * Kop met markdown-accent (**tekst**): alleen strong, em en br blijven over. Leeg blijft leeg.
 */
function creators_heading( $text ) {
	return $text ? wp_kses( creators_markdown( $text ), [ 'strong' => [], 'em' => [], 'br' => [] ] ) : '';
}

/**
 * Titel met optionele markdown-accent (**tekst**) uit een alternatief titelveld, anders de gewone titel.
 */
function creators_title( $alternative = '' ) {
	return $alternative ? creators_heading( $alternative ) : esc_html( get_the_title() );
}

/**
 * Klantenservice: term-ids van hoofd- tot huidig (diepste) onderwerp van een artikel.
 */
function creators_customer_service_trail( $post_id = 0 ) {
	$terms = get_the_terms( $post_id ?: get_the_ID(), 'categorie' );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return [];
	}

	// Diepste onderwerp = het onderwerp met de meeste voorouders
	usort( $terms, fn( $a, $b ) => count( get_ancestors( $b->term_id, 'categorie' ) ) <=> count( get_ancestors( $a->term_id, 'categorie' ) ) );

	return array_merge( array_reverse( get_ancestors( $terms[0]->term_id, 'categorie' ) ), [ $terms[0]->term_id ] );
}

/**
 * Leestijd in minuten (200 woorden per minuut) van de inhoud en de tekstvelden uit de contentbuilder.
 */
function creators_reading_time( $post_id = 0 ) {
	$post_id = $post_id ?: get_the_ID();
	$text    = get_post_field( 'post_content', $post_id );
	$builder = get_field( 'builder', $post_id ) ?: [];

	array_walk_recursive( $builder, function( $value, $key ) use ( &$text ) {
		if ( in_array( $key, [ 'title', 'text', 'question', 'answer', 'quote' ], true ) && is_string( $value ) ) {
			$text .= ' ' . $value;
		}
	} );

	return max( 1, (int) ceil( count( preg_split( '/\s+/u', wp_strip_all_tags( $text ), -1, PREG_SPLIT_NO_EMPTY ) ) / 200 ) );
}

/**
 * Local-pagina's voor de werkgebied-lijst: de plaatsen onder deze regio (Friesland → Sneek, Leeuwarden),
 * anders de plaatsen in dezelfde regio (Sneek → andere plaatsen in Friesland), anders alle regio's.
 */
function creators_local_area( $post_id = 0 ) {
	$post_id = $post_id ?: get_the_ID();
	$args    = [ 'post_type' => 'local', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ];

	return get_posts( $args + [ 'post_parent' => $post_id ] ) ?: get_posts( $args + [ 'post_parent' => wp_get_post_parent_id( $post_id ) ] );
}
