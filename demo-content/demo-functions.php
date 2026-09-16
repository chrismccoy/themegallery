<?php
/**
 * Demo content importer: shared routines.
 */

defined( 'ABSPATH' ) || exit;

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/nav-menu.php';

require_once __DIR__ . '/demo-data.php';

/**
 * Option key holding every id this importer created.
 */
if ( ! defined( 'THEMEGALLERY_DEMO_OPTION' ) ) {
	define( 'THEMEGALLERY_DEMO_OPTION', 'themegallery_demo_content' );
}

/**
 * Palette used when drawing placeholder images, matching tailwind.config.js.
 */
if ( ! defined( 'THEMEGALLERY_DEMO_PALETTE' ) ) {
	define(
		'THEMEGALLERY_DEMO_PALETTE',
		[
			'surface' => [ 9, 9, 11 ],
			'panel'   => [ 24, 24, 27 ],
			'subtle'  => [ 39, 39, 42 ],
			'bright'  => [ 250, 250, 250 ],
			'pop'     => [ 34, 211, 238 ],
			'warm'    => [ 244, 114, 182 ],
		]
	);
}

/**
 * Write a line to the console.
 */
function themegallery_demo_log( $message, $level = 'info' ) {
	themegallery_demo_log_buffer( [ 'message' => $message, 'level' => $level ] );

	if ( defined( 'WP_CLI' ) && WP_CLI && class_exists( 'WP_CLI' ) ) {
		if ( 'success' === $level ) {
			WP_CLI::success( $message );
		} elseif ( 'warning' === $level ) {
			WP_CLI::warning( $message );
		} else {
			WP_CLI::log( $message );
		}

		return;
	}

	if ( ! is_admin() ) {
		echo esc_html( $message ) . "\n";
	}
}

/**
 * Collect log lines so the admin screen can display them after a run.
 */
function themegallery_demo_log_buffer( $entry = null ) {
	static $lines = [];

	if ( null !== $entry ) {
		$lines[] = $entry;
	}

	return $lines;
}

/**
 * Every line logged during this request.
 */
function themegallery_demo_get_log() {
	return themegallery_demo_log_buffer();
}

/**
 * Draw a placeholder image and add it to the media library.
 */
function themegallery_demo_create_image( $label, $accent, $width, $height, $alt ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}

	$image = imagecreatetruecolor( $width, $height );

	$panel  = imagecolorallocate( $image, ...THEMEGALLERY_DEMO_PALETTE['panel'] );
	$border = imagecolorallocate( $image, ...THEMEGALLERY_DEMO_PALETTE['subtle'] );

	imagefilledrectangle( $image, 0, 0, $width, $height, $panel );

	for ( $y = 0; $y < $height; $y += 2 ) {
		imageline( $image, 0, $y, $width, $y, $border );
	}

	imagerectangle( $image, 0, 0, $width - 1, $height - 1, $border );

	$font        = 5;
	$label       = strtoupper( $label );
	$text_width  = imagefontwidth( $font ) * strlen( $label );
	$text_height = imagefontheight( $font );

	$strip = imagecreatetruecolor( $text_width, $text_height );

	imagealphablending( $strip, false );
	imagesavealpha( $strip, true );
	imagefilledrectangle( $strip, 0, 0, $text_width, $text_height, imagecolorallocatealpha( $strip, 0, 0, 0, 127 ) );
	imagealphablending( $strip, true );

	$strip_ink = imagecolorallocate(
		$strip,
		...( isset( THEMEGALLERY_DEMO_PALETTE[ $accent ] ) ? THEMEGALLERY_DEMO_PALETTE[ $accent ] : THEMEGALLERY_DEMO_PALETTE['bright'] )
	);

	imagestring( $strip, $font, 0, 0, $label, $strip_ink );

	$scale         = min( ( $width * 0.7 ) / $text_width, ( $height * 0.25 ) / $text_height );
	$scaled_width  = (int) round( $text_width * $scale );
	$scaled_height = (int) round( $text_height * $scale );

	imagealphablending( $image, true );

	imagecopyresampled(
		$image,
		$strip,
		(int) round( ( $width - $scaled_width ) / 2 ),
		(int) round( ( $height - $scaled_height ) / 2 ),
		0,
		0,
		$scaled_width,
		$scaled_height,
		$text_width,
		$text_height
	);

	imagedestroy( $strip );

	$uploads  = wp_upload_dir();
	$filename = wp_unique_filename( $uploads['path'], sanitize_title( $label ) . '-' . $width . 'x' . $height . '.png' );
	$path     = trailingslashit( $uploads['path'] ) . $filename;

	imagepng( $image, $path );
	imagedestroy( $image );

	$attachment_id = wp_insert_attachment(
		[
			'post_mime_type' => 'image/png',
			'post_title'     => $alt,
			'post_status'    => 'inherit',
		],
		$path
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $path ) );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );

	return (int) $attachment_id;
}

