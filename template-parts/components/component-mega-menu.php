<?php
/**
 * Mega menu onder een hoofdmenu-item (Thema opties → Hoofdmenu).
 * Wordt via creators_hoofdmenu() (inc/mega-menu.php) geplaatst; $args is één rij uit "main_menu".
 * ≥ xl staat het in de header, < xl schuift het in het panel over het menu: de xl-utilities verzorgen beide weergaves.
 */
$media   = 'mega-menu--media' === ( $args['style'] ?? '' );
$feature = $args['feature'] ?? [];
$tag     = empty( $feature['link']['url'] ) ? 'div' : 'a';
?>
<div class="mega-menu <?php echo esc_attr( $args['style'] ?? 'mega-menu--links' ); ?>">
	<div class="mega-menu-inner rounded-4 overflow-hidden">
		<div class="mega-menu-head d-xl-none">
			<button class="mega-menu-back js-mega-menu-back d-flex align-items-center gap-1 small fw-semibold py-1" type="button">
				<i class="fa-sharp fa-solid fa-arrow-left"></i>
				<?php esc_html_e( 'Terug', 'creators' ); ?>
			</button>
			<div class="mega-menu-bar d-flex justify-content-between align-items-center gap-2 border-bottom py-2 mb-2">
				<span class="mega-menu-heading display-6 text-secondary"><?php echo esc_html( $args['title'] ?? '' ); ?></span>
			</div>
		</div>

		<div class="mega-menu-body d-xl-flex gap-xl-4 pb-3 p-xl-3">
			<div class="mega-menu-columns d-flex flex-column flex-xl-row flex-grow-1 gap-2 gap-xl-4">
				<?php foreach ( $args['columns'] ?? [] as $column ) : ?>
					<div class="mega-menu-column">
						<?php if ( $column['title'] ) : ?>
							<span class="mega-menu-title small fw-semibold d-block text-primary text-uppercase mb-1 mb-xl-2"><?php echo esc_html( $column['title'] ); ?></span>
						<?php endif; ?>

						<ul class="mega-menu-list d-flex flex-column gap-xl-2 reset-list">
							<?php foreach ( $column['items'] ?? [] as $item ) : if ( empty( $item['link']['url'] ) ) continue; ?>
								<li>
									<a class="mega-menu-link d-flex align-items-center gap-2" href="<?php echo esc_url( $item['link']['url'] ); ?>" target="<?php echo esc_attr( $item['link']['target'] ?: '_self' ); ?>">
										<?php if ( $media ) : ?>
											<span class="mega-menu-image d-none d-xl-block flex-shrink-0 rounded-2 overflow-hidden">
												<?php echo wp_get_attachment_image( $item['image'], 'thumbnail', false, [ 'class' => 'w-100 h-100 object-fit-cover', 'alt' => '' ] ); ?>
											</span>
										<?php endif; ?>
										<span class="mega-menu-content">
											<span class="mega-menu-name small fw-normal fw-xl-semibold d-block"><?php echo esc_html( $item['link']['title'] ); ?></span>
											<?php if ( $media && $item['text'] ) : ?>
												<span class="mega-menu-text small d-none d-xl-block"><?php echo esc_html( $item['text'] ); ?></span>
											<?php endif; ?>
										</span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( ! empty( $feature['image'] ) ) : ?>
				<<?php echo $tag; ?> class="mega-menu-feature position-relative d-none d-xl-flex flex-column justify-content-end flex-shrink-0 text-white rounded-4 overflow-hidden p-2"<?php if ( 'a' === $tag ) : ?> href="<?php echo esc_url( $feature['link']['url'] ); ?>" target="<?php echo esc_attr( $feature['link']['target'] ?: '_self' ); ?>"<?php endif; ?>>
					<?php echo wp_get_attachment_image( $feature['image'], 'large', false, [ 'class' => 'mega-menu-feature-image position-absolute w-100 h-100 object-fit-cover', 'alt' => '' ] ); ?>
					<span class="mega-menu-feature-content position-relative d-flex justify-content-between align-items-end gap-2">
						<span class="mega-menu-feature-text">
							<?php if ( $feature['label'] ) : ?>
								<span class="mega-menu-feature-label small d-block"><?php echo esc_html( $feature['label'] ); ?></span>
							<?php endif; ?>
							<?php if ( $feature['title'] ) : ?>
								<span class="mega-menu-feature-title display-6 d-block"><?php echo esc_html( $feature['title'] ); ?></span>
							<?php endif; ?>
						</span>
						<?php if ( 'a' === $tag ) : ?>
							<span class="mega-menu-feature-arrow d-flex justify-content-center align-items-center flex-shrink-0 bg-white text-primary rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right"></i></span>
						<?php endif; ?>
					</span>
				</<?php echo $tag; ?>>
			<?php endif; ?>
		</div>

		<?php if ( get_field( 'mega_menu_title', 'option' ) ) : $employee = creators_employee( get_field( 'mega_menu_employee', 'option' ) ); ?>
			<div class="mega-menu-footer d-none d-xl-flex justify-content-between align-items-center gap-2 px-3 py-1">
				<span class="mega-menu-help d-flex align-items-center gap-1 small">
					<?php echo wp_get_attachment_image( $employee['image'], 'thumbnail', false, [ 'class' => 'mega-menu-avatar rounded-circle object-fit-cover', 'alt' => $employee['name'] ] ); ?>
					<strong class="fw-semibold"><?php echo esc_html( get_field( 'mega_menu_title', 'option' ) ); ?></strong>
					<?php echo esc_html( get_field( 'mega_menu_text', 'option' ) ); ?>
				</span>
				<?php spurt_add_btns( get_field( 'mega_menu', 'option' )['buttons'] ?? [], 'mega-menu-buttons' ); ?>
			</div>
		<?php endif; ?>
	</div>
</div>
