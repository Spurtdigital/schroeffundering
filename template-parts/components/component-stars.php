<?php
/**
 * Vijf sterren (decoratief, de score staat ernaast als tekst).
 * Gebruik: get_template_part( 'template-parts/components/component', 'stars', [ 'class' => 'd-block mb-2' ] );
 */
?>
<span class="rating-stars <?php echo esc_attr( $args['class'] ?? '' ); ?>" aria-hidden="true"><?php echo str_repeat( '<i class="fa-sharp fa-solid fa-star"></i>', 5 ); ?></span>
