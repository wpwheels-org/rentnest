<?php
/**
 * Title: Home slide – the house
 * Slug: rentnest/slide-house
 * Categories: rentnest
 * Description: First full-screen slide: headline, intro and the house drawn floor by floor.
 *
 * @package RentNest
 */

$rentnest_bg = get_theme_file_uri( 'assets/images/home.svg' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $rentnest_bg ); ?>","dimRatio":50,"overlayColor":"night","isDark":true,"tagName":"section","anchor":"home","className":"fr-slide fr-slide--house","layout":{"type":"default"}} -->
<section id="home" class="wp-block-cover fr-slide fr-slide--house"><span aria-hidden="true" class="wp-block-cover__background has-night-background-color has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $rentnest_bg ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"fr-slide__inner fr-layer-fg fr-house","layout":{"type":"default"}} -->
<div class="wp-block-group fr-slide__inner fr-layer-fg fr-house"><!-- wp:group {"className":"fr-house__text","layout":{"type":"default"}} -->
<div class="wp-block-group fr-house__text"><!-- wp:paragraph {"className":"fr-eyebrow"} -->
<p class="fr-eyebrow"><?php esc_html_e( 'Flats for rent · [Neighbourhood, City]', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"fr-hero-title"} -->
<h1 class="wp-block-heading fr-hero-title"><?php esc_html_e( 'Three floors.', 'rentnest' ); ?><br><?php esc_html_e( 'Three homes.', 'rentnest' ); ?><br><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-mint-color"><?php esc_html_e( 'One house.', 'rentnest' ); ?></mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"fr-lead"} -->
<p class="fr-lead"><?php esc_html_e( '[Short introduction to the property.] Scroll, use the arrows, or let it walk you up the house.', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"fr-btn-light"} -->
<div class="wp-block-button fr-btn-light"><a class="wp-block-button__link wp-element-button" href="#floor-1"><?php esc_html_e( 'Start on the first floor', 'rentnest' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:flatrent/floor-stack {"className":"fr-glass"} /--></div>
<!-- /wp:group --></div></section>
<!-- /wp:cover -->
