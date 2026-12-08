<?php
/**
 * Title: Single post content
 * Slug: rentnest/single-post
 * Categories: rentnest
 * Inserter: no
 * Description: Post heading, meta, featured image, content, tags, post navigation and comments.
 *
 * @package RentNest
 */

?>
<!-- wp:group {"tagName":"article","className":"fr-post","layout":{"type":"constrained"}} -->
<article class="wp-block-group fr-post"><!-- wp:group {"className":"fr-post__head","layout":{"type":"default"}} -->
<div class="wp-block-group fr-post__head"><!-- wp:post-terms {"term":"category","className":"fr-eyebrow"} /-->

<!-- wp:post-title {"level":1,"className":"fr-page__title"} /-->

<!-- wp:group {"className":"fr-post__meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group fr-post__meta"><!-- wp:post-date /-->

<!-- wp:post-author-name {"isLink":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"align":"wide","aspectRatio":"16/9","className":"fr-post__media"} /-->

<!-- wp:post-content {"className":"fr-post__content","layout":{"type":"constrained"}} /-->

<!-- wp:post-terms {"term":"post_tag","prefix":"<?php echo esc_attr__( 'Tags: ', 'rentnest' ); ?>","className":"fr-post__tags"} /-->

<!-- wp:group {"tagName":"nav","className":"fr-post__nav","ariaLabel":"<?php echo esc_attr__( 'Posts', 'rentnest' ); ?>","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<nav class="wp-block-group fr-post__nav" aria-label="<?php echo esc_attr__( 'Posts', 'rentnest' ); ?>"><!-- wp:post-navigation-link {"type":"previous","showTitle":true,"linkLabel":true,"label":"<?php echo esc_attr__( 'Previous', 'rentnest' ); ?>"} /-->

<!-- wp:post-navigation-link {"showTitle":true,"linkLabel":true,"label":"<?php echo esc_attr__( 'Next', 'rentnest' ); ?>"} /--></nav>
<!-- /wp:group -->

<!-- wp:comments {"className":"fr-comments"} -->
<div class="wp-block-comments fr-comments"><!-- wp:comments-title {"level":2} /-->

<!-- wp:comment-template -->
<!-- wp:group {"className":"fr-comment","layout":{"type":"default"}} -->
<div class="wp-block-group fr-comment"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:avatar {"size":40} /-->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:comment-author-name /-->

<!-- wp:comment-date {"className":"fr-comment__date"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:comment-content /-->

<!-- wp:comment-reply-link /--></div>
<!-- /wp:group -->
<!-- /wp:comment-template -->

<!-- wp:comments-pagination -->
<!-- wp:comments-pagination-previous /-->

<!-- wp:comments-pagination-next /-->
<!-- /wp:comments-pagination -->

<!-- wp:post-comments-form /--></div>
<!-- /wp:comments --></article>
<!-- /wp:group -->
