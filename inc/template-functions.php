<?php
/**
 * Utility helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build a cache-busting version string for a theme asset.
 */
function themegallery_asset_version( $relative_path ) {
	if ( ! ( defined( 'WP_DEBUG' ) && WP_DEBUG ) && ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ) {
		return THEMEGALLERY_VERSION;
	}

	static $versions = [];

	if ( isset( $versions[ $relative_path ] ) ) {
		return $versions[ $relative_path ];
	}

	$absolute_path = THEMEGALLERY_DIR . $relative_path;

	$versions[ $relative_path ] = file_exists( $absolute_path )
		? (string) filemtime( $absolute_path )
		: THEMEGALLERY_VERSION;

	return $versions[ $relative_path ];
}

/**
 * Whether the current request renders a catalog grid, live search or gallery.
 */
function themegallery_needs_catalog_script() {
	return is_home() || is_front_page() || is_archive() || is_search() || is_single() || is_404();
}

/**
 * Theme option defaults.
 */
function themegallery_defaults() {
	static $defaults = null;

	if ( null !== $defaults ) {
		return $defaults;
	}

	$home      = home_url( '/' );
	$catalog = home_url( '/#catalog' );
	$posts     = themegallery_fallback_url( 'posts' );

	$defaults = [
		'header_cta_text'          => __( 'Browse themes', 'themegallery' ),
		'header_cta_url'           => $catalog,
		'header_cta_icon'          => 'fa-solid fa-arrow-right',
		'header_archive_cta_text'  => __( 'Request a custom theme', 'themegallery' ),
		'header_archive_cta_url'   => $posts,
		'header_archive_cta_icon'  => 'fa-solid fa-pen-ruler',

		'hero_eyebrow'             => __( '18 themes · 4.8 average · updated weekly', 'themegallery' ),
		'hero_title'               => __( 'Themes for people who publish every day.', 'themegallery' ),
		'hero_text'                => __( 'Hand-built, lightweight and fully responsive. Every theme is tested for speed and accessibility before it ships, and edits happen in the block editor — no code required.', 'themegallery' ),
		'hero_cta1_text'           => __( 'Browse all themes', 'themegallery' ),
		'hero_cta1_url'            => '#catalog',
		'hero_cta1_icon'           => 'fa-solid fa-grip',
		'hero_cta2_text'           => __( 'Request a custom theme', 'themegallery' ),
		'hero_cta2_url'            => $posts,
		'hero_cta2_icon'           => 'fa-solid fa-pen-ruler',

		'hero_panel_title'         => __( 'Catalog status', 'themegallery' ),
		'stat1_label'              => __( 'Themes', 'themegallery' ),
		'stat1_value'              => '18',
		'stat2_label'              => __( 'Avg rating', 'themegallery' ),
		'stat2_value'              => '4.8',
		'stat3_label'              => __( 'Updated', 'themegallery' ),
		'stat3_value'              => __( 'Weekly', 'themegallery' ),
		'stat4_label'              => __( 'Support', 'themegallery' ),
		'stat4_value'              => __( 'Online', 'themegallery' ),

		'catalog_title'          => __( 'The catalog', 'themegallery' ),
		'catalog_filter_label'   => __( 'Filter by category', 'themegallery' ),
		'catalog_all_text'       => __( 'See all themes', 'themegallery' ),
		'catalog_all_url'        => $posts,

		'cta_eyebrow'              => __( 'Custom work', 'themegallery' ),
		'cta_title'                => __( 'Can’t find the right theme?', 'themegallery' ),
		'cta_text'                 => __( 'We build custom WordPress themes tailored to your brand. Tell us what you publish and how you sell, and you get a working design in four weeks.', 'themegallery' ),
		'cta_btn1_text'            => __( 'Request a custom theme', 'themegallery' ),
		'cta_btn1_url'             => $posts,
		'cta_btn1_icon'            => 'fa-solid fa-pen-ruler',
		'cta_btn2_text'            => __( 'Browse the catalog', 'themegallery' ),
		'cta_btn2_url'             => $catalog,
		'cta_btn2_icon'            => 'fa-solid fa-grip',

		'archive_stat1_label'      => __( 'Themes', 'themegallery' ),
		'archive_stat2_label'      => __( 'Avg rating', 'themegallery' ),
		'archive_other_title'      => __( 'Other categories', 'themegallery' ),
		'tag_related_title'        => __( 'Related tags', 'themegallery' ),
		'archive_empty_title'      => __( 'Nothing in that sub-category yet', 'themegallery' ),
		'archive_empty_text'       => __( 'Pick another sub-category, or browse every theme.', 'themegallery' ),

		'single_overview_title'    => __( 'Overview', 'themegallery' ),
		'single_features_title'    => __( 'Features', 'themegallery' ),
		'single_changelog_title'   => __( 'Changelog', 'themegallery' ),
		'single_related_title'     => __( 'You might also like', 'themegallery' ),
		'single_spec_version'      => __( 'Version', 'themegallery' ),
		'single_spec_updated'      => __( 'Last updated', 'themegallery' ),
		'single_spec_requires'     => __( 'Requires WP', 'themegallery' ),
		'single_spec_sales'        => __( 'Sales', 'themegallery' ),

		'search_title'             => __( 'Search themes', 'themegallery' ),
		'search_text'              => __( 'Search by name, category or feature. Results narrow as you type.', 'themegallery' ),
		'search_placeholder'       => __( 'Try “shop”, “portfolio” or “dark mode”', 'themegallery' ),
		'search_popular_label'     => __( 'Popular:', 'themegallery' ),
		'search_popular_terms'     => __( 'shop, blog, portfolio, gutenberg, dark mode', 'themegallery' ),
		'search_empty_text'        => __( 'Check the spelling, or try a broader word like “blog” or “shop”. If nothing here fits, we build custom themes to order.', 'themegallery' ),
		'search_empty_btn1_text'   => __( 'Browse all themes', 'themegallery' ),
		'search_empty_btn1_url'    => $catalog,
		'search_empty_btn2_text'   => __( 'Request a custom theme', 'themegallery' ),
		'search_empty_btn2_url'    => $posts,

		'e404_eyebrow'             => __( 'Error 404', 'themegallery' ),
		'e404_title'               => __( 'That page isn’t here.', 'themegallery' ),
		'e404_text'                => __( 'The link may be out of date, or the theme it pointed to has been retired. Search the catalog or start from the homepage.', 'themegallery' ),
		'e404_placeholder'         => __( 'Search the catalog', 'themegallery' ),
		'e404_link1_text'          => __( 'Homepage', 'themegallery' ),
		'e404_link1_url'           => $home,
		'e404_link1_icon'          => 'fa-solid fa-house',
		'e404_link2_text'          => __( 'All themes', 'themegallery' ),
		'e404_link2_url'           => $catalog,
		'e404_link2_icon'          => 'fa-solid fa-grip',
		'e404_link3_text'          => __( 'Blog themes', 'themegallery' ),
		'e404_link3_url'           => $posts,
		'e404_link3_icon'          => 'fa-solid fa-feather',
		'e404_link4_text'          => __( 'eCommerce themes', 'themegallery' ),
		'e404_link4_url'           => $posts,
		'e404_link4_icon'          => 'fa-solid fa-cart-shopping',
		'e404_link5_text'          => __( 'Contact support', 'themegallery' ),
		'e404_link5_url'           => $posts,
		'e404_link5_icon'          => 'fa-solid fa-envelope',
		'e404_popular_title'       => __( 'Popular right now', 'themegallery' ),
		'e404_popular_text'        => __( 'The three themes people buy most this month.', 'themegallery' ),

		'page_toc_title'           => __( 'On this page', 'themegallery' ),
		'page_help_title'          => __( 'Still unclear?', 'themegallery' ),
		'page_help_text'           => __( 'Ask before you buy. We answer licence questions within one working day.', 'themegallery' ),
		'page_help_cta_text'       => __( 'Contact support', 'themegallery' ),
		'page_help_cta_url'        => $posts,
		'page_help_cta_icon'       => 'fa-solid fa-envelope',

		'contact_form_title'       => __( 'Send a message', 'themegallery' ),
		'contact_form_note'        => __( 'Fields marked with an asterisk are required.', 'themegallery' ),
		'contact_form_reply'       => __( 'Typical reply: one working day.', 'themegallery' ),
		'contact_topics'           => __( 'Before I buy, Bug report, Licence question, Refund request, Custom theme brief', 'themegallery' ),
		'contact_recipient'        => (string) get_option( 'admin_email' ),
		'contact_success'          => __( 'Thanks — your message is on its way. We reply to the address you gave us.', 'themegallery' ),
		'contact_faster_title'     => __( 'Faster options', 'themegallery' ),
		'contact_faster1_term'     => __( 'Existing customers', 'themegallery' ),
		'contact_faster1_desc'     => __( 'Reply to your receipt email — it threads straight to your order.', 'themegallery' ),
		'contact_faster2_term'     => __( 'Licence questions', 'themegallery' ),
		'contact_faster2_desc'     => __( 'Most are answered on the licence page.', 'themegallery' ),
		'contact_faster3_term'     => __( 'Bug reports', 'themegallery' ),
		'contact_faster3_desc'     => __( 'Include the theme version and a link to the page. It usually halves the back-and-forth.', 'themegallery' ),
		'contact_hours_title'      => __( 'Support hours', 'themegallery' ),
		'contact_hours1_label'     => __( 'Monday–Thursday', 'themegallery' ),
		'contact_hours1_value'     => '09:00–18:00',
		'contact_hours1_warm'      => '',
		'contact_hours2_label'     => __( 'Friday', 'themegallery' ),
		'contact_hours2_value'     => '09:00–14:00',
		'contact_hours2_warm'      => '',
		'contact_hours3_label'     => __( 'Weekend', 'themegallery' ),
		'contact_hours3_value'     => __( 'Closed', 'themegallery' ),
		'contact_hours3_warm'      => '1',
		'contact_hours4_label'     => __( 'Timezone', 'themegallery' ),
		'contact_hours4_value'     => 'CET (UTC+1)',
		'contact_hours4_warm'      => '',
		'contact_hours_note'       => __( 'Messages sent outside hours are answered the next working morning.', 'themegallery' ),
		'contact_custom_title'     => __( 'Custom themes', 'themegallery' ),
		'contact_custom_text'      => __( 'Briefs start at $6,000 and take about four weeks. Choose “Custom theme brief” in the form and tell us what you publish.', 'themegallery' ),

		'footer_copyright'         => __( '© %year% %site%. All rights reserved.', 'themegallery' ),
	];

	return $defaults;
}

