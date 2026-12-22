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
	// Three illustrations; floors beyond them (and ground/basement floors) cycle through.
	$floor = ( ( ( (int) $floor - 1 ) % 3 ) + 3 ) % 3 + 1;
	return $url ? $url : get_theme_file_uri( 'assets/images/floor' . $floor . '.svg' );
}
add_filter( 'rentnest_core_backdrop_fallback', 'rentnest_backdrop_fallback', 10, 2 );

/**
 * Floors that have a published flat, lowest first: number => name.
 *
 * Comes from the floors managed under Flats → Floors in the companion plugin; without
 * the plugin the house falls back to its original three floors.
 *
 * @return array<int,string>
 */
function rentnest_floor_links(): array {
	if ( function_exists( 'rentnest_core_used_floors' ) ) {
		$floors = wp_list_pluck( rentnest_core_used_floors(), 'label', 'value' );
		if ( $floors ) {
			return $floors;
		}
	}
	return [
		1 => __( 'First floor', 'rentnest' ),
		2 => __( 'Second floor', 'rentnest' ),
		3 => __( 'Third floor', 'rentnest' ),
	];
}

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
 * Style choices for the floor stack: a solid card (default) or frosted glass for use over photos.
 * The hero pattern's existing "fr-glass" class keeps working alongside the Glass style.
 */
function rentnest_block_styles(): void {
	register_block_style(
		'flatrent/floor-stack',
		[
			'name'       => 'card',
			'label'      => __( 'Card', 'rentnest' ),
			'is_default' => true,
		]
	);
	register_block_style(
		'flatrent/floor-stack',
		[
			'name'  => 'glass',
			'label' => __( 'Glass', 'rentnest' ),
		]
	);
}
add_action( 'init', 'rentnest_block_styles' );

/**
 * Remind the admin to activate the companion plugin.
 */
function rentnest_plugin_notice(): void {
	if ( function_exists( 'rentnest_core_flat_view' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'The RentNest theme needs the FlatRent Core plugin for flats, availability and inquiries. Please install and activate it.', 'rentnest' )
	);
}
add_action( 'admin_notices', 'rentnest_plugin_notice' );

/**
 * Live house facts for the hero, computed from the published flats.
 *
 * Keys: rent_from, bedrooms, area, available.
 *
 * @param string $key Fact key.
 * @return string Plain text, or '' when the plugin is inactive or no flat has a value.
 */
function rentnest_house_fact( string $key ): string {
	if ( ! function_exists( 'rentnest_core_get_flats' ) || ! function_exists( 'rentnest_core_get' ) || ! function_exists( 'rentnest_core_flat_view' ) ) {
		return '';
	}
	$flats = rentnest_core_get_flats();
	if ( ! $flats ) {
		return '';
	}

	$range = static function ( array $values, string $suffix = '' ): string {
		$values = array_filter( $values );
		if ( ! $values ) {
			return '';
		}
		$min  = min( $values );
		$max  = max( $values );
		$text = number_format_i18n( $min ) . ( $max > $min ? '–' . number_format_i18n( $max ) : '' );
		return trim( $text . ' ' . $suffix );
	};

	switch ( $key ) {
		case 'rent_from':
			$cheapest = null;
			foreach ( $flats as $flat ) {
				$rent = (float) rentnest_core_get( $flat->ID, 'rent' );
				if ( $rent > 0 && ( null === $cheapest || $rent < $cheapest[0] ) ) {
					$cheapest = [ $rent, (string) rentnest_core_get( $flat->ID, 'currency' ) ];
				}
			}
			return $cheapest ? trim( $cheapest[1] . ' ' . number_format_i18n( $cheapest[0] ) ) : '';

		case 'bedrooms':
			return $range( array_map( static fn( $flat ) => (int) rentnest_core_get( $flat->ID, 'bedrooms' ), $flats ) );

		case 'area':
			$unit = (string) rentnest_core_get( $flats[0]->ID, 'area_unit' );
			return $range( array_map( static fn( $flat ) => (float) rentnest_core_get( $flat->ID, 'area' ), $flats ), $unit );

		case 'available':
			$available = 0;
			foreach ( $flats as $flat ) {
				$view       = rentnest_core_flat_view( $flat->ID );
				$available += 'available' === $view['status'] ? 1 : 0;
			}
			/* translators: 1: flats available now, 2: total flats */
			return sprintf( __( '%1$d of %2$d', 'rentnest' ), $available, count( $flats ) );
	}
	return '';
}

/**
 * Block Bindings source so plain paragraph blocks in the hero show live house facts.
 * The paragraph's own text is kept as the fallback and stays editable in the Site Editor.
 */
function rentnest_register_block_bindings(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'rentnest/house',
		[
			'label'              => __( 'House facts', 'rentnest' ),
			'get_value_callback' => static function ( array $args ) {
				$value = rentnest_house_fact( (string) ( $args['key'] ?? '' ) );
				return '' === $value ? null : esc_html( $value );
			},
		]
	);
}
add_action( 'init', 'rentnest_register_block_bindings' );

/**
 * Show the same live house facts inside the Site Editor (otherwise it shows the source label).
 * The values are computed on the server and passed inline; no extra script file is loaded.
 */
