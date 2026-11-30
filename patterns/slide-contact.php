<?php
/**
 * Title: Home slide – contact
 * Slug: rentnest/slide-contact
 * Categories: rentnest
 * Description: Last full-screen slide: big contact line, details and footer.
 *
 * @package RentNest
 */

$rentnest_email = get_option( 'admin_email' );
?>
<!-- wp:group {"tagName":"section","anchor":"contact","className":"fr-slide fr-slide--contact fr-slide--light","layout":{"type":"default"}} -->
<section id="contact" class="wp-block-group fr-slide fr-slide--contact fr-slide--light"><!-- wp:group {"className":"fr-slide__inner fr-layer-fg fr-contact","layout":{"type":"default"}} -->
<div class="wp-block-group fr-slide__inner fr-layer-fg fr-contact"><!-- wp:group {"className":"fr-contact__head","layout":{"type":"default"}} -->
<div class="wp-block-group fr-contact__head"><!-- wp:paragraph {"className":"fr-eyebrow"} -->
<p class="fr-eyebrow"><?php esc_html_e( 'Contact', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"fr-contact__title"} -->
<h2 class="wp-block-heading fr-contact__title"><?php esc_html_e( 'Looking for your next home?', 'rentnest' ); ?> <a href="mailto:<?php echo esc_attr( antispambot( $rentnest_email ) ); ?>"><?php echo esc_html( antispambot( $rentnest_email ) ); ?></a></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fr-contact__grid","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"}} -->
<div class="wp-block-group fr-contact__grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"fr-label"} -->
<p class="fr-label"><?php esc_html_e( 'Visit', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fr-value"} -->
<p class="fr-value">[Street, area, city]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"fr-label"} -->
<p class="fr-label"><?php esc_html_e( 'Call', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fr-value"} -->
<p class="fr-value">[Owner phone]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"fr-label"} -->
<p class="fr-label"><?php esc_html_e( 'Every floor has', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fr-value"} -->
<p class="fr-value"><?php esc_html_e( 'Water · Own meter · Internet · Parking', 'rentnest' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"fr-label"} -->
<p class="fr-label"><?php esc_html_e( 'Viewings', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fr-value"} -->
<p class="fr-value">[Days and hours]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fr-contact__foot","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group fr-contact__foot"><!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Privacy', 'rentnest' ); ?></a> · <a href="<?php echo esc_url( admin_url() ); ?>"><?php esc_html_e( 'Owner login', 'rentnest' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
