<?php get_header(); ?>

<?php
/**
 * Local (lokale SEO per regio): hero met offertekaart, contentbuilder, FAQ met belkaart, werkgebied met kaart en artikelen.
 * Velden: Local (hero), Veelgestelde vragen, Contentbuilder; gedeelde teksten in Thema opties → Local.
 */
?>

<section class="local-hero px-lg-3 px-1 pb-lg-5 pb-4">
	<div class="local-hero-card position-relative d-flex align-items-center bg-secondary text-white rounded-5 overflow-hidden">
		<?php the_post_thumbnail( 'full', [ 'class' => 'local-hero-image position-absolute w-100 h-100 object-fit-cover', 'alt' => '', 'sizes' => '100vw' ] ); ?>

		<div class="local-hero-content container position-relative py-lg-6 py-4">
			<div class="row align-items-center gy-4">
				<div class="col-lg-6">
					<?php get_template_part( 'template-parts/components/component', 'breadcrumb' ); ?>
					<span class="local-hero-badge xs fw-semibold d-inline-flex align-items-center gap-1 bg-white text-secondary rounded-pill mb-2"><?php echo esc_html( get_field( 'badge' ) ?: sprintf( __( 'Actief in heel %s', 'creators' ), get_the_title() ) ); ?></span>
					<h1 class="local-hero-title display-1 mb-2"><?php echo creators_heading( get_field( 'alternative_title' ) ?: sprintf( __( 'Schroeffundering **%s**', 'creators' ), get_the_title() ) ); ?></h1>
					<?php if ( get_field( 'intro' ) ) : ?>
						<p class="local-hero-intro opacity-75 mb-0"><?php echo esc_html( get_field( 'intro' ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="col-xl-5 col-lg-6 ms-auto">
					<?php get_template_part( 'template-parts/components/component', 'quote-card' ); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ( have_rows( 'builder' ) ) : ?>
	<?php get_template_part( 'template-parts/layouts/layout', 'builder' ); ?>
<?php elseif ( get_the_content() ) : ?>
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

<?php get_template_part( 'template-parts/components/component', 'faq', [ 'aside' => 'call-card', 'intro' => true, 'more' => true ] ); ?>

<section class="local-area pb-lg-9 pb-6">
	<div class="container">
		<div class="row g-lg-3 g-2">
			<div class="col-lg-7">
				<?php get_template_part( 'template-parts/components/component', 'map', [ 'class' => 'local-area-map h-100' ] ); ?>
			</div>
			<div class="col-lg-5">
				<span class="small fw-semibold d-block text-primary mb-1"><?php echo esc_html( get_field( 'local_area_label', 'option' ) ?: __( 'Werkgebied', 'creators' ) ); ?></span>
				<h2 class="local-area-title display-4 mb-1"><?php echo creators_heading( get_field( 'local_area_title', 'option' ) ?: __( 'Wij zijn actief in **heel Nederland**', 'creators' ) ); ?></h2>
				<?php if ( get_field( 'local_area_text', 'option' ) ) : ?>
					<p class="small opacity-75 mb-2"><?php echo esc_html( get_field( 'local_area_text', 'option' ) ); ?></p>
				<?php endif; ?>
				<ul class="local-area-list row gx-3 bg-white rounded-5 reset-list mx-0 mt-2 mb-0 p-lg-2 p-1">
					<?php foreach ( creators_local_area() as $local ) : ?>
						<li class="col-6">
							<a class="local-area-link small fw-medium d-flex justify-content-between align-items-center gap-1 text-decoration-none py-1"<?php echo get_the_ID() === $local->ID ? ' aria-current="page"' : ''; ?> href="<?php echo esc_url( get_permalink( $local ) ); ?>">
								<?php echo esc_html( get_the_title( $local ) ); ?>
								<i class="fa-sharp fa-solid fa-arrow-right text-primary" aria-hidden="true"></i>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/components/component', 'read-more', [ 'label' => get_field( 'local_read_label', 'option' ) ?: __( 'Anderen bekeken ook', 'creators' ), 'title' => get_field( 'local_read_title', 'option' ) ?: __( 'Kennis & tips', 'creators' ) ] ); ?>

<?php get_footer(); ?>