function rentnest_block_bindings_editor(): void {
	$values = [];
	foreach ( [ 'rent_from', 'bedrooms', 'area', 'available' ] as $key ) {
		$values[ $key ] = rentnest_house_fact( $key );
	}
	wp_register_script( 'rentnest-bindings', false, [ 'wp-blocks' ], RENTNEST_VERSION, true );
	wp_enqueue_script( 'rentnest-bindings' );
	wp_add_inline_script(
		'rentnest-bindings',
		sprintf(
			'( function ( values ) {
				if ( ! wp.blocks.registerBlockBindingsSource ) { return; }
				wp.blocks.registerBlockBindingsSource( {
					name: "rentnest/house",
					getValues: function ( props ) {
						var out = {};
						Object.keys( props.bindings ).forEach( function ( attr ) {
							var key = props.bindings[ attr ].args && props.bindings[ attr ].args.key;
							if ( values[ key ] ) { out[ attr ] = values[ key ]; }
						} );
						return out;
					},
					canUserEditValue: function () { return false; }
				} );
			} )( %s );',
			wp_json_encode( $values )
		)
	);
}
add_action( 'enqueue_block_editor_assets', 'rentnest_block_bindings_editor' );

/**
 * The hero photo is the first thing visitors see: load it eagerly with high priority.
 *
 * @param string               $content Block HTML.
 * @param array<string, mixed> $block Parsed block.
 * @return string
 */
function rentnest_hero_image_priority( $content, $block ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'fr-slide--house' ) ) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag( [ 'class_name' => 'wp-block-cover__image-background' ] ) ) {
		$tags->set_attribute( 'fetchpriority', 'high' );
		$tags->set_attribute( 'loading', 'eager' );
		$tags->set_attribute( 'decoding', 'async' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/cover', 'rentnest_hero_image_priority', 10, 2 );

/**
 * Gallery lightbox: give the flat gallery the full photo list (it shows at most `max` tiles)
 * and load the lightbox script only where a gallery renders.
 *
 * @param string               $content Block HTML.
 * @param array<string, mixed> $block   Parsed block.
 * @param WP_Block             $instance Block instance.
 * @return string
 */
function rentnest_gallery_lightbox( $content, $block, $instance ) {
	if ( '' === trim( $content ) || ! function_exists( 'rentnest_core_block_flat_id' ) || ! function_exists( 'rentnest_core_get' ) ) {
		return $content;
	}

	$flat = rentnest_core_block_flat_id( $instance );
	if ( ! $flat ) {
		return $content;
	}

	// Same order as the block: featured image first (unless turned off), then the gallery field.
	$ids = array_filter( array_map( 'absint', explode( ',', (string) rentnest_core_get( $flat, 'gallery' ) ) ) );
	if ( ( $block['attrs']['includeFeatured'] ?? true ) && has_post_thumbnail( $flat ) ) {
		array_unshift( $ids, (int) get_post_thumbnail_id( $flat ) );
	}

	$items = [];
	foreach ( array_values( array_unique( $ids ) ) as $id ) {
		$full = wp_get_attachment_image_src( $id, 'full' );
		if ( ! $full ) {
			continue;
		}
		$thumb   = wp_get_attachment_image_src( $id, 'thumbnail' );
		$items[] = [
			'src'     => $full[0],
			'srcset'  => (string) wp_get_attachment_image_srcset( $id, 'full' ),
			'w'       => (int) $full[1],
			'h'       => (int) $full[2],
			'alt'     => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
			'caption' => (string) wp_get_attachment_caption( $id ),
			'thumb'   => $thumb ? $thumb[0] : $full[0],
		];
	}
	if ( ! $items ) {
		return $content;
	}

	$html = new WP_HTML_Tag_Processor( $content );
	if ( ! $html->next_tag( [ 'class_name' => 'fr-gallery' ] ) ) {
		return $content;
	}
	$html->set_attribute( 'data-fr-lightbox', (string) wp_json_encode( $items ) );
	while ( $html->next_tag( [ 'class_name' => 'fr-gallery__item' ] ) ) {
		$html->set_attribute( 'aria-haspopup', 'dialog' );
	}

	if ( ! is_admin() && ! wp_is_serving_rest_request() && ! wp_script_is( 'rentnest-lightbox' ) ) {
		wp_enqueue_script(
			'rentnest-lightbox',
			get_theme_file_uri( 'assets/build/js/lightbox.js' ),
			[],
			rentnest_asset_version( 'assets/build/js/lightbox.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
		$i18n = [
			'dialog'   => __( 'Photo gallery', 'rentnest' ),
			'close'    => __( 'Close gallery', 'rentnest' ),
			'previous' => __( 'Previous photo', 'rentnest' ),
			'next'     => __( 'Next photo', 'rentnest' ),
			'zoomIn'   => __( 'Zoom in', 'rentnest' ),
			'zoomOut'  => __( 'Zoom out', 'rentnest' ),
			'thumbs'   => __( 'All photos', 'rentnest' ),
			/* translators: %s: photo number */
			'photo'    => __( 'Photo %s', 'rentnest' ),
			/* translators: 1: current photo number, 2: total photos */
			'position' => __( 'Photo %1$s of %2$s', 'rentnest' ),
		];
		wp_add_inline_script( 'rentnest-lightbox', 'window.rentnestLightbox = ' . wp_json_encode( $i18n ) . ';', 'before' );
	}

	return $html->get_updated_html();
}
add_filter( 'render_block_flatrent/flat-gallery', 'rentnest_gallery_lightbox', 10, 3 );
