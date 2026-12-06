<?php
/**
 * USP-blok ("Waarom Schroeffundering Holland"), gevuld vanuit de thema-opties.
 * Gebruik: get_template_part( 'template-parts/components/component', 'usps' );
 */
if ( ! have_rows( 'usps_items', 'option' ) ) {
	return;
}
?>
<section class="usps pb-lg-9 pb-6">
	<div class="container">
		<div class="row align-items-end gy-2 mb-lg-3 mb-2">
			<div class="col-lg-6">
				<span class="usps-label small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'usps_label', 'option' ) ); ?></span>
				<h2 class="display-2 mb-0"><?php echo creators_heading( get_field( 'usps_title', 'option' ) ); ?></h2>
			</div>
			<div class="col-lg-6">
				<p class="usps-intro opacity-75 mb-0"><?php echo esc_html( get_field( 'usps_text', 'option' ) ); ?></p>
			</div>
		</div>

		<div class="row g-2">
			<?php while ( have_rows( 'usps_items', 'option' ) ) : the_row(); ?>
				<div class="col-xl-3 col-md-6">
					<div class="usps-item<?php echo get_sub_field( 'featured' ) ? ' usps-item--featured' : ''; ?> h-100 bg-white rounded-4 p-lg-3 p-2">
						<span class="usps-badge small fw-bold d-flex justify-content-center align-items-center rounded-3 mb-2"><?php echo esc_html( get_sub_field( 'badge' ) ); ?></span>
						<h3 class="usps-title display-6 mb-1"><?php echo creators_heading( get_sub_field( 'title' ) ); ?></h3>
						<p class="usps-text small opacity-75 mb-0"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
