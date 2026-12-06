<?php
/**
 * Projectkaart (in de loop): uitgelichte afbeelding, toepassing, locatie en titel. De hele kaart is de link.
 * Gebruik: get_template_part( 'template-parts/blocks/block', 'project', [ 'class' => 'block-project--large' ] );
 * Met pillen boven de titel i.p.v. badge bovenin: [ 'class' => 'block-project--pills', 'pills' => true ]
 */
$pills = ! empty( $args['pills'] );
?>
<a class="block-project <?php echo esc_attr( $args['class'] ?? '' ); ?> position-relative d-block overflow-hidden rounded-4 text-decoration-none" href="<?php the_permalink(); ?>">
	<?php the_post_thumbnail( 'large', [ 'class' => 'block-project-image position-absolute' ] ); ?>

	<?php if ( get_field( 'application' ) && ! $pills ) : ?>
		<span class="block-project-badge small fw-semibold position-absolute bg-white rounded-pill"><?php echo esc_html( get_the_title( get_field( 'application' ) ) ); ?></span>
	<?php endif; ?>

	<div class="block-project-content position-absolute d-flex justify-content-between align-items-end gap-2">
		<div>
			<?php if ( $pills ) : ?>
				<span class="d-flex flex-wrap gap-1 mb-1">
					<?php if ( get_field( 'application' ) ) : ?>
						<span class="block-project-pill xs fw-semibold bg-primary text-white rounded-pill"><?php echo esc_html( get_the_title( get_field( 'application' ) ) ); ?></span>
					<?php endif; ?>
					<?php if ( get_field( 'location' ) ) : ?>
						<span class="block-project-pill block-project-pill--light xs text-white rounded-pill"><?php echo esc_html( get_field( 'location' ) ); ?></span>
					<?php endif; ?>
				</span>
			<?php elseif ( get_field( 'location' ) ) : ?>
				<span class="block-project-location small d-flex align-items-center gap-1"><?php echo esc_html( get_field( 'location' ) ); ?></span>
			<?php endif; ?>
			<h3 class="block-project-title fw-bold text-white mb-0"><?php the_title(); ?></h3>
		</div>
		<span class="block-project-arrow d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right"></i></span>
	</div>
</a>
