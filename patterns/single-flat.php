<?php
/**
 * Title: Flat detail content
 * Slug: rentnest/single-flat
 * Categories: rentnest
 * Inserter: no
 * Description: Gallery, status, key facts, utilities, rules, price and inquiry form for one flat.
 *
 * @package RentNest
 */

?>
<!-- wp:pattern {"slug":"rentnest/back-link"} /-->

<!-- wp:flatrent/flat-gallery {"align":"wide"} /-->

<!-- wp:group {"align":"wide","className":"fr-single__layout","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide fr-single__layout"><!-- wp:group {"className":"fr-single__content","layout":{"type":"default"}} -->
<div class="wp-block-group fr-single__content"><!-- wp:group {"className":"fr-single__head","layout":{"type":"default"}} -->
<div class="wp-block-group fr-single__head"><!-- wp:flatrent/flat-status /-->

<!-- wp:flatrent/flat-field {"field":"floor","className":"fr-eyebrow"} /-->

<!-- wp:post-title {"level":1,"className":"fr-single__title"} /--></div>
<!-- /wp:group -->

<!-- wp:post-content {"className":"fr-single__description","layout":{"type":"default"}} /-->

<!-- wp:heading {"className":"fr-section-title"} -->
<h2 class="wp-block-heading fr-section-title"><?php esc_html_e( 'Key facts', 'rentnest' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:flatrent/flat-facts {"fields":"rent,deposit,available_from,bedrooms,bathrooms,area,kitchen_living,floor,furnishing","layout":"grid"} /-->

<!-- wp:heading {"className":"fr-section-title"} -->
<h2 class="wp-block-heading fr-section-title"><?php esc_html_e( 'Utilities & facilities', 'rentnest' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:flatrent/flat-facts {"fields":"parking,water,electricity,internet","layout":"list"} /-->

<!-- wp:flatrent/flat-field {"field":"facilities","format":"chips"} /-->

<!-- wp:heading {"className":"fr-section-title"} -->
<h2 class="wp-block-heading fr-section-title"><?php esc_html_e( 'House rules & rental conditions', 'rentnest' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:flatrent/flat-field {"field":"house_rules","format":"list","className":"fr-rules"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"aside","className":"fr-single__aside","layout":{"type":"default"}} -->
<aside class="wp-block-group fr-single__aside"><!-- wp:group {"className":"fr-price","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group fr-price"><!-- wp:flatrent/flat-field {"field":"rent","className":"fr-price__amount"} /-->

<!-- wp:paragraph {"className":"fr-price__period"} -->
<p class="fr-price__period"><?php esc_html_e( '/ month', 'rentnest' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:flatrent/inquiry-form /--></aside>
<!-- /wp:group -->

<!-- wp:group {"className":"fr-booking-bar","layout":{"type":"default"}} -->
<div class="wp-block-group fr-booking-bar"><!-- wp:group {"className":"fr-price","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group fr-price"><!-- wp:flatrent/flat-field {"field":"rent","className":"fr-price__amount"} /-->

<!-- wp:paragraph {"className":"fr-price__period"} -->
<p class="fr-price__period"><?php esc_html_e( '/ month', 'rentnest' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:flatrent/flat-cta {"showHint":false} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