/**
 * Create the demo categories and tags.
 */
function themegallery_demo_import_terms( &$created ) {
	$map = [];

	foreach ( themegallery_demo_categories() as $name => $category ) {
		$parent_id = themegallery_demo_ensure_term( $name, 'category', 0, $category['description'], $created );

		$map[ $name ] = $parent_id;

		foreach ( $category['children'] as $child_name => $child_description ) {
			$map[ $child_name ] = themegallery_demo_ensure_term( $child_name, 'category', $parent_id, $child_description, $created );
		}
	}

	foreach ( themegallery_demo_tags() as $name => $description ) {
		$map[ 'tag:' . $name ] = themegallery_demo_ensure_term( $name, 'post_tag', 0, $description, $created );
	}

	return $map;
}

/**
 * Create a term unless it already exists.
 */
function themegallery_demo_ensure_term( $name, $taxonomy, $parent, $description, &$created ) {
	$existing = get_term_by( 'name', $name, $taxonomy );

	if ( $existing instanceof WP_Term ) {
		wp_update_term( $existing->term_id, $taxonomy, [ 'description' => $description ] );

		return (int) $existing->term_id;
	}

	$result = wp_insert_term(
		$name,
		$taxonomy,
		[
			'parent'      => $parent,
			'description' => $description,
		]
	);

	if ( is_wp_error( $result ) ) {
		themegallery_demo_log( 'Could not create term: ' . $name . ' — ' . $result->get_error_message(), 'warning' );

		return 0;
	}

	$created['terms'][] = [ (int) $result['term_id'], $taxonomy ];

	return (int) $result['term_id'];
}

/**
 * Create the fifty catalog entries.
 */
function themegallery_demo_import_entries( $terms, $image_mode, &$created ) {
	$accents = [ 'bright', 'pop', 'warm' ];
	$count   = 0;

	foreach ( themegallery_demo_entries() as $index => $entry ) {
		$post_id = wp_insert_post(
			[
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $entry['name'],
				'post_name'    => sanitize_title( $entry['name'] ),
				'post_content' => $entry['content'],
				'post_excerpt' => $entry['blurb'],
				'post_date'    => get_date_from_gmt( $entry['published'] ),
				'post_date_gmt' => $entry['published'],
			],
			true
		);

		if ( is_wp_error( $post_id ) ) {
			themegallery_demo_log( 'Could not create entry: ' . $entry['name'] . ' — ' . $post_id->get_error_message(), 'warning' );

			continue;
		}

		$created['posts'][] = (int) $post_id;

		$category_ids = [];

		foreach ( array_merge( [ $entry['category'] ], $entry['subcategories'] ) as $category_name ) {
			if ( ! empty( $terms[ $category_name ] ) ) {
				$category_ids[] = (int) $terms[ $category_name ];
			}
		}

		if ( $category_ids ) {
			wp_set_post_categories( $post_id, $category_ids );
		}

		$tag_ids = [];

		foreach ( $entry['tags'] as $tag_name ) {
			if ( ! empty( $terms[ 'tag:' . $tag_name ] ) ) {
				$tag_ids[] = (int) $terms[ 'tag:' . $tag_name ];
			}
		}

		if ( $tag_ids ) {
			wp_set_post_terms( $post_id, $tag_ids, 'post_tag' );
		}

		foreach ( $entry['meta'] as $key => $value ) {
			if ( '' !== $value ) {
				update_post_meta( $post_id, '_themegallery_' . $key, $value );
			}
		}

		if ( '' !== $entry['badge'] ) {
			update_post_meta( $post_id, '_themegallery_badge', $entry['badge'] );
		}

		update_post_meta( $post_id, '_themegallery_checklist', $entry['checklist'] );
		update_post_meta( $post_id, '_themegallery_features', $entry['features'] );
		update_post_meta( $post_id, '_themegallery_changelog', $entry['changelog'] );

		if ( 'none' !== $image_mode ) {
			$shots   = 'full' === $image_mode ? [ 'Home', 'Post', 'Archive', 'Dark' ] : [ 'Home' ];
			$gallery = [];

			foreach ( $shots as $shot_index => $shot ) {
				$shot_id = themegallery_demo_create_image(
					'Home' === $shot ? $entry['name'] : $entry['name'] . ' ' . $shot,
					$accents[ ( $index + $shot_index ) % 3 ],
					1200,
					750,
					sprintf( '%s theme %s page preview', $entry['name'], strtolower( $shot ) )
				);

				if ( ! $shot_id ) {
					continue;
				}

				$created['posts'][] = $shot_id;
				$gallery[]          = [ 'id' => (string) $shot_id ];

				if ( 0 === $shot_index ) {
					set_post_thumbnail( $post_id, $shot_id );
				}
			}

			if ( 'full' === $image_mode && $gallery ) {
				update_post_meta( $post_id, '_themegallery_gallery', $gallery );
			}
		}

		$count++;
	}

	return $count;
}

