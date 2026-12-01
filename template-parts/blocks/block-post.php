<?php
/**
 * Bericht/pagina-kaart (in de loop): uitgelichte afbeelding, titel, samenvatting en pijl. De hele kaart is de link.
 * Gebruik: get_template_part( 'template-parts/blocks/block', 'post' );
 */
?>
<a class="block-post d-flex flex-column h-100 bg-white rounded-4 overflow-hidden text-reset text-decoration-none" href="<?php the_permalink(); ?>">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="block-post-media overflow-hidden">
			<?php the_post_thumbnail( 'large', [ 'class' => 'block-post-image' ] ); ?>
		</div>
	<?php endif; ?>

	<div class="d-flex justify-content-between align-items-end gap-2 flex-grow-1 p-3">
		<div>
			<h2 class="display-6 mb-0"><?php the_title(); ?></h2>
			<?php if ( get_the_excerpt() ) : ?>
				<p class="block-link-text small opacity-75 mt-1 mb-0"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
			<?php endif; ?>
		</div>
		<span class="block-link-icon d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true">
			<i class="fa-sharp fa-solid fa-arrow-right-long small"></i>
		</span>
	</div>
</a>
