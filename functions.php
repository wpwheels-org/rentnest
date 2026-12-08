<?php
/**
 * RentNest theme functions.
 *
 * @package RentNest
 */

defined( 'ABSPATH' ) || exit;

define( 'RENTNEST_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function rentnest_setup(): void {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/build/css/theme.css' );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'rentnest_setup' );

/**
 * Cache-busting version for a built asset: the file's modification time, so
 * browsers fetch the new file after every build. Falls back to the theme version.
 *
 * @param string $path Path relative to the theme root.
 * @return string
 */
function rentnest_asset_version( string $path ): string {
	$file = get_theme_file_path( $path );
	return file_exists( $file ) ? (string) filemtime( $file ) : RENTNEST_VERSION;
}

/**
 * Front-end assets. The slider script only loads on the front page.
 */
function rentnest_assets(): void {
	wp_enqueue_style( 'rentnest', get_theme_file_uri( 'assets/build/css/theme.css' ), [], rentnest_asset_version( 'assets/build/css/theme.css' ) );
	wp_style_add_data( 'rentnest', 'rtl', 'replace' );

	if ( is_front_page() ) {
		wp_enqueue_script(
			'rentnest-slider',
			get_theme_file_uri( 'assets/build/js/slider.js' ),
			[],
			rentnest_asset_version( 'assets/build/js/slider.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		/**
		 * Slider settings.
		 *
		 * @param array $settings autoplay: seconds per slide (0 = off), parallax: 0–1 strength.
		 */
		$settings = apply_filters(
			'rentnest_slider_settings',
			[
				'autoplay' => 6,
				'parallax' => 0.5,
				'i18n'     => [
					'slides'   => __( 'Slides', 'rentnest' ),
					'previous' => __( 'Previous floor', 'rentnest' ),
					'next'     => __( 'Next floor', 'rentnest' ),
					'pause'    => __( 'Pause auto-slide', 'rentnest' ),
					'play'     => __( 'Play auto-slide', 'rentnest' ),
					'auto'     => __( 'Auto', 'rentnest' ),
					'paused'   => __( 'Paused', 'rentnest' ),
					'home'     => __( 'Home', 'rentnest' ),
					'contact'  => __( 'Contact', 'rentnest' ),
					/* translators: 1: current slide number, 2: total slides */
					'position' => __( 'Slide %1$s of %2$s', 'rentnest' ),
				],
			]
		);
		wp_add_inline_script( 'rentnest-slider', 'window.rentnestSlider = ' . wp_json_encode( $settings ) . ';', 'before' );
	}
}
add_action( 'wp_enqueue_scripts', 'rentnest_assets' );

/**
 * Body class used by the full-screen layout.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function rentnest_body_class( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'fr-has-slider';
	}
	return $classes;
}
add_filter( 'body_class', 'rentnest_body_class' );

/**
 * Illustrated fallback backgrounds per floor, used until the owner sets a featured photo.
 *
 * @param string $url   Current URL.
 * @param int    $floor Floor number.
 * @return string
 */
function rentnest_backdrop_fallback( $url, $floor ) {
	$floor = max( 1, min( 3, (int) $floor ) );
	return $url ? $url : get_theme_file_uri( 'assets/images/floor' . $floor . '.svg' );
}
add_filter( 'frc_backdrop_fallback', 'rentnest_backdrop_fallback', 10, 2 );

/**
 * Pattern category.
 */
function rentnest_pattern_category(): void {
	register_block_pattern_category(
		'rentnest',
		[ 'label' => __( 'RentNest', 'rentnest' ) ]
	);
}
add_action( 'init', 'rentnest_pattern_category' );

/**
 * Remind the admin to activate the companion plugin.
 */
function rentnest_plugin_notice(): void {
	if ( function_exists( 'frc_flat_view' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'The RentNest theme needs the FlatRent Core plugin for flats, availability and inquiries. Please install and activate it.', 'rentnest' )
	);
}
add_action( 'admin_notices', 'rentnest_plugin_notice' );
