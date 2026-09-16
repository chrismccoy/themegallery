<?php
/**
 * Theme setup: supports, menus, image sizes and editor integration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, navigation menus and image sizes.
 */
function themegallery_setup() {
	load_theme_textdomain( 'themegallery', THEMEGALLERY_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		]
	);

	add_theme_support(
		'custom-logo',
		[
			'height'               => 32,
			'width'                => 32,
			'flex-height'          => true,
			'flex-width'           => true,
			'header-text'          => [ 'site-title' ],
			'unlink-homepage-logo' => false,
		]
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );

	register_nav_menus(
		[
			'primary' => esc_html__( 'Primary Menu', 'themegallery' ),
			'footer'  => esc_html__( 'Footer Menu', 'themegallery' ),
		]
	);

	add_image_size( 'themegallery-card', 800, 600, true );

	add_image_size( 'themegallery-gallery', 1200, 750, true );

	add_image_size( 'themegallery-thumb', 300, 225, true );

	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'post', 'trackbacks' );
	remove_post_type_support( 'page', 'comments' );
	remove_post_type_support( 'page', 'trackbacks' );
}

/**
 * Register the rewrite rule behind category + tag filtering.
 */
function themegallery_register_rewrite_rules() {
	$base = trim( (string) get_option( 'category_base' ), '/' );

	if ( '' === $base ) {
		$base = 'category';
	}

	$base = preg_quote( $base, '#' );

	add_rewrite_rule(
		'^' . $base . '/(.+?)/tag/([^/]+)/?$',
		'index.php?category_name=$matches[1]&tag=$matches[2]',
		'top'
	);

	add_rewrite_rule(
		'^' . $base . '/(.+?)/tag/([^/]+)/page/([0-9]{1,})/?$',
		'index.php?category_name=$matches[1]&tag=$matches[2]&paged=$matches[3]',
		'top'
	);

	add_rewrite_rule( '^search/?$', 'index.php?themegallery_search=1', 'top' );
	add_rewrite_rule( '^search/page/([0-9]{1,})/?$', 'index.php?themegallery_search=1&paged=$matches[1]', 'top' );
}

/**
 * Register the query var behind the /search/ landing page.
 */
function themegallery_register_query_vars( $vars ) {
	$vars[] = 'themegallery_search';

	return $vars;
}

/**
 * Treat the /search/ landing page as a search with no term.
 */
function themegallery_flag_search_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ! $query->get( 'themegallery_search' ) ) {
		return;
	}

	$query->set( 's', '' );

	$query->is_search   = true;
	$query->is_home     = false;
	$query->is_page     = false;
	$query->is_singular = false;
	$query->is_archive  = false;
}

/**
 * Flush rewrite rules once per theme version.
 */
function themegallery_maybe_flush_rewrite_rules() {
	if ( get_option( 'themegallery_rewrite_version' ) === THEMEGALLERY_VERSION ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'themegallery_rewrite_version', THEMEGALLERY_VERSION, true );
}

/**
 * Send ?s= searches to their pretty permalink.
 */
function themegallery_redirect_search_to_permalink() {
	if ( is_admin() || ! is_search() || ! get_option( 'permalink_structure' ) ) {
		return;
	}

	if ( ! isset( $_GET['s'] ) ) {
		return;
	}

	$term = get_search_query( false );

	if ( '' === trim( (string) $term ) ) {
		return;
	}

	$destination = get_search_link( $term );

	$extra = $_GET;

	unset( $extra['s'] );

	if ( $extra ) {
		$destination = add_query_arg( array_map( 'sanitize_text_field', wp_unslash( $extra ) ), $destination );
	}

	wp_safe_redirect( $destination, 301 );

	exit;
}

/**
 * Force comment, ping and comment-feed features off.
 */
function themegallery_comments_closed() {
	return false;
}

/**
 * Register the custom image sizes with the media library size dropdown.
 */
function themegallery_selectable_image_sizes( $sizes ) {
	return array_merge(
		$sizes,
		[
			'themegallery-card'    => esc_html__( 'Catalog card (800×600)', 'themegallery' ),
			'themegallery-gallery' => esc_html__( 'Gallery main shot (1200×750)', 'themegallery' ),
			'themegallery-thumb'   => esc_html__( 'Gallery thumbnail (300×225)', 'themegallery' ),
		]
	);
}