/**
 * Read a theme modification, falling back to the shared default.
 */
function themegallery_mod( $key ) {
	$defaults = themegallery_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return (string) get_theme_mod( 'themegallery_' . $key, $default );
}

/**
 * Resolve a Customizer link setting to a usable URL.
 */
function themegallery_mod_url( $key, $fallback = 'posts' ) {
	$url = trim( themegallery_mod( $key ) );

	if ( '' !== $url ) {
		return $url;
	}

	return themegallery_fallback_url( $fallback );
}

/**
 * Resolve a link fallback keyword to a URL.
 */
function themegallery_fallback_url( $fallback = 'posts' ) {
	switch ( $fallback ) {
		case 'home':
			return home_url( '/' );

		case 'search':
			return themegallery_search_url();

		case 'posts':
		default:
			$posts_page = (int) get_option( 'page_for_posts' );

			return $posts_page ? (string) get_permalink( $posts_page ) : home_url( '/' );
	}
}

/**
 * Split a comma-separated Customizer setting into trimmed values.
 */
function themegallery_mod_list( $key ) {
	$parts = explode( ',', themegallery_mod( $key ) );
	$parts = array_map( 'trim', $parts );

	return array_values( array_filter( $parts, 'strlen' ) );
}

/**
 * Sanitize a Font Awesome class string.
 */
