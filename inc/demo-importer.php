<?php
/**
 * Import Demo Content.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Capability required to import or remove demo content.
 */
define( 'THEMEGALLERY_DEMO_CAPABILITY', 'manage_options' );

/**
 * Whether the demo content files are present.
 */
function themegallery_demo_files_exist() {
	return file_exists( THEMEGALLERY_DIR . '/demo-content/demo-functions.php' );
}

/**
 * Load the shared import routines.
 */
function themegallery_demo_load() {
	if ( ! themegallery_demo_files_exist() ) {
		return false;
	}

	require_once THEMEGALLERY_DIR . '/demo-content/demo-functions.php';

	return true;
}

/**
 * Register the Appearance submenu page.
 */
function themegallery_register_demo_page() {
	if ( ! themegallery_demo_files_exist() ) {
		return;
	}

	add_theme_page(
		esc_html__( 'Import Demo Content', 'themegallery' ),
		esc_html__( 'Import Demo Content', 'themegallery' ),
		THEMEGALLERY_DEMO_CAPABILITY,
		'themegallery-demo',
		'themegallery_render_demo_page'
	);
}

/**
 * Handle an import or reset submission.
 */
function themegallery_handle_demo_submit() {
	if ( ! current_user_can( THEMEGALLERY_DEMO_CAPABILITY ) ) {
		wp_die( esc_html__( 'You do not have permission to import demo content.', 'themegallery' ), '', [ 'response' => 403 ] );
	}

	check_admin_referer( 'themegallery_demo' );

	$redirect = admin_url( 'themes.php?page=themegallery-demo' );

	if ( ! themegallery_demo_load() ) {
		wp_safe_redirect( add_query_arg( 'themegallery_demo_status', 'missing', $redirect ) );

		exit;
	}

	$action = isset( $_POST['themegallery_demo_action'] ) ? sanitize_key( wp_unslash( $_POST['themegallery_demo_action'] ) ) : '';

	if ( 'reset' === $action ) {
		if ( empty( $_POST['themegallery_demo_confirm'] ) ) {
			wp_safe_redirect( add_query_arg( 'themegallery_demo_status', 'unconfirmed', $redirect ) );

			exit;
		}

		$result = themegallery_demo_reset();
		$status = is_wp_error( $result ) ? 'reset_failed' : 'reset_done';
	} else {
		$mode   = isset( $_POST['themegallery_demo_mode'] ) ? sanitize_key( wp_unslash( $_POST['themegallery_demo_mode'] ) ) : 'full';
		$result = themegallery_demo_run( $mode );
		$status = is_wp_error( $result ) ? 'import_failed' : 'import_done';
	}

	$payload = is_wp_error( $result ) ? [ 'error' => $result->get_error_message() ] : $result;

	$warnings = [];

	foreach ( themegallery_demo_get_log() as $line ) {
		if ( 'warning' === $line['level'] ) {
			$warnings[] = $line['message'];
		}
	}

	if ( $warnings ) {
		$payload['warnings'] = $warnings;
	}

	set_transient(
		'themegallery_demo_result_' . get_current_user_id(),
		$payload,
		MINUTE_IN_SECONDS * 5
	);

	wp_safe_redirect( add_query_arg( 'themegallery_demo_status', $status, $redirect ) );

	exit;
}

/**
 * Render the Import Demo Content screen.
 */
