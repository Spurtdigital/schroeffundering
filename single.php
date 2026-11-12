<?php get_header(); ?>

<section class="page-header pb-lg-6 pb-4">
	<div class="container">
		<div class="row">
			<div class="col-lg-7 mx-auto">
				<?php get_template_part( 'template-parts/components/component', 'breadcrumb', [ 'parent' => get_option( 'page_for_posts' ) ] ); ?>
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

<?php get_footer(); ?>
