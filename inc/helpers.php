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
 * Titel met optionele markdown-accent (**tekst**) uit een alternatief titelveld, anders de gewone titel.
 */
function creators_title( $alternative = '' ) {
	return $alternative ? wp_kses( creators_markdown( $alternative ), [ 'strong' => [], 'em' => [], 'br' => [] ] ) : get_the_title();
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
