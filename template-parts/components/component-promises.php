<?php
/**
 * Beloftes met vinkje, bijv. "100% vrijblijvend" (Thema opties → USP's → Beloftes).
 * Gebruik: get_template_part( 'template-parts/components/component', 'promises', [ 'class' => 'contact-form-note xs opacity-50 mt-lg-3 mt-1 mb-0' ] );
 */
if ( ! have_rows( 'usps_promises', 'option' ) ) {
	return;
}
?>
<p class="promises <?php echo esc_attr( $args['class'] ?? '' ); ?> d-flex justify-content-center flex-wrap gap-2">
	<?php while ( have_rows( 'usps_promises', 'option' ) ) : the_row(); ?>
		<span><i class="fa-sharp fa-solid fa-check text-success" aria-hidden="true"></i> <?php echo esc_html( get_sub_field( 'text' ) ); ?></span>
	<?php endwhile; ?>
</p>
