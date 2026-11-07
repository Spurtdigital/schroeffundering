<?php
/**
 * Kruimelpad: Home / huidige pagina.
 * Gebruik: get_template_part( 'template-parts/components/component', 'breadcrumb' );
 */
?>
<nav class="breadcrumb-nav mb-2" aria-label="<?php esc_attr_e( 'Kruimelpad', 'creators' ); ?>">
	<a class="text-reset text-decoration-none" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'creators' ); ?></a>
	<span class="mx-1" aria-hidden="true">/</span>
	<span class="fw-bold" aria-current="page"><?php the_title(); ?></span>
</nav>
