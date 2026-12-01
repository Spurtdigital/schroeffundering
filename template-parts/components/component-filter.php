<?php
/**
 * Filterbalk met pillen en een teller rechts (projecten- en toepassingenoverzicht).
 * Gebruik: get_template_part( 'template-parts/components/component', 'filter', [
 *     'label' => 'Filter op toepassing',
 *     'links' => [ [ 'title' => 'Alle', 'url' => '…', 'active' => true ], … ],
 *     'count' => '8 projecten',
 * ] );
 */
?>
<nav class="filter d-flex justify-content-between align-items-center gap-1 bg-white rounded-3 p-1 mb-2" aria-label="<?php echo esc_attr( $args['label'] ?? '' ); ?>">
	<div class="filter-list d-flex gap-1">
		<?php foreach ( $args['links'] ?? [] as $link ) : ?>
			<a class="filter-link<?php echo empty( $link['active'] ) ? '' : ' is-active'; ?> small fw-semibold rounded-pill text-decoration-none" href="<?php echo esc_url( $link['url'] ); ?>"<?php echo empty( $link['active'] ) ? '' : ' aria-current="page"'; ?>><?php echo esc_html( $link['title'] ); ?></a>
		<?php endforeach; ?>
	</div>
	<span class="filter-count small opacity-50 flex-shrink-0 px-1"><?php echo esc_html( $args['count'] ?? '' ); ?></span>
</nav>
