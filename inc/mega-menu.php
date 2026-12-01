<?php
/**
 * Hoofdmenu: volledig beheerd in Thema opties → Hoofdmenu (repeater "main_menu").
 * Elke rij is een hoofdmenu-item; met "Mega menu" aan klapt eronder een mega menu uit.
 */

/**
 * Hoofdmenu renderen. Zelfde markup/classes als wp_nav_menu, zodat header, panel en JS ongewijzigd werken.
 */
function creators_hoofdmenu() {
	$items = get_field( 'main_menu', 'option' ) ?: [];

	if ( ! $items ) {
		return;
	}

	$current = untrailingslashit( strtok( home_url( add_query_arg( [] ) ), '?#' ) );
	$home    = untrailingslashit( home_url( '/' ) );
	?>
	<ul class="header-menu js-main-menu reset-list">
		<?php foreach ( $items as $item ) : if ( empty( $item['link']['url'] ) ) continue; ?>
			<?php
			$url     = untrailingslashit( strtok( $item['link']['url'], '?#' ) );
			$mega    = ! empty( $item['mega'] );
			$classes = [ 'menu-item' ];

			if ( $mega ) {
				$classes[] = 'menu-item-mega';
			}

			// Actief: exacte pagina, of een onderliggende pagina (niet voor de homepage)
			if ( $url === $current ) {
				$classes[] = 'current-menu-item';
			} elseif ( $url !== $home && str_starts_with( $current, $url . '/' ) ) {
				$classes[] = 'current-menu-ancestor';
			}
			?>
			<li class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
				<a href="<?php echo esc_url( $item['link']['url'] ); ?>" target="<?php echo esc_attr( $item['link']['target'] ?: '_self' ); ?>"<?php echo $mega ? ' aria-expanded="false"' : ''; ?>><?php echo esc_html( $item['link']['title'] ); ?></a>
				<?php if ( $mega ) : ?>
					<?php get_template_part( 'template-parts/components/component', 'mega-menu', $item + [ 'title' => $item['link']['title'], 'url' => $item['link']['url'] ] ); ?>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}
