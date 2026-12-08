<?php
/**
 * Title: Search heading
 * Slug: rentnest/search-head
 * Categories: rentnest
 * Inserter: no
 * Description: Search results title with a search form to refine the query.
 *
 * @package RentNest
 */

?>
<!-- wp:group {"align":"wide","className":"fr-archive__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide fr-archive__head"><!-- wp:paragraph {"className":"fr-eyebrow"} -->
<p class="fr-eyebrow"><?php esc_html_e( 'Search', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"search","showSearchTerm":true,"className":"fr-page__title"} /-->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'rentnest' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the site…', 'rentnest' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'rentnest' ); ?>","className":"fr-search"} /--></div>
<!-- /wp:group -->
