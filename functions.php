<?php
/**
 * Theme functions and definitions.
 */

defined( 'ABSPATH' ) || exit;

define( 'THEMEGALLERY_VERSION', wp_get_theme()->get( 'Version' ) );

define( 'THEMEGALLERY_DIR', get_template_directory() );

define( 'THEMEGALLERY_URI', get_template_directory_uri() );

if ( ! isset( $content_width ) ) {
	$content_width = 1280;
}

require THEMEGALLERY_DIR . '/inc/template-functions.php';
require THEMEGALLERY_DIR . '/inc/template-tags.php';
require THEMEGALLERY_DIR . '/inc/setup.php';
require THEMEGALLERY_DIR . '/inc/enqueue.php';
require THEMEGALLERY_DIR . '/inc/navigation.php';
require THEMEGALLERY_DIR . '/inc/meta-boxes.php';
require THEMEGALLERY_DIR . '/inc/customizer.php';
require THEMEGALLERY_DIR . '/inc/schema.php';
require THEMEGALLERY_DIR . '/inc/rest-api.php';
require THEMEGALLERY_DIR . '/inc/demo-importer.php';

// Theme setup.
add_action( 'after_setup_theme', 'themegallery_setup' );
add_filter( 'comments_open', 'themegallery_comments_closed', 20 );
add_filter( 'pings_open', 'themegallery_comments_closed', 20 );
add_filter( 'feed_links_show_comments_feed', 'themegallery_comments_closed', 20 );
add_filter( 'image_size_names_choose', 'themegallery_selectable_image_sizes' );

// Pretty URLs: category+tag filtering, and the /search/ landing page.
add_action( 'init', 'themegallery_register_rewrite_rules' );
add_action( 'admin_init', 'themegallery_maybe_flush_rewrite_rules' );
add_action( 'parse_query', 'themegallery_flag_search_query' );
add_action( 'template_redirect', 'themegallery_redirect_search_to_permalink' );
add_filter( 'query_vars', 'themegallery_register_query_vars' );

// Assets.
add_action( 'wp_enqueue_scripts', 'themegallery_enqueue_assets' );
add_action( 'admin_enqueue_scripts', 'themegallery_enqueue_admin_assets' );
add_filter( 'wp_resource_hints', 'themegallery_resource_hints', 10, 2 );
add_filter( 'wp_omit_loading_attr_threshold', 'themegallery_loading_threshold' );

// Navigation.
add_action( 'wp_nav_menu_item_custom_fields', 'themegallery_nav_menu_icon_field', 10, 2 );
add_action( 'wp_update_nav_menu_item', 'themegallery_nav_menu_icon_save', 10, 2 );

// Content filters.
add_filter( 'the_content', 'themegallery_add_heading_ids', 12 );
add_filter( 'excerpt_length', 'themegallery_excerpt_length' );
add_filter( 'excerpt_more', 'themegallery_excerpt_more' );

// Meta boxes.
add_action( 'add_meta_boxes', 'themegallery_register_meta_boxes' );
add_action( 'save_post_post', 'themegallery_save_meta_boxes', 10, 2 );

// Customizer.
add_action( 'customize_register', 'themegallery_customize_register' );

// Structured data.
add_action( 'wp_head', 'themegallery_render_schema', 20 );

// REST API and the no-JavaScript contact fallback.
add_action( 'rest_api_init', 'themegallery_register_rest_routes' );
add_action( 'admin_post_themegallery_contact', 'themegallery_handle_contact_post' );
add_action( 'admin_post_nopriv_themegallery_contact', 'themegallery_handle_contact_post' );

// Demo content importer.
add_action( 'admin_menu', 'themegallery_register_demo_page' );
add_action( 'admin_post_themegallery_demo', 'themegallery_handle_demo_submit' );

add_action( 'save_post', 'themegallery_flush_caches_on_save' );
add_action( 'deleted_post', 'themegallery_flush_caches_on_save' );
add_action( 'edited_term', 'themegallery_flush_caches' );
add_action( 'delete_term', 'themegallery_flush_caches' );
add_action( 'customize_save_after', 'themegallery_flush_caches' );
add_action( 'switch_theme', 'themegallery_flush_caches' );