function themegallery_render_demo_page() {
	if ( ! current_user_can( THEMEGALLERY_DEMO_CAPABILITY ) ) {
		return;
	}

	themegallery_demo_load();

	$installed = function_exists( 'themegallery_demo_is_installed' ) && themegallery_demo_is_installed();
	$has_gd    = function_exists( 'imagecreatetruecolor' );
	$status    = isset( $_GET['themegallery_demo_status'] ) ? sanitize_key( wp_unslash( $_GET['themegallery_demo_status'] ) ) : '';
	$result    = get_transient( 'themegallery_demo_result_' . get_current_user_id() );

	if ( $status && $result ) {
		delete_transient( 'themegallery_demo_result_' . get_current_user_id() );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Import Demo Content', 'themegallery' ); ?></h1>

		<?php themegallery_render_demo_notice( $status, is_array( $result ) ? $result : [] ); ?>

		<p>
			<?php
			esc_html_e(
				'Fills the site with fifty sample catalog entries so every part of the theme has something to render: the filterable grid, the detail layout with its gallery, feature boxes and changelog, and all of the Customizer copy.',
				'themegallery'
			);
			?>
		</p>

		<p>
			<?php
			esc_html_e(
				'Images are drawn on the server in the theme palette, so nothing is downloaded and the import works offline.',
				'themegallery'
			);
			?>
		</p>

		<?php if ( ! $has_gd ) : ?>
			<div class="notice notice-warning inline">
				<p>
					<?php
					esc_html_e(
						'The GD image library is not available on this server, so no images can be generated. The import will still run, and entries will render without featured images.',
						'themegallery'
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'What gets created', 'themegallery' ); ?></h2>

		<ul class="ul-disc">
			<li><?php esc_html_e( '50 posts across 5 categories and 10 tags, with every meta box field filled in', 'themegallery' ); ?></li>
			<li><?php esc_html_e( 'A checklist, four feature boxes and a three-release changelog on every entry', 'themegallery' ); ?></li>
			<li><?php esc_html_e( 'Two pages: a licence page with headings for the table of contents, and a contact page using the Contact template', 'themegallery' ); ?></li>
			<li><?php esc_html_e( 'Two menus, assigned to the Primary and Footer locations, with icons on the primary items', 'themegallery' ); ?></li>
			<li><?php esc_html_e( 'All 119 Customizer settings, with links pointing at the pages and categories just created', 'themegallery' ); ?></li>
		</ul>

		<?php if ( $installed ) : ?>

			<div class="notice notice-info inline">
				<p><?php esc_html_e( 'Demo content is currently installed. Remove it before importing again.', 'themegallery' ); ?></p>
			</div>

			<h2><?php esc_html_e( 'Remove demo content', 'themegallery' ); ?></h2>

			<p>
				<?php
				esc_html_e(
					'Deletes exactly what the import created — nothing you have added since — and clears the Customizer values back to their defaults.',
					'themegallery'
				);
				?>
			</p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'themegallery_demo' ); ?>
				<input type="hidden" name="action" value="themegallery_demo" />
				<input type="hidden" name="themegallery_demo_action" value="reset" />

				<p>
					<label for="themegallery-demo-confirm">
						<input type="checkbox" id="themegallery-demo-confirm" name="themegallery_demo_confirm" value="1" required />
						<?php esc_html_e( 'Yes, delete the imported demo content. This cannot be undone.', 'themegallery' ); ?>
					</label>
				</p>

				<?php submit_button( __( 'Remove demo content', 'themegallery' ), 'secondary' ); ?>
			</form>

		<?php else : ?>

			<h2><?php esc_html_e( 'Run the import', 'themegallery' ); ?></h2>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'themegallery_demo' ); ?>
				<input type="hidden" name="action" value="themegallery_demo" />
				<input type="hidden" name="themegallery_demo_action" value="import" />

				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Images', 'themegallery' ); ?></th>
							<td>
								<fieldset>
									<legend class="screen-reader-text"><?php esc_html_e( 'How many images to generate', 'themegallery' ); ?></legend>

									<label>
										<input type="radio" name="themegallery_demo_mode" value="full" checked="checked" />
										<strong><?php esc_html_e( 'Full', 'themegallery' ); ?></strong>
										—
										<?php esc_html_e( 'four shots per entry, filling the gallery thumbnail row. 200 images, and the slowest option.', 'themegallery' ); ?>
									</label>
									<br />

									<label>
										<input type="radio" name="themegallery_demo_mode" value="featured" />
										<strong><?php esc_html_e( 'Featured only', 'themegallery' ); ?></strong>
										—
										<?php esc_html_e( 'one shot per entry. The gallery repeater stays empty. 50 images.', 'themegallery' ); ?>
									</label>
									<br />

									<label>
										<input type="radio" name="themegallery_demo_mode" value="none" />
										<strong><?php esc_html_e( 'No images', 'themegallery' ); ?></strong>
										—
										<?php esc_html_e( 'fastest. Entries render with the empty panel treatment.', 'themegallery' ); ?>
									</label>
								</fieldset>
							</td>
						</tr>
					</tbody>
				</table>

				<p class="description">
					<?php
					esc_html_e(
						'A full import takes a couple of minutes on most servers. If the request times out, choose a lighter option or run it from the command line instead:',
						'themegallery'
					);
					?>
					<code>wp eval-file demo-content/import-demo.php</code>
				</p>

				<?php submit_button( __( 'Import demo content', 'themegallery' ) ); ?>
			</form>

		<?php endif; ?>
	</div>
	<?php
}