function themegallery_sanitize_icon_class( $classes ) {
	$tokens = preg_split( '/\s+/', (string) $classes, -1, PREG_SPLIT_NO_EMPTY );

	if ( ! $tokens ) {
		return '';
	}

	$safe = [];

	foreach ( $tokens as $token ) {
		$token = sanitize_html_class( $token );

		if ( '' !== $token && 0 === strpos( $token, 'fa' ) ) {
			$safe[] = $token;
		}
	}

	return implode( ' ', array_unique( $safe ) );
}

/**
 * Read a single post meta value.
 */
function themegallery_meta( $key, $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$value = get_post_meta( $post_id, '_themegallery_' . $key, true );

	return is_scalar( $value ) ? (string) $value : '';
}

/**
 * The excerpt of a post, computed once per request.
 */
function themegallery_excerpt( $post_id = null ) {
	static $memo = [];

	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	if ( ! isset( $memo[ $post_id ] ) ) {
		$memo[ $post_id ] = (string) get_the_excerpt( $post_id );
	}

	return $memo[ $post_id ];
}

/**
 * Read a repeater meta group.
 */
function themegallery_repeater( $key, $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return [];
	}

	$rows = get_post_meta( $post_id, '_themegallery_' . $key, true );

	return is_array( $rows ) ? array_values( $rows ) : [];
}

