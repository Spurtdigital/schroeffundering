<?php
/**
 * Openingstijden uit de opties, vandaag uitgelicht.
 * Gebruik: get_template_part( 'template-parts/components/component', 'opening-hours' );
 */
if ( ! have_rows( 'contact_hours', 'option' ) ) {
	return;
}
?>
<div class="opening-hours small">
	<strong class="opening-hours-title small d-block mb-1"><?php esc_html_e( 'Openingstijden klantenservice', 'creators' ); ?></strong>
	<ul class="reset-list mb-0">
		<?php while ( have_rows( 'contact_hours', 'option' ) ) : the_row(); $today = get_row_index() === (int) wp_date( 'N' ); ?>
			<li class="opening-hours-row<?php echo $today ? ' opening-hours-row--today fw-bold' : ''; ?> d-flex justify-content-between rounded-2">
				<span><?php echo esc_html( get_sub_field( 'day' ) ); ?><?php echo $today ? ' ' . esc_html__( '(vandaag)', 'creators' ) : ''; ?></span>
				<span class="opening-hours-time<?php echo preg_match( '/\d/', (string) get_sub_field( 'time' ) ) ? '' : ' opening-hours-time--closed'; ?>"><?php echo esc_html( get_sub_field( 'time' ) ); ?></span>
			</li>
		<?php endwhile; ?>
	</ul>
</div>
