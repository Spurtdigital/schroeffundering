<?php
/**
 * Dagplanning met beeld + de zes stappen (wit vlak). Planning: Thema opties → Toepassingen; stappen: homepage.
 * Gebruik: get_template_part( 'template-parts/components/component', 'timeline' );
 */
if ( ! have_rows( 'applications_timeline', 'option' ) ) {
	return;
}
?>
<section class="timeline pb-lg-7 pb-6">
	<div class="bg-white rounded-5 py-lg-7 py-5">
		<div class="container">
			<div class="d-lg-flex justify-content-between align-items-end gap-4 mb-lg-3 mb-2">
				<div>
					<span class="small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'applications_timeline_label', 'option' ) ); ?></span>
					<h2 class="display-3 mb-lg-0 mb-1"><?php echo creators_title( get_field( 'applications_timeline_title', 'option' ) ); ?></h2>
				</div>
				<p class="timeline-intro small opacity-75 mb-0"><?php echo esc_html( get_field( 'applications_timeline_text', 'option' ) ); ?></p>
			</div>

			<div class="js-steps row g-2">
				<div class="col-lg-5">
					<div class="timeline-media position-relative h-100 overflow-hidden rounded-4">
						<?php while ( have_rows( 'applications_timeline', 'option' ) ) : the_row(); ?>
							<div class="step-panel js-step-panel<?php echo 1 === get_row_index() ? ' is-active' : ''; ?> position-absolute top-0 start-0 w-100 h-100">
								<?php echo wp_get_attachment_image( get_sub_field( 'image' ), 'large', false, [ 'class' => 'w-100 h-100 object-fit-cover' ] ); ?>
								<span class="timeline-badge position-absolute bg-white rounded-3">
									<strong class="display-5 fs-4 d-block"><?php echo esc_html( get_sub_field( 'time' ) ); ?></strong>
									<span class="xs opacity-75 d-block"><?php echo esc_html( sprintf( __( 'Stap %1$d van %2$d', 'creators' ), get_row_index(), count( get_field( 'applications_timeline', 'option' ) ) ) ); ?></span>
								</span>
							</div>
						<?php endwhile; ?>
					</div>
				</div>

				<div class="col-lg-7">
					<div class="d-flex flex-column gap-1 h-100">
						<?php while ( have_rows( 'applications_timeline', 'option' ) ) : the_row(); $active = 1 === get_row_index(); ?>
							<button class="timeline-item js-step<?php echo $active ? ' is-active' : ''; ?> d-flex align-items-center flex-grow-1 gap-2 w-100 rounded-4 p-2" type="button" aria-pressed="<?php echo $active ? 'true' : 'false'; ?>">
								<span class="timeline-time fw-semibold flex-shrink-0"><?php echo esc_html( get_sub_field( 'time' ) ); ?></span>
								<span class="flex-grow-1">
									<span class="small fw-semibold d-block"><?php echo esc_html( get_sub_field( 'title' ) ); ?></span>
									<span class="timeline-text xs"><span class="overflow-hidden"><span class="d-block pt-1"><?php echo esc_html( get_sub_field( 'text' ) ); ?></span></span></span>
								</span>
								<span class="timeline-dot flex-shrink-0 rounded-circle" aria-hidden="true"></span>
							</button>
						<?php endwhile; ?>
					</div>
				</div>
			</div>

			<?php if ( have_rows( 'steps_items', get_option( 'page_on_front' ) ) ) : ?>
				<div class="d-lg-flex justify-content-between align-items-end gap-4 mt-lg-5 mt-4 mb-2">
					<h3 class="display-5 fs-4 mb-0"><?php echo creators_title( get_field( 'applications_process_title', 'option' ) ?: get_field( 'steps_title', get_option( 'page_on_front' ) ) ); ?></h3>
					<p class="small opacity-75 mb-0"><?php echo esc_html( get_field( 'applications_process_text', 'option' ) ); ?></p>
				</div>
				<div class="row g-1">
					<?php while ( have_rows( 'steps_items', get_option( 'page_on_front' ) ) ) : the_row(); ?>
						<div class="col-xl-2 col-md-4 col-sm-6">
							<div class="h-100 bg-body rounded-4 p-2">
								<span class="timeline-number xs fw-semibold d-flex justify-content-center align-items-center bg-primary text-white rounded-circle mb-2"><?php echo esc_html( get_row_index() ); ?></span>
								<h4 class="display-6 mb-1"><?php echo creators_heading( get_sub_field( 'title' ) ); ?></h4>
								<p class="xs opacity-75 mb-0"><?php echo esc_html( get_sub_field( 'text' ) ?: get_sub_field( 'subtitle' ) ); ?></p>
							</div>
						</div>
					<?php endwhile; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
