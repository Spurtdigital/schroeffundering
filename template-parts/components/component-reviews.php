<?php
/**
 * Reviews-slider (Thema opties → Reviews).
 * Gebruik: get_template_part( 'template-parts/components/component', 'reviews' );
 */
if ( ! have_rows( 'reviews_items', 'option' ) ) {
	return;
}
?>
<section class="reviews py-lg-8 py-6 overflow-hidden">
	<div class="container">
		<div class="d-flex justify-content-between align-items-end gap-2 mb-lg-3 mb-2">
			<div class="d-flex align-items-end gap-2">
				<span class="reviews-score lh-1"><?php echo esc_html( get_field( 'reviews_score', 'option' ) ); ?></span>
				<div>
					<span class="rating-stars d-block" aria-hidden="true"><?php for ( $i = 0; $i < 5; $i++ ) : ?><i class="fa-sharp fa-solid fa-star"></i><?php endfor; ?></span>
					<h2 class="display-5 fw-bold mb-0"><?php echo esc_html( get_field( 'reviews_title', 'option' ) ); ?></h2>
				</div>
			</div>
			<div class="d-flex gap-1 flex-shrink-0">
				<button class="reviews-arrow js-reviews-prev d-flex justify-content-center align-items-center rounded-circle" type="button" aria-label="<?php esc_attr_e( 'Vorige review', 'creators' ); ?>"><i class="fa-sharp fa-solid fa-arrow-left small"></i></button>
				<button class="reviews-arrow reviews-arrow--next js-reviews-next d-flex justify-content-center align-items-center rounded-circle" type="button" aria-label="<?php esc_attr_e( 'Volgende review', 'creators' ); ?>"><i class="fa-sharp fa-solid fa-arrow-right small"></i></button>
			</div>
		</div>

		<div class="reviews-slider js-reviews swiper overflow-visible">
			<div class="swiper-wrapper row gx-2 flex-nowrap">
				<?php while ( have_rows( 'reviews_items', 'option' ) ) : the_row(); ?>
					<div class="swiper-slide col-10 col-md-6 col-xl-3 h-auto">
						<div class="reviews-item d-flex flex-column h-100 bg-white rounded-4 p-lg-4 p-3">
							<div class="d-flex justify-content-between align-items-center mb-2">
								<span class="rating-stars" aria-hidden="true"><?php for ( $i = 0; $i < 5; $i++ ) : ?><i class="fa-sharp fa-solid fa-star"></i><?php endfor; ?></span>
								<span class="reviews-item-score rounded-pill"><?php echo esc_html( get_sub_field( 'score' ) ); ?>/10</span>
							</div>
							<p class="reviews-item-text flex-grow-1 mb-2">&ldquo;<?php echo esc_html( get_sub_field( 'text' ) ); ?>&rdquo;</p>
							<div class="d-flex align-items-center gap-1">
								<span class="reviews-item-avatar d-flex justify-content-center align-items-center flex-shrink-0 rounded-circle" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( get_sub_field( 'name' ), 0, 1 ) ) ); ?></span>
								<div>
									<strong class="reviews-item-name d-block"><?php echo esc_html( get_sub_field( 'name' ) ); ?></strong>
									<span class="reviews-item-date d-block"><?php echo esc_html( get_sub_field( 'date' ) ); ?></span>
								</div>
							</div>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</div>
</section>
