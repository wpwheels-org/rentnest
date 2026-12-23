<?php
/**
 * Title: Header
 * Slug: rentnest/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package RentNest
 */

$rentnest_home    = home_url( '/' );
$rentnest_archive = get_post_type_archive_link( 'flat' );
$rentnest_archive = $rentnest_archive ? $rentnest_archive : home_url( '/flats/' );
$rentnest_links   = [ [ __( 'The house', 'rentnest' ), $rentnest_home . '#home' ] ];
// One link per floor that has a flat (the slides carry the #floor-N anchors), lowest first.
foreach ( rentnest_floor_links() as $rentnest_floor => $rentnest_floor_name ) {
	$rentnest_links[] = [ $rentnest_floor_name, $rentnest_home . '#floor-' . $rentnest_floor ];
}
$rentnest_links[] = [ __( 'All flats', 'rentnest' ), $rentnest_archive ];
$rentnest_links[] = [ __( 'Contact', 'rentnest' ), $rentnest_home . '#contact' ];
// The companion plugin's logo block shows the site logo over dark slides and the transparent logo on light backgrounds; it shows the site title until a logo is set.
$rentnest_has_logo = WP_Block_Type_Registry::get_instance()->is_registered( 'flatrent/site-logo' );
?>
<!-- wp:group {"className":"fr-header","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group fr-header"><?php if ( $rentnest_has_logo ) : ?>
<!-- wp:flatrent/site-logo {"className":"fr-logo"} /-->
<?php else : ?>
<!-- wp:site-title {"level":0,"className":"fr-logo"} /-->
<?php endif; ?>

<!-- wp:group {"className":"fr-header__actions","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group fr-header__actions"><!-- wp:buttons {"className":"fr-header__cta"} -->
<div class="wp-block-buttons fr-header__cta"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $rentnest_home . '#contact' ); ?>"><?php esc_html_e( 'Inquire', 'rentnest' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:navigation {"overlayMenu":"always","className":"fr-menu","layout":{"type":"flex","orientation":"vertical"}} -->
<?php
foreach ( $rentnest_links as $rentnest_link ) {
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block attributes, escaped for a block comment.
	echo '<!-- wp:navigation-link ' . serialize_block_attributes(
		[
			'label'          => $rentnest_link[0],
			'url'            => $rentnest_link[1],
			'kind'           => 'custom',
			'isTopLevelLink' => true,
		]
	) . " /-->\n";
}
?>
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