/**
 * Build the gallery item list for a single post.
 */
function themegallery_gallery_items( $post_id = null ) {
	$items = [];

	foreach ( themegallery_repeater( 'gallery', $post_id ) as $row ) {
		$attachment_id = isset( $row['id'] ) ? (int) $row['id'] : 0;

		if ( ! $attachment_id || 'attachment' !== get_post_type( $attachment_id ) ) {
			continue;
		}

		$full  = wp_get_attachment_image_url( $attachment_id, 'themegallery-gallery' );
		$thumb = wp_get_attachment_image_url( $attachment_id, 'themegallery-thumb' );

		if ( ! $full || ! $thumb ) {
			continue;
		}

		$alt = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );

		if ( '' === $alt ) {
			$alt = (string) get_the_title( $attachment_id );
		}

		$items[] = [
			'full'  => $full,
			'thumb' => $thumb,
			'alt'   => $alt,
		];
	}

	return $items;
}

/**
 * Cache generation counter.
 */
function themegallery_cache_generation() {
	return (int) get_option( 'themegallery_cache_generation', 1 );
}

/**
 * Bump the cache generation, invalidating every theme transient at once.
 */
function themegallery_flush_caches() {
	update_option( 'themegallery_cache_generation', themegallery_cache_generation() + 1, true );

	themegallery_purge_stale_transients();
}

/**
 * Flush the caches for a post save or deletion.
 */
function themegallery_flush_caches_on_save( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	$post_id = (int) $post_id;

	if ( ! $post_id || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	themegallery_flush_caches();
}

/**
 * Queue the removal of transient rows left behind by a generation bump.
 */
function themegallery_purge_stale_transients() {
	static $queued = false;

	if ( $queued || wp_using_ext_object_cache() ) {
		return;
	}

	$queued = true;

	add_action( 'shutdown', 'themegallery_purge_stale_transients_now', 100 );
}

/**
 * How many transient rows one sweep will remove.
 */
define( 'THEMEGALLERY_PURGE_LIMIT', 500 );

/**
 * Delete the theme's unreachable transient rows.
 */
function themegallery_purge_stale_transients_now() {
	global $wpdb;

	$names = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT option_name FROM {$wpdb->options}
			 WHERE option_name LIKE %s OR option_name LIKE %s
			 LIMIT %d",
			$wpdb->esc_like( '_transient_themegallery_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_themegallery_' ) . '%',
			THEMEGALLERY_PURGE_LIMIT
		)
	);

	if ( ! $names ) {
		return;
	}

	$current = (string) themegallery_cache_generation();
	$stale   = [];

	foreach ( $names as $name ) {
		$key = preg_replace( '/^_transient_(timeout_)?/', '', (string) $name );

		$parts = explode( '_', $key, 4 );

		if ( count( $parts ) < 3 || 'contact' === $parts[1] ) {
			continue;
		}

		if ( ctype_digit( $parts[2] ) && $parts[2] !== $current ) {
			$stale[] = $name;
		}
	}

	if ( ! $stale ) {
		return;
	}

	$placeholders = implode( ', ', array_fill( 0, count( $stale ), '%s' ) );

	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name IN ( {$placeholders} )",
			$stale
		)
	);
}

/**
 * Build a namespaced transient key for the current cache generation.
 */
function themegallery_cache_key( $name, $suffix = '' ) {
	return 'themegallery_' . $name . '_' . themegallery_cache_generation() . ( '' !== $suffix ? '_' . $suffix : '' );
}

/**
 * Related posts drawn from the current post's categories.
 */
function themegallery_get_related_posts( $post_id = null, $count = 3 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$count   = max( 1, (int) $count );

	if ( ! $post_id ) {
		return [];
	}

	$key    = themegallery_cache_key( 'related', $post_id . '_' . $count );
	$cached = get_transient( $key );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	$category_ids = wp_get_post_categories( $post_id );
	$args         = [
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'posts_per_page'         => $count,
		'post__not_in'           => [ $post_id ],
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
		'fields'                 => 'ids',
	];

	if ( $category_ids ) {
		$args['category__in'] = $category_ids;
	}

	$related = ( new WP_Query( $args ) )->posts;

	if ( count( $related ) < $count ) {
		$filler = ( new WP_Query(
			[
				'post_type'              => 'post',
				'post_status'            => 'publish',
				'posts_per_page'         => $count - count( $related ),
				'post__not_in'           => array_merge( [ $post_id ], $related ),
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
				'fields'                 => 'ids',
			]
		) )->posts;

		$related = array_merge( $related, $filler );
	}

	$related = array_map( 'intval', $related );

	set_transient( $key, $related, 12 * HOUR_IN_SECONDS );

	return $related;
}

