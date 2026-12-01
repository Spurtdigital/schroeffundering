<?php
/**
 * Projectkaart (in de loop): uitgelichte afbeelding, toepassing, locatie en titel. De hele kaart is de link.
 * Gebruik: get_template_part( 'template-parts/blocks/block', 'project', [ 'class' => 'block-project--large' ] );
 */
?>
<a class="block-project <?php echo esc_attr( $args['class'] ?? '' ); ?> position-relative d-block overflow-hidden rounded-4 text-decoration-none" href="<?php the_permalink(); ?>">
	<?php the_post_thumbnail( 'large', [ 'class' => 'block-project-image position-absolute' ] ); ?>

	<?php if ( get_field( 'application' ) ) : ?>
		<span class="block-project-badge small fw-semibold position-absolute bg-white rounded-pill"><?php echo esc_html( get_the_title( get_field( 'application' ) ) ); ?></span>
	<?php endif; ?>

	<div class="block-project-content position-absolute d-flex justify-content-between align-items-end gap-2">
		<div>
			<?php if ( get_field( 'location' ) ) : ?>
				<span class="block-project-location small d-flex align-items-center gap-1"><?php echo esc_html( get_field( 'location' ) ); ?></span>
			<?php endif; ?>
			<h3 class="block-project-title text-white mb-0"><?php the_title(); ?></h3>
		</div>
		<span class="block-project-arrow d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right"></i></span>
	</div>
</a>
