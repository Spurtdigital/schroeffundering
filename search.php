<?php get_header(); ?>

<section>
	<div class="container">
		<h1 class="display-3 mb-4"><?php echo esc_html( sprintf( __( 'Zoekresultaten voor: %s', 'creators' ), get_search_query() ) ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<div class="row">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/blocks/block' ); ?>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
