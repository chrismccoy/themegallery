<?php
/**
 * Front-end and admin asset registration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Font Awesome release loaded from the CDN.
 */
define( 'THEMEGALLERY_FONTAWESOME_VERSION', '6.5.1' );

/**
 * Host serving the icon font.
 */
define( 'THEMEGALLERY_FONTAWESOME_HOST', 'https://cdnjs.cloudflare.com' );

/**
 * Open the connection to the icon font host early.
 */
function themegallery_resource_hints( $hints, $relation ) {
	if ( 'preconnect' === $relation && wp_style_is( 'themegallery-fontawesome', 'enqueued' ) ) {
		$hints[] = [
			'href'        => THEMEGALLERY_FONTAWESOME_HOST,
			'crossorigin' => 'anonymous',
		];
	}

	return $hints;
}

/**
 * Widen the set of images WordPress is allowed to load
 */
function themegallery_loading_threshold( $threshold ) {
	if ( ! has_custom_logo() ) {
		return $threshold;
	}

	return (int) $threshold + 1;
}

/**
 * Enqueue front-end styles and scripts.
 */
function themegallery_enqueue_assets() {
	wp_enqueue_style(
		'themegallery-fontawesome',
		THEMEGALLERY_FONTAWESOME_HOST . '/ajax/libs/font-awesome/' . THEMEGALLERY_FONTAWESOME_VERSION . '/css/all.min.css',
		[],
		THEMEGALLERY_FONTAWESOME_VERSION
	);

	wp_enqueue_style(
		'themegallery-style',
		THEMEGALLERY_URI . '/assets/css/theme.css',
		[ 'themegallery-fontawesome' ],
		themegallery_asset_version( '/assets/css/theme.css' )
	);

	wp_enqueue_script(
		'themegallery-navigation',
		THEMEGALLERY_URI . '/assets/js/navigation.js',
		[],
		themegallery_asset_version( '/assets/js/navigation.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	if ( themegallery_needs_catalog_script() ) {
		wp_enqueue_script(
			'themegallery-catalog',
			THEMEGALLERY_URI . '/assets/js/catalog.js',
			[],
			themegallery_asset_version( '/assets/js/catalog.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
	}

	if ( is_page_template( 'template-pages/template-contact.php' ) ) {
		wp_enqueue_script(
			'themegallery-contact-form',
			THEMEGALLERY_URI . '/assets/js/contact-form.js',
			[],
			themegallery_asset_version( '/assets/js/contact-form.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'themegallery-contact-form',
			'themegalleryContact',
			[
				'endpoint' => esc_url_raw( rest_url( 'themegallery/v1/contact' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'strings'  => [
					'sending'  => esc_html__( 'Sending…', 'themegallery' ),
					'send'     => esc_html__( 'Send message', 'themegallery' ),
					'network'  => esc_html__( 'The message could not be sent. Check your connection and try again.', 'themegallery' ),
					'required' => esc_html__( 'This field is required.', 'themegallery' ),
				],
			]
		);
	}
}

/**
 * Enqueue admin assets for the post editor.
 */
function themegallery_enqueue_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen || 'post' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();

	wp_register_style( 'themegallery-admin', false, [], THEMEGALLERY_VERSION );
	wp_enqueue_style( 'themegallery-admin' );
	wp_add_inline_style(
		'themegallery-admin',
		'.themegallery-repeater-row{margin:0 0 8px;padding:12px}
		.themegallery-repeater-fields{display:flex;gap:12px;align-items:flex-start;flex-wrap:wrap}
		.themegallery-repeater-field{flex:1 1 200px}
		.themegallery-repeater-actions{flex:0 0 auto;padding-top:20px}
		.themegallery-repeater-preview img{max-width:80px;height:auto;display:block;margin:4px 0}
		.themegallery-repeater-preview{display:block;margin:4px 0}'
	);

	wp_enqueue_script(
		'themegallery-admin-repeater',
		THEMEGALLERY_URI . '/assets/js/admin-repeater.js',
		[ 'media-views' ],
		themegallery_asset_version( '/assets/js/admin-repeater.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_localize_script(
		'themegallery-admin-repeater',
		'themegalleryAdmin',
		[
			'strings' => [
				'mediaTitle'    => esc_html__( 'Select a gallery image', 'themegallery' ),
				'mediaButton'   => esc_html__( 'Use this image', 'themegallery' ),
				'confirmRemove' => esc_html__( 'Remove this row?', 'themegallery' ),
				'noImage'       => esc_html__( 'No image selected', 'themegallery' ),
			],
		]
	);
}
