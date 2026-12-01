<?php
$header  = get_field( 'header', 'option' ) ?: [];
$company = get_field( 'algemeen_bedrijfsnaam', 'option' ) ?: get_bloginfo( 'name' );
?>
<header class="header py-lg-4 py-1">
	<div class="container">
		<div class="header-bar position-relative d-flex justify-content-between align-items-center gap-3 bg-white rounded-4 p-1">
			<a class="header-logo flex-shrink-0" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $company ); ?> - home">
				<img src="<?php echo esc_url( CREATORS_THEME_URI . '/assets/images/schroeffunderingholland-logo.svg' ); ?>" alt="<?php echo esc_attr( $company ); ?>" width="179" height="41">
			</a>
			<nav class="header-nav js-main-nav d-none d-xl-block" aria-label="Hoofdmenu">
				<?php creators_hoofdmenu(); ?>
			</nav>
			<div class="header-actions d-flex align-items-center gap-1">
				<?php spurt_add_btns( array_map( fn( $button ) => $button + [ 'arrow' => true ], $header['buttons'] ?? [] ?: [] ), 'header-buttons d-none d-md-flex' ); ?>
				<?php if ( creators_quote_url() ) : ?>
					<a class="header-offer btn btn-secondary btn-sm d-md-none" href="<?php echo esc_url( creators_quote_url() ); ?>">
						<?php esc_html_e( 'Offerte', 'creators' ); ?><span class="header-offer__more"> <?php esc_html_e( 'aanvragen', 'creators' ); ?></span>
					</a>
				<?php endif; ?>
				<button class="header-toggle js-toggle-panel d-xl-none" type="button" aria-label="Menu openen" aria-expanded="false">
					<span></span>
				</button>
			</div>
		</div>
	</div>
</header>
