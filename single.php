<?php get_header(); ?>

<section class="page-header pt-lg-4 pt-2 pb-lg-5 pb-4">
	<div class="container">
		<div class="row">
			<div class="col-lg-7 mx-auto">
				<?php get_template_part( 'template-parts/components/component', 'breadcrumb' ); ?>
				<h1 class="display-2 mb-0"><?php echo creators_title( get_field( 'alternative_title' ) ); ?></h1>
			</div>
		</div>
	</div>
</section>

<?php if ( have_rows( 'builder' ) ) : ?>
	<?php get_template_part( 'template-parts/layouts/layout', 'builder' ); ?>
<?php else : ?>
	<section class="builder-row">
		<div class="container">
			<div class="row">
				<div class="builder-content col-lg-7 mx-auto">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php $articles = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => 3, 'post__in' => get_field( 'related' ) ?: [], 'post__not_in' => [ get_the_ID() ], 'orderby' => get_field( 'related' ) ? 'post__in' : 'date', 'no_found_rows' => true, 'ignore_sticky_posts' => true ] ); ?>
<?php if ( $articles->have_posts() ) : ?>
	<section class="read-more pb-lg-9 pb-6">
		<div class="container">
			<?php get_template_part( 'template-parts/components/component', 'section-header', [ 'label' => __( 'Verder lezen', 'creators' ), 'title' => __( 'Meer uit de blog', 'creators' ), 'link' => get_option( 'page_for_posts' ) ? [ 'title' => __( 'Alle artikelen', 'creators' ), 'url' => get_permalink( get_option( 'page_for_posts' ) ) ] : [] ] ); ?>

			<div class="row g-2">
				<?php while ( $articles->have_posts() ) : $articles->the_post(); ?>
					<div class="col-lg-4 col-md-6">
						<?php get_template_part( 'template-parts/blocks/block', 'article' ); ?>
					</div>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_footer(); ?>
