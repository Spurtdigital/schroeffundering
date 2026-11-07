<?php
/* Template Name: Page - Home */
get_header();
?>

<section class="my-lg-10">
	<div class="container">
		<div class="row">
			<div class="col-xl-6">
				<h1 class="display-1"><?php the_title(); ?></h1>
				<?php spurt_add_btns( get_field( 'buttons_buttons' ) ?: [] ); ?>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>
