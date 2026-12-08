<?php
/**
 * Title: 404 content
 * Slug: rentnest/page-404
 * Categories: rentnest
 * Inserter: no
 *
 * @package RentNest
 */

?>
<!-- wp:paragraph {"className":"fr-eyebrow"} -->
<p class="fr-eyebrow"><?php esc_html_e( 'Error 404', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"fr-page__title"} -->
<h1 class="wp-block-heading fr-page__title"><?php esc_html_e( 'This floor doesn’t exist.', 'rentnest' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"fr-lead"} -->
<p class="fr-lead"><?php esc_html_e( 'The page you were looking for has moved or never existed. Search the site, or head back to the house to see every floor.', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'rentnest' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the site…', 'rentnest' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'rentnest' ); ?>","className":"fr-search"} /-->

<!-- wp:pattern {"slug":"rentnest/back-link"} /-->
