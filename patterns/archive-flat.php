<?php
/**
 * Title: Flats archive content
 * Slug: rentnest/archive-flat
 * Categories: rentnest
 * Inserter: no
 * Description: Heading and flat cards for the /flats/ listing.
 *
 * @package RentNest
 */

?>
<!-- wp:group {"align":"wide","className":"fr-archive__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide fr-archive__head"><!-- wp:paragraph {"className":"fr-eyebrow"} -->
<p class="fr-eyebrow"><?php echo esc_html( implode( ' · ', rentnest_floor_links() ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"fr-archive__title"} -->
<h1 class="wp-block-heading fr-archive__title"><?php esc_html_e( 'The flats', 'rentnest' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"fr-lead"} -->
<p class="fr-lead"><?php esc_html_e( 'One flat on each floor. Availability is set by the owner and checked again when you send a request.', 'rentnest' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":20,"query":{"perPage":3,"pages":0,"offset":0,"postType":"flat","order":"asc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"fr-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
<!-- wp:group {"tagName":"article","className":"fr-card","layout":{"type":"default"}} -->
<article class="wp-block-group fr-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"fr-card__media"} /-->

<!-- wp:group {"className":"fr-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group fr-card__body"><!-- wp:flatrent/flat-status {"size":"sm"} /-->

<!-- wp:group {"className":"fr-card__title-row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group fr-card__title-row"><!-- wp:post-title {"level":2,"isLink":true,"className":"fr-card__title"} /-->

<!-- wp:flatrent/flat-field {"field":"floor","className":"fr-card__floor"} /--></div>
<!-- /wp:group -->

<!-- wp:flatrent/flat-facts {"fields":"bedrooms,bathrooms,area","layout":"compact"} /-->

<!-- wp:flatrent/flat-field {"field":"facilities","format":"chips"} /-->

<!-- wp:group {"className":"fr-price","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group fr-price"><!-- wp:flatrent/flat-field {"field":"rent","className":"fr-price__amount"} /-->

<!-- wp:paragraph {"className":"fr-price__period"} -->
<p class="fr-price__period"><?php esc_html_e( '/ month', 'rentnest' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:flatrent/flat-cta {"detailsLabel":"<?php echo esc_attr__( 'Details', 'rentnest' ); ?>"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'No flats are listed right now.', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
