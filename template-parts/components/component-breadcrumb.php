<?php
/**
 * Kruimelpad: Home / (bovenliggende pagina) / huidige pagina.
 * Gebruik: get_template_part( 'template-parts/components/component', 'breadcrumb' );
 * Met tussenstap: get_template_part( 'template-parts/components/component', 'breadcrumb', [ 'parent' => $page_id ] );
 */
?>
<nav class="breadcrumb-nav mb-2" aria-label="<?php esc_attr_e( 'Kruimelpad', 'creators' ); ?>">
	<a class="text-reset text-decoration-none" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'creators' ); ?></a>
	<span class="mx-1" aria-hidden="true">/</span>
	<?php if ( ! empty( $args['parent'] ) ) : ?>
		<a class="text-reset text-decoration-none" href="<?php echo esc_url( get_permalink( $args['parent'] ) ); ?>"><?php echo esc_html( get_the_title( $args['parent'] ) ); ?></a>
		<span class="mx-1" aria-hidden="true">/</span>
	<?php endif; ?>
	<span class="fw-bold" aria-current="page"><?php the_title(); ?></span>
</nav>
