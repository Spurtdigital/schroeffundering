<?php
$footer  = get_field( 'footer', 'option' ) ?: [];
$company  = get_field( 'algemeen_bedrijfsnaam', 'option' ) ?: get_bloginfo( 'name' );
$street   = get_field( 'algemeen_straatnaam', 'option' );
$postcode = get_field( 'algemeen_postcode', 'option' );
$city     = get_field( 'algemeen_plaats', 'option' );
$phone    = get_field( 'algemeen_telefoonnummer', 'option' );
$email    = get_field( 'algemeen_mailadres', 'option' );
?>
<footer class="footer pb-lg-3 pb-2">
	<div class="container">
		<div class="footer-card bg-secondary text-white rounded-4">
			<?php if ( ! empty( $footer['title'] ) || ! empty( $footer['buttons'] ) ) : ?>
				<div class="footer-cta border-bottom border-white border-opacity-10 d-lg-flex justify-content-between align-items-end gap-4 px-lg-6 px-3 py-lg-8 py-5">
					<?php if ( ! empty( $footer['title'] ) || ! empty( $footer['highlight'] ) ) : ?>
						<h2 class="footer-title display-1 mb-lg-0 mb-4">
							<?php echo esc_html( $footer['title'] ?? '' ); ?>
							<?php if ( ! empty( $footer['highlight'] ) ) : ?>
								<span class="text-primary"><?php echo esc_html( $footer['highlight'] ); ?></span>
							<?php endif; ?>
						</h2>
					<?php endif; ?>
					<?php spurt_add_btns( $footer['buttons'] ?? [], 'footer-buttons flex-shrink-0' ); ?>
				</div>
			<?php endif; ?>

			<div class="footer-main px-lg-6 px-3 py-lg-5 py-4">
				<div class="row gy-4">
					<div class="footer-column footer-contact col-lg col-md-4 col-12">
						<strong class="small fw-semibold d-block mb-2"><?php echo esc_html( $company ); ?></strong>
						<?php if ( $street || $postcode || $city ) : ?>
							<address class="footer-address small opacity-75 mb-2">
								<?php if ( $street ) : ?>
									<?php echo esc_html( $street ); ?><br>
								<?php endif; ?>
								<?php echo esc_html( trim( $postcode . ' ' . $city ) ); ?>
							</address>
						<?php endif; ?>
						<?php if ( $phone || $email ) : ?>
							<ul class="footer-menu small reset-list mb-3">
								<?php if ( $phone ) : ?>
									<li><a href="<?php echo esc_url( creators_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
								<?php endif; ?>
								<?php if ( $email ) : ?>
									<li><a href="mailto:<?php echo esc_attr( creators_email() ); ?>"><?php echo esc_html( creators_email() ); ?></a></li>
								<?php endif; ?>
							</ul>
						<?php endif; ?>
						<?php do_action( 'spurt_social' ); ?>
					</div>

					<?php foreach ( array_keys( creators_footer_menus() ) as $location ) : ?>
						<?php if ( has_nav_menu( $location ) ) : ?>
							<nav class="footer-column col-lg col-md-4 col-sm-6 col-12" aria-label="<?php echo esc_attr( wp_get_nav_menu_name( $location ) ); ?>">
								<button class="footer-toggle js-footer-toggle small fw-semibold d-flex justify-content-between align-items-center w-100 mb-sm-2" type="button" aria-expanded="false">
									<?php echo esc_html( wp_get_nav_menu_name( $location ) ); ?>
									<span class="footer-toggle__icon position-relative flex-shrink-0 d-sm-none" aria-hidden="true"></span>
								</button>
								<div class="footer-collapse js-footer-collapse">
									<?php creators_footer_menu( $location ); ?>
								</div>
							</nav>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 px-lg-6 px-3 pb-lg-4 pb-3">
				<a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $company ); ?> - home">
					<img src="<?php echo esc_url( CREATORS_THEME_URI . '/assets/images/schroeffunderingholland-logo.svg' ); ?>" alt="<?php echo esc_attr( $company ); ?>" width="179" height="41" loading="lazy">
				</a>
				<div class="footer-copyright small opacity-75 d-flex flex-wrap align-items-center">
					<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) . ' ' . $company ); ?></span>
					<?php creators_privacymenu(); ?>
				</div>
			</div>
		</div>
	</div>
</footer>
