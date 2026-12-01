<?php get_header(); ?>

<section class="page-header pb-lg-6 pb-4">
	<div class="container">
		<?php get_template_part( 'template-parts/components/component', 'breadcrumb' ); ?>
		<h1 class="display-1 mb-0"><?php echo creators_title( get_field( 'alternative_title' ) ); ?></h1>
		<?php if ( get_field( 'subtitle' ) ) : ?>
			<p class="lead mt-2 mb-0"><?php echo esc_html( get_field( 'subtitle' ) ); ?></p>
		<?php endif; ?>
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
