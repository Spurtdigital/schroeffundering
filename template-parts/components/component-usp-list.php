<?php
/**
 * Korte USP's met vinkje (Thema opties → USP's → Korte USP's).
 * Gebruik: get_template_part( 'template-parts/components/component', 'usp-list' );
 * Op een witte kaart (groen vinkje): [ 'class' => 'usp-list--success gap-2' ]
 */
if ( ! have_rows( 'usps_list', 'option' ) ) {
	return;
}
?>
<ul class="usp-list <?php echo esc_attr( $args['class'] ?? 'gap-1' ); ?> reset-list small d-flex flex-column">
	<?php while ( have_rows( 'usps_list', 'option' ) ) : the_row(); ?>
		<li class="d-flex align-items-center gap-1">
			<span class="usp-list-check d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-check"></i></span>
			<?php echo esc_html( get_sub_field( 'text' ) ); ?>
		</li>
	<?php endwhile; ?>
</ul>
