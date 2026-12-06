<?php get_header(); ?>

<section class="page-header pt-lg-4 pt-2 pb-lg-5 pb-4">
	<div class="container">
		<?php get_template_part( 'template-parts/components/component', 'breadcrumb' ); ?>
		<h1 class="display-1 mb-0"><?php echo creators_title( get_field( 'alternative_title' ) ); ?></h1>
	</div>
</section>

<?php if ( have_rows( 'builder' ) ) : ?>
	<?php get_template_part( 'template-parts/layouts/layout', 'builder' ); ?>
<?php else : ?>
	<section class="builder-row">
		<div class="container">
			<?php the_content(); ?>
		</div>
	</section>
<?php endif; ?>

<?php get_footer(); ?>
