<?php
/**
 * Title: Blog heading
 * Slug: rentnest/blog-head
 * Categories: rentnest
 * Inserter: no
 * Description: Heading for the latest-posts page.
 *
 * @package RentNest
 */

?>
<!-- wp:group {"align":"wide","className":"fr-archive__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide fr-archive__head"><!-- wp:paragraph {"className":"fr-eyebrow"} -->
<p class="fr-eyebrow"><?php esc_html_e( 'News', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"fr-page__title"} -->
<h1 class="wp-block-heading fr-page__title"><?php esc_html_e( 'Latest posts', 'rentnest' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
