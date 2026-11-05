<?php
$header = get_field( 'header', 'option' ) ?: [];

// In het panel altijd oranje (primary), ongeacht de kleur in de header
$buttons = array_map( function( $button ) {
	return array_merge( $button, [ 'color' => 'primary' ] );
}, $header['buttons'] ?? [] );
?>
<section class="panel js-panel d-flex flex-column d-xl-none" aria-label="Mobiel menu">
	<nav class="panel-nav js-panel-menu container flex-grow-1 overflow-auto" aria-label="Hoofdmenu"></nav>
	<?php spurt_add_btns( $buttons, 'panel-buttons container py-3' ); ?>
</section>
