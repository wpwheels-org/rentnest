<?php
/**
 * Title: Home slides – flats
 * Slug: rentnest/slides-flats
 * Categories: rentnest
 * Inserter: no
 * Description: One full-screen slide per flat, ordered by floor.
 *
 * @package RentNest
 */

?>
<!-- wp:query {"queryId":10,"query":{"perPage":3,"pages":0,"offset":0,"postType":"flat","order":"asc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"fr-slides","layout":{"type":"default"}} -->
<div class="wp-block-query fr-slides"><!-- wp:post-template {"className":"fr-slides__list","layout":{"type":"default"}} -->
<!-- wp:group {"tagName":"section","className":"fr-slide fr-slide--flat","layout":{"type":"default"}} -->
<section class="wp-block-group fr-slide fr-slide--flat"><!-- wp:flatrent/flat-backdrop /-->

<!-- wp:group {"className":"fr-slide__inner fr-layer-fg","layout":{"type":"default"}} -->
<div class="wp-block-group fr-slide__inner fr-layer-fg"><!-- wp:group {"className":"fr-slide__main","layout":{"type":"default"}} -->
<div class="wp-block-group fr-slide__main"><!-- wp:post-title {"level":0,"className":"fr-eyebrow fr-eyebrow--rule"} /-->

<!-- wp:flatrent/flat-field {"field":"floor","format":"heading","className":"fr-slide__title"} /-->

<!-- wp:flatrent/flat-status /-->

<!-- wp:flatrent/flat-field {"field":"intro","format":"paragraph","className":"fr-lead"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fr-slide__aside","layout":{"type":"default"}} -->
<div class="wp-block-group fr-slide__aside"><!-- wp:flatrent/flat-facts {"fields":"bedrooms,bathrooms,area,rent","layout":"compact"} /-->

<!-- wp:flatrent/flat-cta /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"fr-empty-slide"} -->
<p class="fr-empty-slide"><?php esc_html_e( 'Add your flats under Flats → Add flat. Each flat becomes a full-screen floor here.', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
