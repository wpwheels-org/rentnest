<?php
/**
 * Title: Archive heading
 * Slug: rentnest/archive-head
 * Categories: rentnest
 * Inserter: no
 * Description: Archive, category and tag title with the term description.
 *
 * @package RentNest
 */

?>
<!-- wp:group {"align":"wide","className":"fr-archive__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide fr-archive__head"><!-- wp:paragraph {"className":"fr-eyebrow"} -->
<p class="fr-eyebrow"><?php esc_html_e( 'Archive', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"archive","showPrefix":false,"className":"fr-page__title"} /-->

<!-- wp:term-description {"className":"fr-lead"} /--></div>
<!-- /wp:group -->
