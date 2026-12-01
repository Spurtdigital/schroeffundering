<?php
/**
 * Artikelkaart (in de loop): beeld, categorie, leestijd en titel. De hele kaart is de link.
 * Gebruik: get_template_part( 'template-parts/blocks/block', 'article' );
 */
$categories = array_filter( get_the_category(), fn( $category ) => $category->term_id !== (int) get_option( 'default_category' ) );
?>
<a class="block-article d-flex flex-column h-100 bg-white rounded-4 p-1 text-reset text-decoration-none" href="<?php the_permalink(); ?>">
	<div class="block-article-media overflow-hidden rounded-3">
		<?php the_post_thumbnail( 'large', [ 'class' => 'block-article-image w-100 h-100 object-fit-cover' ] ); ?>
	</div>
	<div class="p-1 pb-2">
		<div class="d-flex flex-wrap align-items-center gap-1 my-1">
			<?php if ( $categories ) : ?>
				<span class="block-article-badge xs fw-semibold bg-body rounded-pill"><?php echo esc_html( reset( $categories )->name ); ?></span>
			<?php endif; ?>
			<span class="xs opacity-50"><?php echo esc_html( sprintf( _n( '%d minuut lezen', '%d minuten lezen', creators_reading_time(), 'creators' ), creators_reading_time() ) ); ?></span>
		</div>
		<h3 class="block-article-title display-6 mb-0"><?php the_title(); ?></h3>
	</div>
</a>
