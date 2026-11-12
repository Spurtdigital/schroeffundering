<?php
/**
 * Paginering met vorige/volgende-pijlen. Behoudt filters in de URL (bijv. ?toepassing=).
 * Gebruik: get_template_part( 'template-parts/components/component', 'pagination', [ 'total' => $query->max_num_pages ] );
 */
$links = paginate_links( [
	'total'     => $args['total'] ?? 1,
	'current'   => max( 1, get_query_var( 'paged' ) ),
	'type'      => 'array',
	'prev_text' => '<i class="fa-sharp fa-solid fa-arrow-left"></i><span class="visually-hidden">' . esc_html__( 'Vorige', 'creators' ) . '</span>',
	'next_text' => '<i class="fa-sharp fa-solid fa-arrow-right"></i><span class="visually-hidden">' . esc_html__( 'Volgende', 'creators' ) . '</span>',
] );

if ( ! $links ) {
	return;
}
?>
<nav class="pagination-nav mt-lg-4 mt-3" aria-label="<?php esc_attr_e( 'Paginering', 'creators' ); ?>">
	<ul class="reset-list d-flex flex-wrap justify-content-center gap-1 mb-0">
		<?php foreach ( $links as $link ) : ?>
			<li><?php echo wp_kses_post( $link ); ?></li>
		<?php endforeach; ?>
	</ul>
</nav>
