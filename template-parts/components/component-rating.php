<?php
/**
 * Reviewscore: sterren + "9.2 / 10 uit 18+ reviews" (Thema opties → Reviews).
 * Gebruik: get_template_part( 'template-parts/components/component', 'rating' );
 */
if ( ! get_field( 'reviews_score', 'option' ) ) {
	return;
}
?>
<div class="rating d-flex flex-wrap align-items-center gap-1">
	<span class="rating-stars" aria-hidden="true">
		<?php for ( $i = 0; $i < 5; $i++ ) : ?><i class="fa-sharp fa-solid fa-star"></i><?php endfor; ?>
	</span>
	<span><strong><?php echo esc_html( get_field( 'reviews_score', 'option' ) ); ?></strong> / 10 <?php echo esc_html( sprintf( __( 'uit %s reviews', 'creators' ), get_field( 'reviews_count', 'option' ) ) ); ?></span>
</div>
