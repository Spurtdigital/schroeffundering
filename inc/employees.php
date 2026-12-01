<?php
/**
 * Medewerkers: centraal beheerd in Thema opties → Medewerkers.
 * Velden met de naam "employee" (select) krijgen automatisch de medewerkers als keuzes.
 */

/**
 * Medewerker ophalen: [ 'name', 'role', 'image' ]. Lege keuze = willekeurige medewerker.
 */
function creators_employee( $choice = '' ) {
	$employees = get_field( 'employees', 'option' ) ?: [];

	if ( ! $employees ) {
		return [ 'name' => '', 'role' => '', 'image' => 0 ];
	}

	// get_field() geeft null bij een leeg veld; null als array-key is deprecated
	return $employees[ (string) $choice ] ?? $employees[ array_rand( $employees ) ];
}

/**
 * Keuzelijst vullen met de medewerkers uit de opties.
 */
add_filter( 'acf/load_field/name=employee', function( $field ) {
	$field['choices'] = [ '' => __( 'Willekeurig', 'creators' ) ];

	foreach ( get_field( 'employees', 'option' ) ?: [] as $index => $employee ) {
		$field['choices'][ $index ] = $employee['name'] . ( $employee['role'] ? ' – ' . $employee['role'] : '' );
	}

	return $field;
} );