/**
 * Average rating across the published posts in a term.
 */
function themegallery_get_term_average_rating( $term_id, $taxonomy = 'category' ) {
	$term_id = (int) $term_id;

	if ( ! $term_id ) {
		return '';
	}

	$key    = themegallery_cache_key( 'avgrating', $taxonomy . '_' . $term_id );
	$cached = get_transient( $key );

	if ( false !== $cached ) {
		return (string) $cached;
	}

	$post_ids = ( new WP_Query(
		[
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'posts_per_page'         => 200,
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'fields'                 => 'ids',
			'tax_query'              => [
				[
					'taxonomy' => $taxonomy,
					'field'    => 'term_id',
					'terms'    => $term_id,
				],
			],
		]
	) )->posts;

	if ( $post_ids ) {
		update_meta_cache( 'post', $post_ids );
	}

	$ratings = [];

	foreach ( $post_ids as $post_id ) {
		$rating = (float) themegallery_meta( 'rating', $post_id );

		if ( $rating > 0 ) {
			$ratings[] = $rating;
		}
	}

	$average = $ratings ? number_format_i18n( array_sum( $ratings ) / count( $ratings ), 1 ) : '';

	set_transient( $key, $average, 12 * HOUR_IN_SECONDS );

	return (string) $average;
}

/**
 * Number of distinct categories represented by the posts in a tag.
 */
function themegallery_get_tag_category_count( $term_id ) {
	$term_id = (int) $term_id;

	if ( ! $term_id ) {
		return 0;
	}

	$key    = themegallery_cache_key( 'tagcats', (string) $term_id );
	$cached = get_transient( $key );

	if ( false !== $cached ) {
		return (int) $cached;
	}

	$post_ids = ( new WP_Query(
		[
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'posts_per_page'         => 200,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'fields'                 => 'ids',
			'tag_id'                 => $term_id,
		]
	) )->posts;

	$categories = [];

	if ( $post_ids ) {
		$terms = wp_get_object_terms(
			$post_ids,
			'category',
			[
				'fields' => 'ids',
			]
		);

		$categories = is_wp_error( $terms ) ? [] : $terms;
	}

	$count = count( array_unique( $categories ) );

	set_transient( $key, $count, 12 * HOUR_IN_SECONDS );

	return $count;
}

/**
 * Terms that populate a filter pill bar.
 */
function themegallery_get_filter_terms( $taxonomy = 'category', $parent = 0, $limit = 6 ) {
	$key    = themegallery_cache_key( 'filterterms', $taxonomy . '_' . (int) $parent . '_' . (int) $limit );
	$cached = get_transient( $key );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	$terms = get_terms(
		[
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
			'parent'     => (int) $parent,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => (int) $limit,
		]
	);

	$terms = is_wp_error( $terms ) ? [] : $terms;

	set_transient( $key, $terms, 12 * HOUR_IN_SECONDS );

	return $terms;
}

/**
 * Sibling terms for the "Other categories" and "Related tags" rows.
 */
function themegallery_get_sibling_terms( $taxonomy, $exclude = 0, $limit = 8 ) {
	$key    = themegallery_cache_key( 'siblingterms', $taxonomy . '_' . (int) $exclude . '_' . (int) $limit );
	$cached = get_transient( $key );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	$terms = get_terms(
		[
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
			'exclude'    => (int) $exclude ? [ (int) $exclude ] : [],
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => (int) $limit,
		]
	);

	$terms = is_wp_error( $terms ) ? [] : $terms;

	set_transient( $key, $terms, 12 * HOUR_IN_SECONDS );

	return $terms;
}

/**
 * The best-selling published entries.
 */
