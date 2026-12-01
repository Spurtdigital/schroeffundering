<?php
/* Template Name: Page - Toepassingen (overzicht) */
get_header();

$segments = acf_get_field( 'field_application_segment' )['choices'] ?? [];
$segment  = sanitize_key( $_GET['segment'] ?? '' );
$segment  = isset( $segments[ $segment ] ) ? $segment : '';

$applications = new WP_Query( [
	'post_type'      => 'application',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
	'meta_query'     => $segment ? [ [ 'key' => 'segment', 'value' => $segment ] ] : [],
] );

// CTA-kaart na de 9e toepassing, of als laatste bij minder toepassingen
$cta = min( 9, $applications->post_count );

$links = [ [ 'title' => __( 'Alle', 'creators' ), 'url' => get_permalink(), 'active' => ! $segment ] ];

foreach ( $segments as $value => $label ) {
	$links[] = [ 'title' => $label, 'url' => add_query_arg( 'segment', $value, get_permalink() ), 'active' => $value === $segment ];
}
?>

<section class="applications pb-lg-10 pb-6">
	<div class="container">
		<div class="applications-header d-flex flex-wrap justify-content-between align-items-end gap-2 mb-2">
			<div class="applications-heading">
				<h1 class="display-3 mb-1"><?php echo creators_title( get_field( 'alternative_title' ) ); ?></h1>
				<?php if ( get_field( 'intro' ) ) : ?>
					<p class="applications-intro small opacity-75 mb-0"><?php echo esc_html( get_field( 'intro' ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php get_template_part( 'template-parts/components/component', 'rating' ); ?>
		</div>

		<?php
		get_template_part( 'template-parts/components/component', 'filter', [
			'label' => __( 'Filter op doelgroep', 'creators' ),
			'links' => $links,
			'count' => sprintf( _n( '%d toepassing', '%d toepassingen', $applications->post_count, 'creators' ), $applications->post_count ),
		] );
		?>

		<div class="row g-2">
			<?php while ( $applications->have_posts() ) : $applications->the_post(); ?>
				<div class="col-lg-4 col-md-6">
					<?php get_template_part( 'template-parts/blocks/block', 'application' ); ?>
				</div>

				<?php if ( $applications->current_post + 1 === $cta ) : ?>
					<div class="col-lg-4 col-md-6">
						<?php get_template_part( 'template-parts/components/component', 'cta-card', [ 'plain' => true ] ); ?>
					</div>
				<?php endif; ?>
			<?php endwhile; wp_reset_postdata(); ?>

			<?php if ( ! $applications->post_count ) : ?>
				<p class="col-12 mb-0"><?php esc_html_e( 'Er zijn (nog) geen toepassingen voor deze doelgroep.', 'creators' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/components/component', 'faq', [ 'aside' => 'cta-card' ] ); ?>

<?php get_footer(); ?>
