<?php
/**
 * Post meta boxes for catalog entries.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta box nonce action.
 */
define( 'THEMEGALLERY_META_NONCE_ACTION', 'themegallery_save_meta' );

/**
 * Meta box nonce field name.
 */
define( 'THEMEGALLERY_META_NONCE_NAME', 'themegallery_meta_nonce' );

/**
 * The single-value meta fields, with their sanitize callbacks.
 */
function themegallery_meta_fields() {
	return [
		'price'          => [
			'label'    => __( 'Price', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Shown on cards and in the purchase panel, e.g. $59.', 'themegallery' ),
		],
		'price_old'      => [
			'label'    => __( 'Previous price', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Struck through beside the price. Leave blank to hide.', 'themegallery' ),
		],
		'price_note'     => [
			'label'    => __( 'Price note', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Small pink line under the price, e.g. Launch price, ends 31 August.', 'themegallery' ),
		],
		'purchase_label' => [
			'label'    => __( 'Purchase button text', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Defaults to “Purchase theme” when blank.', 'themegallery' ),
		],
		'purchase_url'   => [
			'label'    => __( 'Purchase button URL', 'themegallery' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
			'help'     => __( 'The button is hidden when this is empty.', 'themegallery' ),
		],
		'preview_label'  => [
			'label'    => __( 'Live preview button text', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Defaults to “Live preview” when blank.', 'themegallery' ),
		],
		'preview_url'    => [
			'label'    => __( 'Live preview button URL', 'themegallery' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
			'help'     => __( 'Used by the card button and the purchase panel.', 'themegallery' ),
		],
		'version'        => [
			'label'    => __( 'Version', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Spec table row, e.g. 2.1.0.', 'themegallery' ),
		],
		'updated'        => [
			'label'    => __( 'Last updated', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Spec table row, e.g. 2 Aug 2026.', 'themegallery' ),
		],
		'requires_wp'    => [
			'label'    => __( 'Requires WP', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Spec table row, e.g. 6.4+.', 'themegallery' ),
		],
		'sales'          => [
			'label'    => __( 'Sales', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Spec table row and the rating line, e.g. 1204.', 'themegallery' ),
		],
		'rating'         => [
			'label'    => __( 'Rating', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Shown beside the star, e.g. 4.9.', 'themegallery' ),
		],
		'keywords'       => [
			'label'    => __( 'Search keywords', 'themegallery' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
			'help'     => __( 'Extra words the on-page search filter matches against. Space separated.', 'themegallery' ),
		],
	];
}

/**
 * The available card badges.
 */
function themegallery_badge_choices() {
	return [
		''        => __( 'No badge', 'themegallery' ),
		'new'     => __( 'New', 'themegallery' ),
		'popular' => __( 'Popular', 'themegallery' ),
	];
}

/**
 * The repeater groups, with their per-row column definitions.
 */
function themegallery_repeater_groups() {
	return [
		'checklist' => [
			'label'       => __( 'Purchase checklist', 'themegallery' ),
			'description' => __( 'The ticked lines in the purchase panel.', 'themegallery' ),
			'columns'     => [
				'text' => [
					'label'    => __( 'Line', 'themegallery' ),
					'type'     => 'text',
					'sanitize' => 'sanitize_text_field',
				],
			],
		],
		'features'  => [
			'label'       => __( 'Feature boxes', 'themegallery' ),
			'description' => __( 'The two-column feature grid. Icons use Font Awesome classes.', 'themegallery' ),
			'columns'     => [
				'icon'  => [
					'label'    => __( 'Icon classes', 'themegallery' ),
					'type'     => 'icon',
					'sanitize' => 'themegallery_sanitize_icon_class',
				],
				'title' => [
					'label'    => __( 'Title', 'themegallery' ),
					'type'     => 'text',
					'sanitize' => 'sanitize_text_field',
				],
				'text'  => [
					'label'    => __( 'Description', 'themegallery' ),
					'type'     => 'textarea',
					'sanitize' => 'sanitize_textarea_field',
				],
			],
		],
		'changelog' => [
			'label'       => __( 'Changelog', 'themegallery' ),
			'description' => __( 'Newest release first. The first row is marked with the cyan dot.', 'themegallery' ),
			'columns'     => [
				'version' => [
					'label'    => __( 'Version', 'themegallery' ),
					'type'     => 'text',
					'sanitize' => 'sanitize_text_field',
				],
				'date'    => [
					'label'    => __( 'Date', 'themegallery' ),
					'type'     => 'text',
					'sanitize' => 'sanitize_text_field',
				],
				'text'    => [
					'label'    => __( 'Notes', 'themegallery' ),
					'type'     => 'textarea',
					'sanitize' => 'sanitize_textarea_field',
				],
			],
		],
		'gallery'   => [
			'label'       => __( 'Gallery thumbnails', 'themegallery' ),
			'description' => __( 'Shots below the main image. The featured image is the main shot.', 'themegallery' ),
			'columns'     => [
				'id' => [
					'label'    => __( 'Image', 'themegallery' ),
					'type'     => 'image',
					'sanitize' => 'absint',
				],
			],
		],
	];
}

/**
 * Register the Theme Details meta box on the post edit screen.
 */
function themegallery_register_meta_boxes() {
	add_meta_box(
		'themegallery-details',
		esc_html__( 'Theme Details', 'themegallery' ),
		'themegallery_render_meta_box',
		'post',
		'normal',
		'high'
	);
}

/**
 * Render the Theme Details meta box.
 */
function themegallery_render_meta_box( $post ) {
	wp_nonce_field( THEMEGALLERY_META_NONCE_ACTION, THEMEGALLERY_META_NONCE_NAME );

	echo '<table class="form-table" role="presentation"><tbody>';

	$badge = themegallery_meta( 'badge', $post->ID );

	echo '<tr>';
	printf(
		'<th scope="row"><label for="themegallery-badge">%s</label></th>',
		esc_html__( 'Card badge', 'themegallery' )
	);
	echo '<td><select id="themegallery-badge" name="themegallery_badge">';

	foreach ( themegallery_badge_choices() as $value => $label ) {
		printf(
			'<option value="%1$s"%2$s>%3$s</option>',
			esc_attr( $value ),
			selected( $badge, $value, false ),
			esc_html( $label )
		);
	}

	echo '</select>';
	printf(
		'<p class="description">%s</p>',
		esc_html__( 'The corner chip on the card image.', 'themegallery' )
	);
	echo '</td></tr>';

	foreach ( themegallery_meta_fields() as $key => $field ) {
		$value = themegallery_meta( $key, $post->ID );

		echo '<tr>';
		printf(
			'<th scope="row"><label for="themegallery-%1$s">%2$s</label></th>',
			esc_attr( $key ),
			esc_html( $field['label'] )
		);
		printf(
			'<td><input type="%1$s" id="themegallery-%2$s" name="themegallery_%2$s" value="%3$s" class="regular-text" /><p class="description">%4$s</p></td>',
			'url' === $field['type'] ? 'url' : 'text',
			esc_attr( $key ),
			esc_attr( $value ),
			esc_html( $field['help'] )
		);
		echo '</tr>';
	}

	echo '</tbody></table>';

	foreach ( themegallery_repeater_groups() as $group_key => $group ) {
		themegallery_render_repeater( $group_key, $group, $post->ID );
	}
}

/**
 * Render one repeater group, including its hidden row template.
 */
function themegallery_render_repeater( $group_key, $group, $post_id ) {
	$rows = themegallery_repeater( $group_key, $post_id );

	printf(
		'<div class="themegallery-repeater" data-repeater="%1$s"><h2 class="title">%2$s</h2><p class="description">%3$s</p>',
		esc_attr( $group_key ),
		esc_html( $group['label'] ),
		esc_html( $group['description'] )
	);

	echo '<div data-repeater-rows>';

	foreach ( $rows as $index => $row ) {
		themegallery_render_repeater_row( $group_key, $group['columns'], (string) $index, $row );
	}

	echo '</div>';

	printf(
		'<p><button type="button" class="button button-secondary" data-repeater-add>%s</button></p>',
		esc_html__( '+ Add row', 'themegallery' )
	);

	echo '<template data-repeater-template>';
	themegallery_render_repeater_row( $group_key, $group['columns'], '__INDEX__', [] );
	echo '</template>';

	echo '</div>';
}

/**
 * Render a single repeater row.
 */
function themegallery_render_repeater_row( $group_key, $columns, $index, $row ) {
	echo '<div class="themegallery-repeater-row postbox" data-repeater-row>';
	echo '<div class="themegallery-repeater-fields">';

	foreach ( $columns as $column_key => $column ) {
		$value = isset( $row[ $column_key ] ) ? (string) $row[ $column_key ] : '';
		$name  = sprintf( 'themegallery_%1$s[%2$s][%3$s]', $group_key, $index, $column_key );
		$id    = sprintf( 'themegallery-%1$s-%2$s-%3$s', $group_key, $index, $column_key );

		echo '<div class="themegallery-repeater-field">';
		printf(
			'<label for="%1$s"><strong>%2$s</strong></label><br />',
			esc_attr( $id ),
			esc_html( $column['label'] )
		);

		switch ( $column['type'] ) {
			case 'textarea':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="3" class="widefat">%3$s</textarea>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_textarea( $value )
				);
				break;

			case 'image':
				$preview = $value ? wp_get_attachment_image( (int) $value, 'thumbnail' ) : '';

				printf(
					'<input type="hidden" id="%1$s" name="%2$s" value="%3$s" data-repeater-image-id />',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value )
				);
				echo '<span class="themegallery-repeater-preview" data-repeater-image-preview>';
				echo $preview ? wp_kses_post( $preview ) : '<em>' . esc_html__( 'No image selected', 'themegallery' ) . '</em>';
				echo '</span>';
				printf(
					'<button type="button" class="button" data-repeater-image-select>%s</button>',
					esc_html__( 'Choose image', 'themegallery' )
				);
				break;

			case 'icon':
				printf(
					'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="widefat code" placeholder="fa-solid fa-bolt" />',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value )
				);
				break;

			case 'text':
			default:
				printf(
					'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="widefat" />',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value )
				);
				break;
		}

		echo '</div>';
	}

	echo '<div class="themegallery-repeater-actions">';
	printf(
		'<button type="button" class="button" data-repeater-move="up" aria-label="%s">↑</button> ',
		esc_attr__( 'Move row up', 'themegallery' )
	);
	printf(
		'<button type="button" class="button" data-repeater-move="down" aria-label="%s">↓</button> ',
		esc_attr__( 'Move row down', 'themegallery' )
	);
	printf(
		'<button type="button" class="button button-link-delete" data-repeater-remove>%s</button>',
		esc_html__( 'Remove', 'themegallery' )
	);
	echo '</div>';

	echo '</div></div>';
}

/**
 * Save the Theme Details meta box.
 */
function themegallery_save_meta_boxes( $post_id, $post ) {
	if ( ! isset( $_POST[ THEMEGALLERY_META_NONCE_NAME ] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST[ THEMEGALLERY_META_NONCE_NAME ] ) );

	if ( ! wp_verify_nonce( $nonce, THEMEGALLERY_META_NONCE_ACTION ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$badge   = isset( $_POST['themegallery_badge'] ) ? sanitize_key( wp_unslash( $_POST['themegallery_badge'] ) ) : '';
	$choices = themegallery_badge_choices();

	if ( isset( $choices[ $badge ] ) && '' !== $badge ) {
		update_post_meta( $post_id, '_themegallery_badge', $badge );
	} else {
		delete_post_meta( $post_id, '_themegallery_badge' );
	}

	foreach ( themegallery_meta_fields() as $key => $field ) {
		$input = isset( $_POST[ 'themegallery_' . $key ] )
			? wp_unslash( $_POST[ 'themegallery_' . $key ] )
			: '';

		$value = call_user_func( $field['sanitize'], $input );

		if ( '' === $value ) {
			delete_post_meta( $post_id, '_themegallery_' . $key );

			continue;
		}

		update_post_meta( $post_id, '_themegallery_' . $key, $value );
	}

	foreach ( themegallery_repeater_groups() as $group_key => $group ) {
		$submitted = isset( $_POST[ 'themegallery_' . $group_key ] ) && is_array( $_POST[ 'themegallery_' . $group_key ] )
			? wp_unslash( $_POST[ 'themegallery_' . $group_key ] )
			: [];

		$rows = themegallery_sanitize_repeater( $submitted, $group['columns'] );

		if ( ! $rows ) {
			delete_post_meta( $post_id, '_themegallery_' . $group_key );

			continue;
		}

		update_post_meta( $post_id, '_themegallery_' . $group_key, $rows );
	}
}

/**
 * Sanitize a submitted repeater group.
 */
function themegallery_sanitize_repeater( $submitted, $columns ) {
	$clean = [];

	foreach ( (array) $submitted as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$values   = [];
		$has_data = false;

		foreach ( $columns as $column_key => $column ) {
			$raw   = isset( $row[ $column_key ] ) ? $row[ $column_key ] : '';
			$value = is_scalar( $raw ) ? call_user_func( $column['sanitize'], $raw ) : '';
			$value = is_int( $value ) ? (string) $value : (string) $value;

			if ( '' !== $value && '0' !== $value ) {
				$has_data = true;
			}

			$values[ $column_key ] = $value;
		}

		if ( $has_data ) {
			$clean[] = $values;
		}
	}

	return $clean;
}