function themegallery_get_popular_posts( $count = 3 ) {
	$count = max( 1, (int) $count );

	$key    = themegallery_cache_key( 'popular', (string) $count );
	$cached = get_transient( $key );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	$post_ids = ( new WP_Query(
		[
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'posts_per_page'         => $count,
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'fields'                 => 'ids',
			'meta_key'               => '_themegallery_sales',
			'orderby'                => [
				'meta_value_num' => 'DESC',
				'date'           => 'DESC',
			],
		]
	) )->posts;

	$post_ids = array_map( 'intval', $post_ids );

	set_transient( $key, $post_ids, 12 * HOUR_IN_SECONDS );

	return $post_ids;
}

/**
 * Titles of the published catalog entries, for the contact form's picker.
 */
function themegallery_get_entry_titles( $limit = 100 ) {
	$limit = max( 1, (int) $limit );

	$key    = themegallery_cache_key( 'entrytitles', (string) $limit );
	$cached = get_transient( $key );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	$entries = get_posts(
		[
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'numberposts'            => $limit,
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'suppress_filters'       => false,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		]
	);

	$titles = [];

	foreach ( $entries as $entry ) {
		$title = (string) get_the_title( $entry );

		if ( '' !== $title ) {
			$titles[] = $title;
		}
	}

	set_transient( $key, $titles, 12 * HOUR_IN_SECONDS );

	return $titles;
}

/**
 * The term slugs a catalog card carries in its data-cat attribute.
 */
function themegallery_get_card_filter_slugs( $post_id = null, $taxonomy = 'category' ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$terms   = get_the_terms( $post_id, $taxonomy );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}

	return implode( ' ', wp_list_pluck( $terms, 'slug' ) );
}

/**
 * The taxonomy the filter pills and card data-cat attributes use in this view.
 */
function themegallery_filter_taxonomy() {
	if ( is_tag() || is_category() || is_home() || is_front_page() || is_search() ) {
		return 'category';
	}

	return 'post_tag';
}

/**
 * The URL of the search landing page.
 */
function themegallery_search_url() {
	return get_option( 'permalink_structure' )
		? home_url( '/search/' )
		: home_url( '/?s=' );
}

/**
 * The URL for a category narrowed by a tag.
 */
function themegallery_category_tag_url( $category_url, $tag_slug ) {
	if ( '' === $tag_slug ) {
		return $category_url;
	}

	if ( ! get_option( 'permalink_structure' ) ) {
		return add_query_arg( 'tag', $tag_slug, $category_url );
	}

	return trailingslashit( $category_url ) . 'tag/' . $tag_slug . '/';
}

/**
 * Build the model for the catalog filter bar.
 */
function themegallery_get_filter_links( $context = 'home', $limit = 5 ) {
	$taxonomy = themegallery_filter_taxonomy();
	$queried  = get_queried_object();
	$is_term  = $queried instanceof WP_Term;

	$terms    = [];
	$all_url  = home_url( '/' );
	$all_term = 0;

	if ( 'category' === $context && $is_term ) {
		$children = themegallery_get_filter_terms( $taxonomy, $queried->term_id, $limit );

		if ( $children ) {
			$terms   = $children;
			$all_url = (string) get_term_link( $queried );
		} else {
			$terms    = themegallery_get_filter_terms( $taxonomy, (int) $queried->parent, $limit );
			$all_term = (int) $queried->term_id;

			if ( $queried->parent ) {
				$parent_term = get_term( (int) $queried->parent, $taxonomy );
				$all_url     = $parent_term instanceof WP_Term ? (string) get_term_link( $parent_term ) : home_url( '/' );
			}
		}
	} else {
		$terms = themegallery_get_filter_terms( $taxonomy, 0, $limit );

		if ( 'tag' === $context && $is_term ) {
			$all_url = (string) get_term_link( $queried );
		} elseif ( 'archive' === $context ) {
			$all_url = remove_query_arg( 'tag', (string) get_pagenum_link( 1 ) );
		}
	}

	if ( ! $terms ) {
		return [];
	}

	$carry_tag = ( 'tag' === $context && $is_term ) ? $queried->slug : '';

	$active_tag = 'archive' === $context ? (string) get_query_var( 'tag' ) : '';

	$links   = [];
	$matched = false;

	foreach ( $terms as $term ) {
		$url = get_term_link( $term );

		if ( is_wp_error( $url ) ) {
			continue;
		}

		if ( '' !== $carry_tag ) {
			$url = themegallery_category_tag_url( (string) $url, $carry_tag );
		}

		$current = ( $all_term && $all_term === (int) $term->term_id )
			|| ( '' !== $active_tag && $active_tag === $term->slug );

		if ( $current ) {
			$matched = true;
		}

		$links[] = [
			'label'   => $term->name,
			'url'     => (string) $url,
			'current' => $current,
			'icon'    => '',
		];
	}

	if ( ! $links ) {
		return [];
	}

	array_unshift(
		$links,
		[
			'label'   => 'tag' === $context ? __( 'All categories', 'themegallery' ) : __( 'All', 'themegallery' ),
			'url'     => $all_url,
			'current' => ! $matched,
			'icon'    => 'home' === $context ? 'fa-solid fa-asterisk' : '',
		]
	);

	return $links;
}

