<?php
/**
 * Toepassingkaart (in de loop): uitgelichte afbeelding, doelgroep (bij hover), titel en ondertitel.
 * Linkt naar de toepassing zelf (single-application.php). Alle kaarten zijn even hoog.
 * Gebruik: get_template_part( 'template-parts/blocks/block', 'application' );
 */
?>
<a class="block-application position-relative d-block overflow-hidden rounded-4 text-decoration-none" href="<?php the_permalink(); ?>">
	<?php the_post_thumbnail( 'large', [ 'class' => 'block-application-image position-absolute' ] ); ?>

	<?php if ( get_field( 'segment' ) ) : ?>
		<span class="block-application-badge small fw-semibold position-absolute bg-white rounded-pill"><?php echo esc_html( get_field( 'segment' )['label'] ); ?></span>
	<?php endif; ?>

	<div class="block-application-content position-absolute d-flex justify-content-between align-items-end gap-2">
		<div class="block-application-body">
			<h2 class="block-application-title display-5 text-white mb-0"><?php the_title(); ?></h2>
			<?php if ( get_field( 'subtitle' ) ) : ?>
				<p class="block-application-subtitle small opacity-75 text-white mb-0"><?php echo esc_html( get_field( 'subtitle' ) ); ?></p>
			<?php endif; ?>
		</div>
		<span class="block-application-arrow d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-sharp fa-solid fa-arrow-right"></i></span>
	</div>
</a>
