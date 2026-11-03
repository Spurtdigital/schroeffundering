<header class="header bg-light py-4">
	<div class="header-main">
		<div class="container-sm d-flex justify-content-between align-items-center">
			<a class="header__logo" href="<?php echo home_url(); ?>"></a>
			<div class="d-flex justify-content-end align-items-center">
				<nav class="js-main-nav me-lg-2">
					<?php creators_hoofdmenu(); ?>
				</nav>
				<?php if ( get_field('header_button_link', 'options') ) : ?>
						<a href="<?php echo get_field( 'header_button_link', 'options' )['url'];?>" class="btn btn-primary me-2 d-flex"><span class="">Gratis&nbsp;</span> bespaaradvies</a>
				<?php endif; ?>
				<div class="nav-bar__toggle js-toggle-panel">
					<span></span>
				</div>
			</div>
		</div>
	</div>
</header>