/**
 * Build the pagination model for a query.
 */
function themegallery_get_pagination_items( $query = null, $mid_size = 2, $end_size = 1 ) {
	global $wp_query;

	$query = $query instanceof WP_Query ? $query : $wp_query;
	$total = (int) $query->max_num_pages;

	if ( $total < 2 ) {
		return [];
	}

	$current = (int) $query->get( 'paged' );

	if ( ! $current ) {
		$current = (int) $query->get( 'page' );
	}

	$current  = max( 1, min( $total, $current ? $current : 1 ) );
	$mid_size = max( 0, (int) $mid_size );
	$end_size = max( 1, (int) $end_size );

	$numbers = [];

	for ( $page = 1; $page <= $total; $page++ ) {
		$in_start  = $page <= $end_size;
		$in_end    = $page > $total - $end_size;
		$in_middle = $page >= $current - $mid_size && $page <= $current + $mid_size;

		if ( $in_start || $in_end || $in_middle ) {
			$numbers[] = $page;
		}
	}

	$items = [
		[
			'type'     => 'prev',
			'number'   => max( 1, $current - 1 ),
			'url'      => $current > 1 ? (string) get_pagenum_link( $current - 1 ) : '',
			'current'  => false,
			'disabled' => 1 === $current,
		],
	];

	$previous_number = 0;

	foreach ( $numbers as $number ) {
		if ( $previous_number && $number - $previous_number > 1 ) {
			$items[] = [
				'type'     => 'dots',
				'number'   => 0,
				'url'      => '',
				'current'  => false,
				'disabled' => true,
			];
		}

		$items[] = [
			'type'     => 'page',
			'number'   => $number,
			'url'      => (string) get_pagenum_link( $number ),
			'current'  => $number === $current,
			'disabled' => false,
		];

		$previous_number = $number;
	}

	$items[] = [
		'type'     => 'next',
		'number'   => min( $total, $current + 1 ),
		'url'      => $current < $total ? (string) get_pagenum_link( $current + 1 ) : '',
		'current'  => false,
		'disabled' => $current === $total,
	];

	return $items;
}

/**
 * Parse an HTML fragment for h2 headings, adding ids where they are missing.
 */
function themegallery_parse_headings( $html ) {
	$result = [
		'html'     => $html,
		'headings' => [],
	];

	if ( '' === trim( (string) $html ) || ! class_exists( 'DOMDocument' ) ) {
		return $result;
	}

	$document = new DOMDocument();
	$previous = libxml_use_internal_errors( true );

	$loaded = $document->loadHTML(
		'<?xml encoding="UTF-8">' . $html,
		LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
	);

	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	if ( ! $loaded ) {
		return $result;
	}

	$headings = $document->getElementsByTagName( 'h2' );
	$used     = [];
	$changed  = false;

	foreach ( $headings as $heading ) {
		$text = trim( (string) $heading->textContent );

		if ( '' === $text ) {
			continue;
		}

		$id = $heading->getAttribute( 'id' );

		if ( '' === $id ) {
			$id = sanitize_title( $text );

			if ( '' === $id ) {
				continue;
			}

			$candidate = $id;
			$suffix    = 2;

			while ( isset( $used[ $candidate ] ) ) {
				$candidate = $id . '-' . $suffix;
				$suffix++;
			}

			$id = $candidate;

			$heading->setAttribute( 'id', $id );
			$changed = true;
		}

		$used[ $id ] = true;

		$result['headings'][] = [
			'id'   => $id,
			'text' => $text,
		];
	}

	if ( $changed ) {
		$updated = $document->saveHTML();

		if ( is_string( $updated ) ) {
			$result['html'] = trim( str_replace( '<?xml encoding="UTF-8">', '', $updated ) );
		}
	}

	return $result;
}

/**
 * Give every h2 in post content an id so the table of contents can link to it.
 */
