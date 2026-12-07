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

<?php get_template_part( 'template-parts/components/component', 'read-more', [ 'label' => __( 'Verder lezen', 'creators' ), 'title' => __( 'Meer uit de blog', 'creators' ), 'posts' => get_field( 'related' ) ] ); ?>

<?php get_footer(); ?>
