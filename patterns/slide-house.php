<?php
/**
 * Title: Home slide – the house
 * Slug: rentnest/slide-house
 * Categories: rentnest
 * Description: First full-screen slide: location, headline, introduction, two calls to action, live house facts and the floor directory.
 *
 * @package RentNest
 */

// Background: the top flat's own listing photo (the owner's real photography); the illustration is the fallback.
$rentnest_bg_id = 0;
if ( function_exists( 'rentnest_core_get_flats' ) ) {
	foreach ( rentnest_core_get_flats( 'DESC' ) as $rentnest_flat ) {
		$rentnest_bg_id = (int) get_post_thumbnail_id( $rentnest_flat );
		if ( $rentnest_bg_id ) {
			break;
		}
	}
}
$rentnest_bg = $rentnest_bg_id ? wp_get_attachment_image_url( $rentnest_bg_id, 'full' ) : '';
if ( ! $rentnest_bg ) {
	$rentnest_bg_id = 0;
	$rentnest_bg    = get_theme_file_uri( 'assets/images/home.svg' );
}
$rentnest_cover = [
	'url'          => $rentnest_bg,
	'dimRatio'     => 50,
	'overlayColor' => 'night',
	'isDark'       => true,
	'tagName'      => 'section',
	'anchor'       => 'home',
	'className'    => 'fr-slide fr-slide--house',
	'layout'       => [ 'type' => 'default' ],
];
if ( $rentnest_bg_id ) {
	$rentnest_cover['id'] = $rentnest_bg_id;
}

/**
 * One live fact: a label paragraph and a value paragraph bound to the rentnest/house source.
 * The value's own text is the fallback shown when the plugin or flats are missing.
 */
$rentnest_fact = static function ( string $key, string $label, string $fallback ): void {
	$binding = serialize_block_attributes(
		[
			'className' => 'fr-hero-fact__value',
			'metadata'  => [
				'bindings' => [
					'content' => [
						'source' => 'rentnest/house',
						'args'   => [ 'key' => $key ],
					],
				],
			],
		]
	);
	?>
<!-- wp:group {"className":"fr-hero-fact","layout":{"type":"default"}} -->
<div class="wp-block-group fr-hero-fact"><!-- wp:paragraph {"className":"fr-hero-fact__label"} -->
<p class="fr-hero-fact__label"><?php echo esc_html( $label ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph <?php echo $binding; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block attributes, escaped for a block comment. ?> -->
<p class="fr-hero-fact__value"><?php echo esc_html( $fallback ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
};
?>
<!-- wp:cover <?php echo serialize_block_attributes( $rentnest_cover ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block attributes, escaped for a block comment. ?> -->
<section id="home" class="wp-block-cover fr-slide fr-slide--house"><span aria-hidden="true" class="wp-block-cover__background has-night-background-color has-background-dim"></span><img class="wp-block-cover__image-background<?php echo $rentnest_bg_id ? ' wp-image-' . (int) $rentnest_bg_id : ''; ?>" alt="" src="<?php echo esc_url( $rentnest_bg ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"fr-slide__inner fr-layer-fg fr-house","layout":{"type":"default"}} -->
<div class="wp-block-group fr-slide__inner fr-layer-fg fr-house"><!-- wp:group {"className":"fr-house__text","layout":{"type":"default"}} -->
<div class="wp-block-group fr-house__text"><!-- wp:paragraph {"className":"fr-eyebrow"} -->
<p class="fr-eyebrow"><?php esc_html_e( 'Park Slope, Brooklyn · Three flats for rent', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"fr-hero-title"} -->
<h1 class="wp-block-heading fr-hero-title"><?php esc_html_e( 'Three floors.', 'rentnest' ); ?><br><?php esc_html_e( 'Three homes.', 'rentnest' ); ?><br><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-mint-color"><?php esc_html_e( 'One house.', 'rentnest' ); ?></mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"fr-lead"} -->
<p class="fr-lead"><?php esc_html_e( 'A restored brownstone on Prospect Place, five minutes from Prospect Park and the 7th Avenue subway. One flat on each floor, from a garden one-bedroom to a top floor with a roof terrace.', 'rentnest' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"fr-hero-ctas"} -->
<div class="wp-block-buttons fr-hero-ctas"><!-- wp:button {"className":"fr-btn-mint"} -->
<div class="wp-block-button fr-btn-mint"><a class="wp-block-button__link wp-element-button" href="#floor-1"><?php esc_html_e( 'See the flats', 'rentnest' ); ?> <span aria-hidden="true">→</span></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline fr-btn-outline-light"} -->
<div class="wp-block-button is-style-outline fr-btn-outline-light"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Book a viewing', 'rentnest' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:flatrent/floor-stack {"className":"fr-glass"} /-->

<!-- wp:group {"className":"fr-hero-facts","layout":{"type":"default"}} -->
<div class="wp-block-group fr-hero-facts">
<?php
$rentnest_fact( 'rent_from', __( 'Monthly rent from', 'rentnest' ), __( 'On request', 'rentnest' ) );
$rentnest_fact( 'bedrooms', __( 'Bedrooms', 'rentnest' ), '—' );
$rentnest_fact( 'area', __( 'Floor area', 'rentnest' ), '—' );
$rentnest_fact( 'available', __( 'Available now', 'rentnest' ), '—' );
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></section>
<!-- /wp:cover -->
