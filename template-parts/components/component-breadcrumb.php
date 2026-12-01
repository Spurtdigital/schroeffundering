<?php
/**
 * Kruimelpad via Yoast SEO (SEO → Instellingen → Breadcrumbs). Rendert niets als Yoast niet actief is.
 * Overzichtspagina's voor projecten/toepassingen worden toegevoegd in inc/breadcrumb.php.
 * Gebruik: get_template_part( 'template-parts/components/component', 'breadcrumb' );
 */
if ( ! function_exists( 'yoast_breadcrumb' ) ) {
	return;
}

yoast_breadcrumb( '<nav class="breadcrumb-nav small fw-semibold mb-2" aria-label="' . esc_attr__( 'Kruimelpad', 'creators' ) . '">', '</nav>' );
