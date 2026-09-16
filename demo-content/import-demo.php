<?php
/**
 * Demo content importer: WP-CLI entry point.
 *
 * Run it with WP-CLI from the theme directory:
 *
 *     wp eval-file demo-content/import-demo.php            # full: 4 shots per entry
 *     wp eval-file demo-content/import-demo.php featured   # 1 shot per entry, no gallery
 *     wp eval-file demo-content/import-demo.php none       # skip image generation
 *     wp eval-file demo-content/import-demo.php reset      # delete everything it created
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/demo-functions.php';

$themegallery_demo_mode = isset( $args[0] ) ? strtolower( (string) $args[0] ) : 'full';

if ( 'reset' === $themegallery_demo_mode ) {
	$themegallery_demo_result = themegallery_demo_reset();

	if ( is_wp_error( $themegallery_demo_result ) ) {
		themegallery_demo_log( $themegallery_demo_result->get_error_message(), 'warning' );

		return;
	}

	themegallery_demo_log(
		sprintf(
			/* translators: 1: number of posts and attachments, 2: number of terms, 3: number of menus. */
			__( 'Removed %1$d posts and attachments, %2$d terms and %3$d menus, and cleared the Customizer values.', 'themegallery' ),
			$themegallery_demo_result['posts'],
			$themegallery_demo_result['terms'],
			$themegallery_demo_result['menus']
		),
		'success'
	);

	return;
}

$themegallery_demo_result = themegallery_demo_run( $themegallery_demo_mode );

if ( is_wp_error( $themegallery_demo_result ) ) {
	themegallery_demo_log( $themegallery_demo_result->get_error_message(), 'warning' );

	return;
}

themegallery_demo_log(
	sprintf(
		__( 'Imported %1$d catalog entries, %2$d terms, %3$d pages, %4$d menus, %5$d images and %6$d Customizer settings.', 'themegallery' ),
		$themegallery_demo_result['entries'],
		$themegallery_demo_result['terms'],
		$themegallery_demo_result['pages'],
		$themegallery_demo_result['menus'],
		$themegallery_demo_result['images'],
		$themegallery_demo_result['mods']
	),
	'success'
);

if ( 'none' !== $themegallery_demo_mode && ! function_exists( 'imagecreatetruecolor' ) ) {
	themegallery_demo_log(
		__( 'GD is not available, so no images were generated. Entries will render without featured images.', 'themegallery' ),
		'warning'
	);
}
