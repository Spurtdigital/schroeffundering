<?php
/**
 * Contact-helpers op basis van de algemene opties (algemeen_*).
 */

/**
 * tel:-link van een telefoonnummer, bijv. "0547-745678" -> "tel:0547745678".
 */
function creators_tel( $number ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $number );
}

/**
 * Link naar het contactformulier op de contactpagina (Thema opties → Contact).
 */
function creators_contact_url() {
	return get_field( 'contact_page', 'option' ) ? get_field( 'contact_page', 'option' ) . '#contactformulier' : '';
}

/**
 * Link naar het offerte-/maatwerkformulier (Thema opties → Contact), met het contactformulier als terugval.
 */
function creators_quote_url() {
	return get_field( 'contact_quote_page', 'option' ) ?: creators_contact_url();
}

/**
 * E-mailadres uit de algemene opties, beschermd tegen spambots.
 */
function creators_email() {
	return antispambot( (string) get_field( 'algemeen_mailadres', 'option' ) );
}

/**
 * WhatsApp-link: het veld algemeen_whatsapp, anders opgebouwd uit het mobiele nummer.
 */
function creators_whatsapp_url() {
	if ( get_field( 'algemeen_whatsapp', 'option' ) ) {
		return get_field( 'algemeen_whatsapp', 'option' );
	}

	$mobile = preg_replace( '/[^0-9]/', '', (string) get_field( 'algemeen_mobielnummer', 'option' ) );

	return $mobile ? 'https://wa.me/31' . ltrim( $mobile, '0' ) : '';
}

/**
 * Google Maps-routelink naar het adres uit de algemene opties.
 */
function creators_route_url() {
	return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( trim( (string) get_field( 'algemeen_straatnaam', 'option' ) ) . ', ' . trim( (string) get_field( 'algemeen_postcode', 'option' ) ) . ' ' . trim( (string) get_field( 'algemeen_plaats', 'option' ) ) );
}