function themegallery_add_heading_ids( $content ) {
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( doing_filter( 'get_the_excerpt' ) ) {
		return $content;
	}

	$parsed = themegallery_parse_headings( $content );

	themegallery_heading_memo( (int) get_the_ID(), $parsed['headings'] );

	return $parsed['html'];
}

/**
 * Read or record the parsed headings of a post for this request.
 */
function themegallery_heading_memo( $post_id, $headings = null ) {
	static $memo = [];

	$post_id = (int) $post_id;

	if ( ! $post_id ) {
		return null;
	}

	if ( null !== $headings ) {
		$memo[ $post_id ] = $headings;
	}

	return isset( $memo[ $post_id ] ) ? $memo[ $post_id ] : null;
}

/**
 * The h2 headings of a post, for the "On this page" navigation.
 */
function themegallery_get_content_headings( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return [];
	}

	$memoized = themegallery_heading_memo( $post_id );

	if ( null !== $memoized ) {
		return $memoized;
	}

	$key    = themegallery_cache_key( 'headings', (string) $post_id );
	$cached = get_transient( $key );

	if ( is_array( $cached ) ) {
		themegallery_heading_memo( $post_id, $cached );

		return $cached;
	}

	$raw = (string) get_post_field( 'post_content', $post_id );

	remove_filter( 'the_content', 'themegallery_add_heading_ids', 12 );

	$rendered = apply_filters( 'the_content', $raw );

	add_filter( 'the_content', 'themegallery_add_heading_ids', 12 );

	$parsed = themegallery_parse_headings( $rendered );

	set_transient( $key, $parsed['headings'], 12 * HOUR_IN_SECONDS );

	themegallery_heading_memo( $post_id, $parsed['headings'] );

	return $parsed['headings'];
}

/**
 * Build the breadcrumb trail for the current view.
 */
function themegallery_get_breadcrumb_items() {
	$items = [
		[
			'label'   => __( 'Home', 'themegallery' ),
			'url'     => home_url( '/' ),
			'current' => false,
		],
	];

	$posts_page_id = (int) get_option( 'page_for_posts' );

	if ( $posts_page_id && ! is_page( $posts_page_id ) ) {
		$items[] = [
			'label'   => (string) get_the_title( $posts_page_id ),
			'url'     => (string) get_permalink( $posts_page_id ),
			'current' => false,
		];
	}

	if ( is_singular( 'post' ) ) {
		$categories = get_the_category();

		if ( $categories ) {
			$primary = $categories[0];

			$items[] = [
				'label'   => $primary->name,
				'url'     => (string) get_category_link( $primary->term_id ),
				'current' => false,
			];
		}

		$items[] = [
			'label'   => (string) get_the_title(),
			'url'     => '',
			'current' => true,
		];

		return $items;
	}

	if ( is_page() ) {
		$ancestors = array_reverse( (array) get_post_ancestors( get_the_ID() ) );

		foreach ( $ancestors as $ancestor_id ) {
			$items[] = [
				'label'   => (string) get_the_title( $ancestor_id ),
				'url'     => (string) get_permalink( $ancestor_id ),
				'current' => false,
			];
		}

		$items[] = [
			'label'   => (string) get_the_title(),
			'url'     => '',
			'current' => true,
		];

		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			foreach ( array_reverse( (array) get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, $term->taxonomy );

				if ( $ancestor instanceof WP_Term ) {
					$items[] = [
						'label'   => $ancestor->name,
						'url'     => (string) get_term_link( $ancestor ),
						'current' => false,
					];
				}
			}

			$items[] = [
				'label'   => $term->name,
				'url'     => '',
				'current' => true,
			];
		}

		return $items;
	}

	if ( is_search() ) {
		$items[] = [
			'label'   => __( 'Search results', 'themegallery' ),
			'url'     => '',
			'current' => true,
		];

		return $items;
	}

	if ( is_404() ) {
		$items[] = [
			'label'   => __( 'Not found', 'themegallery' ),
			'url'     => '',
			'current' => true,
		];

		return $items;
	}

	if ( is_archive() ) {
		$items[] = [
			'label'   => wp_strip_all_tags( get_the_archive_title() ),
			'url'     => '',
			'current' => true,
		];
	}

	return $items;
}

/**
 * Excerpt length in words.
 */
function themegallery_excerpt_length() {
	return 22;
}

/**
 * Excerpt ellipsis.
 */
function themegallery_excerpt_more() {
	return '…';
}
