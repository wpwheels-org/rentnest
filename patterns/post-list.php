<?php
/**
 * Title: Post list
 * Slug: rentnest/post-list
 * Categories: rentnest
 * Inserter: no
 * Description: Post cards for the blog, archives and search results, with pagination and a no-results search form.
 *
 * @package RentNest
 */

?>
<!-- wp:query {"queryId":30,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","className":"fr-posts","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide fr-posts"><!-- wp:post-template {"className":"fr-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
<!-- wp:group {"tagName":"article","className":"fr-card fr-post-card","layout":{"type":"default"}} -->
<article class="wp-block-group fr-card fr-post-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"fr-card__media"} /-->

<!-- wp:group {"className":"fr-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group fr-card__body"><!-- wp:post-date {"className":"fr-eyebrow"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"className":"fr-card__title"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"fr-card__excerpt"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"fr-pagination","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr__( 'Newer posts', 'rentnest' ); ?>"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"<?php echo esc_attr__( 'Older posts', 'rentnest' ); ?>"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing matched. Try a different search, or go back to the house.', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'rentnest' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the site…', 'rentnest' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'rentnest' ); ?>","className":"fr-search"} /-->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