/**
 * Print the result notice for the last import or reset.
 */
function themegallery_render_demo_notice( $status, $result ) {
	if ( '' === $status ) {
		return;
	}

	if ( 'missing' === $status ) {
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html__( 'The demo-content directory is missing, so there is nothing to import.', 'themegallery' )
		);

		return;
	}

	if ( 'unconfirmed' === $status ) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'Tick the confirmation box before removing the demo content.', 'themegallery' )
		);

		return;
	}

	if ( ! empty( $result['warnings'] ) ) {
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Some items were skipped:', 'themegallery' ) . '</p><ul class="ul-disc">';

		foreach ( (array) $result['warnings'] as $warning ) {
			printf( '<li>%s</li>', esc_html( $warning ) );
		}

		echo '</ul></div>';
	}

	if ( 'import_failed' === $status || 'reset_failed' === $status ) {
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html( isset( $result['error'] ) ? $result['error'] : __( 'The operation could not be completed.', 'themegallery' ) )
		);

		return;
	}

	if ( 'reset_done' === $status ) {
		printf(
			'<div class="notice notice-success"><p>%s</p></div>',
			esc_html(
				sprintf(
					__( 'Removed %1$d posts and attachments, %2$d terms and %3$d menus, and cleared the Customizer values.', 'themegallery' ),
					isset( $result['posts'] ) ? (int) $result['posts'] : 0,
					isset( $result['terms'] ) ? (int) $result['terms'] : 0,
					isset( $result['menus'] ) ? (int) $result['menus'] : 0
				)
			)
		);

		return;
	}

	if ( 'import_done' === $status ) {
		printf(
			'<div class="notice notice-success"><p>%1$s</p><p><a href="%2$s">%3$s</a> &middot; <a href="%4$s">%5$s</a></p></div>',
			esc_html(
				sprintf(
					__( 'Imported %1$d catalog entries, %2$d terms, %3$d pages, %4$d menus, %5$d images and %6$d Customizer settings.', 'themegallery' ),
					isset( $result['entries'] ) ? (int) $result['entries'] : 0,
					isset( $result['terms'] ) ? (int) $result['terms'] : 0,
					isset( $result['pages'] ) ? (int) $result['pages'] : 0,
					isset( $result['menus'] ) ? (int) $result['menus'] : 0,
					isset( $result['images'] ) ? (int) $result['images'] : 0,
					isset( $result['mods'] ) ? (int) $result['mods'] : 0
				)
			),
			esc_url( home_url( '/' ) ),
			esc_html__( 'View the site', 'themegallery' ),
			esc_url( admin_url( 'customize.php' ) ),
			esc_html__( 'Open the Customizer', 'themegallery' )
		);
	}
}
