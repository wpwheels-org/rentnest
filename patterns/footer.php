<?php
/**
 * Title: Footer
 * Slug: rentnest/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package RentNest
 */

$rentnest_email = get_option( 'admin_email' );
?>
<!-- wp:group {"className":"fr-footer","layout":{"type":"constrained"}} -->
<div class="wp-block-group fr-footer"><!-- wp:group {"align":"wide","className":"fr-footer__top","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide fr-footer__top"><!-- wp:heading {"className":"fr-footer__title"} -->
<h2 class="wp-block-heading fr-footer__title"><?php esc_html_e( 'Looking for your next home?', 'rentnest' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"fr-footer__email"} -->
<p class="fr-footer__email"><a href="mailto:<?php echo esc_attr( antispambot( $rentnest_email ) ); ?>"><?php echo esc_html( antispambot( $rentnest_email ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"fr-footer__bottom","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide fr-footer__bottom"><!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?> · [Street, area, city] · [Owner phone]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the house ↑', 'rentnest' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