/**
 * Create the supporting pages.
 */
function themegallery_demo_import_pages( &$created ) {
	$map = [];

	foreach ( themegallery_demo_pages() as $page ) {
		$page_id = wp_insert_post(
			[
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page['title'],
				'post_name'    => sanitize_title( $page['title'] ),
				'post_content' => $page['content'],
				'post_excerpt' => $page['excerpt'],
			],
			true
		);

		if ( is_wp_error( $page_id ) ) {
			themegallery_demo_log( 'Could not create page: ' . $page['title'] . ' — ' . $page_id->get_error_message(), 'warning' );

			continue;
		}

		if ( '' !== $page['template'] ) {
			update_post_meta( $page_id, '_wp_page_template', $page['template'] );
		}

		$created['posts'][] = (int) $page_id;
		$map[ $page['title'] ] = (int) $page_id;
	}

	return $map;
}

/**
 * Create the two menus and assign them to their theme locations.
 */
function themegallery_demo_import_menus( $terms, $pages, &$created ) {
	$locations = get_theme_mod( 'nav_menu_locations', [] );

	foreach ( themegallery_demo_menus() as $location => $menu ) {
		$name = 'ThemeGallery ' . $menu['name'];

		if ( wp_get_nav_menu_object( $name ) ) {
			wp_delete_nav_menu( $name );
		}

		$menu_id = wp_create_nav_menu( $name );

		if ( is_wp_error( $menu_id ) ) {
			themegallery_demo_log( 'Could not create menu: ' . $name . ' — ' . $menu_id->get_error_message(), 'warning' );

			continue;
		}

		$created['menus'][] = (int) $menu_id;

		foreach ( $menu['items'] as $position => $item ) {
			$args = [
				'menu-item-title'  => $item['title'],
				'menu-item-status' => 'publish',
				'menu-item-position' => $position + 1,
			];

			if ( 'page' === $item['type'] && ! empty( $pages[ $item['ref'] ] ) ) {
				$args['menu-item-type']      = 'post_type';
				$args['menu-item-object']    = 'page';
				$args['menu-item-object-id'] = (int) $pages[ $item['ref'] ];
			} elseif ( 'category' === $item['type'] && ! empty( $terms[ $item['ref'] ] ) ) {
				$args['menu-item-type']      = 'taxonomy';
				$args['menu-item-object']    = 'category';
				$args['menu-item-object-id'] = (int) $terms[ $item['ref'] ];
			} elseif ( 'tag' === $item['type'] && ! empty( $terms[ 'tag:' . $item['ref'] ] ) ) {
				$args['menu-item-type']      = 'taxonomy';
				$args['menu-item-object']    = 'post_tag';
				$args['menu-item-object-id'] = (int) $terms[ 'tag:' . $item['ref'] ];
			} elseif ( 'search' === $item['type'] ) {
				$args['menu-item-type'] = 'custom';
				$args['menu-item-url']  = themegallery_search_url();
			} else {
				$args['menu-item-type'] = 'custom';
				$args['menu-item-url']  = home_url( $item['ref'] );
			}

			$item_id = wp_update_nav_menu_item( $menu_id, 0, $args );

			if ( ! is_wp_error( $item_id ) && '' !== $item['icon'] ) {
				update_post_meta( $item_id, '_themegallery_menu_icon', $item['icon'] );
			}
		}

		$locations[ $location ] = (int) $menu_id;
	}

	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Write every Customizer value.
 */
function themegallery_demo_import_theme_mods( $context ) {
	$mods = themegallery_demo_theme_mods( $context );

	foreach ( $mods as $key => $value ) {
		set_theme_mod( 'themegallery_' . $key, $value );
	}

	return count( $mods );
}

/**
 * Delete everything a previous run created.
 */
function themegallery_demo_reset() {
	$record = get_option( THEMEGALLERY_DEMO_OPTION, [] );

	if ( ! is_array( $record ) || ! $record ) {
		return new WP_Error(
			'themegallery_demo_missing',
			__( 'No demo content is recorded, so there is nothing to remove.', 'themegallery' )
		);
	}

	$posts = isset( $record['posts'] ) ? (array) $record['posts'] : [];
	$terms = isset( $record['terms'] ) ? (array) $record['terms'] : [];
	$menus = isset( $record['menus'] ) ? (array) $record['menus'] : [];

	foreach ( $posts as $post_id ) {
		wp_delete_post( (int) $post_id, true );
	}

	foreach ( $terms as $term ) {
		wp_delete_term( (int) $term[0], (string) $term[1] );
	}

	foreach ( $menus as $menu_id ) {
		wp_delete_nav_menu( (int) $menu_id );
	}

	foreach ( array_keys( themegallery_defaults() ) as $key ) {
		remove_theme_mod( 'themegallery_' . $key );
	}

	delete_option( THEMEGALLERY_DEMO_OPTION );
	themegallery_flush_caches();

	return [
		'posts' => count( $posts ),
		'terms' => count( $terms ),
		'menus' => count( $menus ),
	];
}


/**
 * The valid image modes.
 */
function themegallery_demo_modes() {
	return [ 'full', 'featured', 'none' ];
}

/**
 * Whether a previous import is still installed.
 */
function themegallery_demo_is_installed() {
	return (bool) get_option( THEMEGALLERY_DEMO_OPTION, false );
}

/**
 * Run the full import.
 */
function themegallery_demo_run( $mode = 'full' ) {
	if ( ! in_array( $mode, themegallery_demo_modes(), true ) ) {
		return new WP_Error(
			'themegallery_demo_bad_mode',
			__( 'Unknown import mode. Use full, featured or none.', 'themegallery' )
		);
	}

	if ( themegallery_demo_is_installed() ) {
		return new WP_Error(
			'themegallery_demo_installed',
			__( 'Demo content is already installed. Remove it first to import again.', 'themegallery' )
		);
	}

	if ( 'none' !== $mode ) {
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 0 );
		}

		wp_raise_memory_limit( 'image' );
	}

	$created = [
		'posts' => [],
		'terms' => [],
		'menus' => [],
	];

	themegallery_demo_log( __( 'Creating categories and tags…', 'themegallery' ) );
	$terms = themegallery_demo_import_terms( $created );

	themegallery_demo_log( __( 'Creating pages…', 'themegallery' ) );
	$pages = themegallery_demo_import_pages( $created );

	themegallery_demo_log( __( 'Creating catalog entries…', 'themegallery' ) );
	$entries = themegallery_demo_import_entries( $terms, $mode, $created );

	themegallery_demo_log( __( 'Creating menus…', 'themegallery' ) );
	themegallery_demo_import_menus( $terms, $pages, $created );

	themegallery_demo_log( __( 'Writing Customizer values…', 'themegallery' ) );
	$mods = themegallery_demo_import_theme_mods(
		[
			'contact_page'  => isset( $pages['Contact'] ) ? $pages['Contact'] : 0,
			'licence_page'  => isset( $pages['Licence and support'] ) ? $pages['Licence and support'] : 0,
			'blog_category' => isset( $terms['Blog'] ) ? $terms['Blog'] : 0,
			'shop_category' => isset( $terms['eCommerce'] ) ? $terms['eCommerce'] : 0,
		]
	);

	update_option( THEMEGALLERY_DEMO_OPTION, $created, false );
	themegallery_flush_caches();

	$images = 0;

	foreach ( $created['posts'] as $post_id ) {
		if ( 'attachment' === get_post_type( $post_id ) ) {
			$images++;
		}
	}

	return [
		'entries' => $entries,
		'terms'   => count( $created['terms'] ),
		'pages'   => count( $pages ),
		'menus'   => count( $created['menus'] ),
		'images'  => $images,
		'mods'    => $mods,
	];
}
