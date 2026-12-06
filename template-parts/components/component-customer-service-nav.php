<?php
/**
 * Boomnavigatie klantenservice (recursief): onderwerpen per niveau. Onderwerpen buiten het huidige pad tonen
 * alleen hun naam (link naar hun eerste artikel); binnen het pad volgen de subonderwerpen en de artikelen.
 * Gebruik: get_template_part( 'template-parts/components/component', 'customer-service-nav', [ 'trail' => $term_ids ] );
 * 'parent' => term-id van het niveau (standaard 0 = hoofdonderwerpen), 'trail' => ids van hoofd- tot huidig onderwerp.
 */
$parent = $args['parent'] ?? 0;
$trail  = $args['trail'] ?? [];
$terms  = get_terms( [ 'taxonomy' => 'categorie', 'parent' => $parent ] );

if ( ! $terms || is_wp_error( $terms ) ) {
	return;
}
?>
<ul class="<?php echo $parent ? 'customer-service-nav-children reset-list ps-2 ms-1 mb-1' : 'reset-list mb-0'; ?>">
	<?php foreach ( $terms as $term ) : ?>
		<?php
		// Eerste artikel van het onderwerp, inclusief subonderwerpen
		$first = get_posts( [ 'post_type' => 'customerservice', 'posts_per_page' => 1, 'fields' => 'ids', 'orderby' => 'menu_order title', 'order' => 'ASC', 'tax_query' => [ [ 'taxonomy' => 'categorie', 'terms' => $term->term_id ] ] ] );

		if ( ! $first ) {
			continue;
		}

		$open = in_array( $term->term_id, $trail, true );
		?>
		<li class="<?php echo $parent ? '' : 'customer-service-nav-item py-1'; ?>">
			<a class="customer-service-nav-topic<?php echo $parent ? ' small' : ''; ?> fw-medium d-flex justify-content-between align-items-center gap-1 text-decoration-none py-1" href="<?php echo esc_url( get_permalink( $first[0] ) ); ?>">
				<?php echo esc_html( $term->name ); ?>
				<i class="fa-sharp fa-solid <?php echo $open ? 'fa-chevron-down text-primary' : 'fa-chevron-right'; ?> small" aria-hidden="true"></i>
			</a>

			<?php if ( $open ) : ?>
				<?php get_template_part( 'template-parts/components/component', 'customer-service-nav', [ 'parent' => $term->term_id, 'trail' => $trail ] ); ?>

				<?php $articles = get_posts( [ 'post_type' => 'customerservice', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'tax_query' => [ [ 'taxonomy' => 'categorie', 'terms' => $term->term_id, 'include_children' => false ] ] ] ); ?>
				<?php if ( $articles ) : ?>
					<ul class="customer-service-nav-children reset-list ps-2 ms-1 mb-1">
						<?php foreach ( $articles as $article ) : ?>
							<li>
								<a class="customer-service-nav-link<?php echo get_the_ID() === $article->ID ? ' fw-medium' : ''; ?> small d-block text-decoration-none py-1" href="<?php echo esc_url( get_permalink( $article ) ); ?>"<?php echo get_the_ID() === $article->ID ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $article ) ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
