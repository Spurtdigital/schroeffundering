<?php

function creators_nav_menu($location, $class = '', $depth = 1) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu([
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => $class,
			'depth'          => $depth,
		]);
	}
}

function creators_topmenu() {
	creators_nav_menu('topmenu', 'js-header-top-menu d-flex reset-list gap-2', 2);
}

function creators_hoofdmenu() {
	creators_nav_menu('hoofdmenu', 'header-menu js-main-menu reset-list', 2);
}

/**
 * Footer menu locaties (location => label). De menunaam wordt als kolomtitel getoond.
 */
function creators_footer_menus() {
	return [
		'footer_applications' => __( 'Footer: Toepassingen', 'creators' ),
		'footer_services'     => __( 'Footer: All-in service', 'creators' ),
		'footer_products'     => __( 'Footer: Producten', 'creators' ),
		'footer_regions'      => __( 'Footer: Werkgebied', 'creators' ),
		'footer_company'      => __( 'Footer: Bedrijf', 'creators' ),
	];
}

function creators_footer_menu($location) {
	creators_nav_menu($location, 'footer-menu reset-list', 1);
}

function creators_privacymenu() {
	creators_nav_menu('privacymenu', 'footer-legal d-flex flex-wrap reset-list', 1);
}

