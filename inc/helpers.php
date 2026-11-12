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
