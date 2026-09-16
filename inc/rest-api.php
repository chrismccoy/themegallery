<?php
/**
 * REST endpoint and no-JavaScript fallback for the contact form.
 */

defined( 'ABSPATH' ) || exit;

/**
 * REST namespace for the theme's endpoints.
 */
define( 'THEMEGALLERY_REST_NAMESPACE', 'themegallery/v1' );

/**
 * Nonce action used by the no-JavaScript fallback form.
 */
define( 'THEMEGALLERY_CONTACT_NONCE_ACTION', 'themegallery_contact' );

/**
 * Register the contact endpoint.
 */
function themegallery_register_rest_routes() {
	register_rest_route(
		THEMEGALLERY_REST_NAMESPACE,
		'/contact',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'themegallery_rest_contact',
			'permission_callback' => 'themegallery_rest_contact_permission',
			'args'                => [
				'name'    => [
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'email'   => [
					'required'          => true,
					'type'              => 'string',
					'format'            => 'email',
					'sanitize_callback' => 'sanitize_email',
				],
				'topic'   => [
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'theme'   => [
					'required'          => false,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'order'   => [
					'required'          => false,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'message' => [
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_textarea_field',
				],
				'website' => [
					'required'          => false,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
			],
		]
	);
}

/**
 * Permission check for the contact endpoint.
 */
function themegallery_rest_contact_permission( $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );

	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error(
			'themegallery_invalid_nonce',
			__( 'Your session expired. Reload the page and try again.', 'themegallery' ),
			[ 'status' => 403 ]
		);
	}

	return true;
}

/**
 * Handle a contact submission arriving over REST.
 */
function themegallery_rest_contact( $request ) {
	$result = themegallery_process_contact(
		[
			'name'    => (string) $request->get_param( 'name' ),
			'email'   => (string) $request->get_param( 'email' ),
			'topic'   => (string) $request->get_param( 'topic' ),
			'theme'   => (string) $request->get_param( 'theme' ),
			'order'   => (string) $request->get_param( 'order' ),
			'message' => (string) $request->get_param( 'message' ),
			'website' => (string) $request->get_param( 'website' ),
		]
	);

	if ( ! $result['success'] ) {
		return new WP_Error(
			'themegallery_contact_failed',
			$result['message'],
			[
				'status' => $result['status'],
				'fields' => $result['fields'],
			]
		);
	}

	return new WP_REST_Response(
		[
			'success' => true,
			'message' => $result['message'],
		],
		200
	);
}

/**
 * Handle a contact submission posted without JavaScript.
 */
function themegallery_handle_contact_post() {
	$redirect = isset( $_POST['themegallery_redirect'] )
		? esc_url_raw( wp_unslash( $_POST['themegallery_redirect'] ) )
		: home_url( '/' );

	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );

	if ( ! isset( $_POST['themegallery_contact_nonce'] ) ) {
		wp_safe_redirect( add_query_arg( 'themegallery_contact', 'nonce', $redirect ) );

		exit;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['themegallery_contact_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, THEMEGALLERY_CONTACT_NONCE_ACTION ) ) {
		wp_safe_redirect( add_query_arg( 'themegallery_contact', 'nonce', $redirect ) );

		exit;
	}

	$result = themegallery_process_contact(
		[
			'name'    => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'email'   => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
			'topic'   => isset( $_POST['topic'] ) ? sanitize_text_field( wp_unslash( $_POST['topic'] ) ) : '',
			'theme'   => isset( $_POST['theme'] ) ? sanitize_text_field( wp_unslash( $_POST['theme'] ) ) : '',
			'order'   => isset( $_POST['order'] ) ? sanitize_text_field( wp_unslash( $_POST['order'] ) ) : '',
			'message' => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
			'website' => isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '',
		]
	);

	$flag = $result['success'] ? 'sent' : 'error';

	wp_safe_redirect( add_query_arg( 'themegallery_contact', $flag, $redirect ) . '#form' );

	exit;
}

/**
 * Validate, throttle and mail a contact submission.
 */
function themegallery_process_contact( $data ) {
	$fields = [];

	if ( '' !== trim( $data['website'] ) ) {
		return [
			'success' => true,
			'message' => themegallery_mod( 'contact_success' ),
			'status'  => 200,
			'fields'  => [],
		];
	}

	if ( '' === trim( $data['name'] ) ) {
		$fields[] = 'name';
	}

	if ( '' === trim( $data['email'] ) || ! is_email( $data['email'] ) ) {
		$fields[] = 'email';
	}

	if ( '' === trim( $data['topic'] ) ) {
		$fields[] = 'topic';
	}

	if ( '' === trim( $data['message'] ) ) {
		$fields[] = 'message';
	}

	if ( $fields ) {
		return [
			'success' => false,
			'message' => __( 'Some required details are missing. Check the highlighted fields and send again.', 'themegallery' ),
			'status'  => 400,
			'fields'  => $fields,
		];
	}

	if ( themegallery_contact_is_throttled() ) {
		return [
			'success' => false,
			'message' => __( 'That message was sent a moment ago. Wait a minute before sending another.', 'themegallery' ),
			'status'  => 429,
			'fields'  => [],
		];
	}

	$recipient = themegallery_mod( 'contact_recipient' );
	$recipient = is_email( $recipient ) ? $recipient : (string) get_option( 'admin_email' );

	$subject = sprintf(
		__( '[%2$s] %1$s', 'themegallery' ),
		$data['topic'],
		get_bloginfo( 'name' )
	);

	$lines = [
		sprintf(
			__( 'Name: %s', 'themegallery' ),
			$data['name']
		),
		sprintf(
			__( 'Email: %s', 'themegallery' ),
			$data['email']
		),
		sprintf(
			__( 'Topic: %s', 'themegallery' ),
			$data['topic']
		),
	];

	if ( '' !== trim( $data['theme'] ) ) {
		$lines[] = sprintf(
			__( 'Theme: %s', 'themegallery' ),
			$data['theme']
		);
	}

	if ( '' !== trim( $data['order'] ) ) {
		$lines[] = sprintf(
			__( 'Order number: %s', 'themegallery' ),
			$data['order']
		);
	}

	$lines[] = '';
	$lines[] = $data['message'];

	$sent = wp_mail(
		$recipient,
		$subject,
		implode( "\n", $lines ),
		[ 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' ]
	);

	if ( ! $sent ) {
		return [
			'success' => false,
			'message' => __( 'The server could not send the message. Email us directly instead.', 'themegallery' ),
			'status'  => 500,
			'fields'  => [],
		];
	}

	themegallery_contact_mark_sent();

	return [
		'success' => true,
		'message' => themegallery_mod( 'contact_success' ),
		'status'  => 200,
		'fields'  => [],
	];
}

/**
 * Whether this sender already submitted within the throttle window.
 */
function themegallery_contact_is_throttled() {
	$key = themegallery_contact_throttle_key();

	return $key ? (bool) get_transient( $key ) : false;
}

/**
 * Start the throttle window for this sender.
 */
function themegallery_contact_mark_sent() {
	$key = themegallery_contact_throttle_key();

	if ( $key ) {
		set_transient( $key, 1, MINUTE_IN_SECONDS );
	}
}

/**
 * Transient key identifying the current sender.
 */
function themegallery_contact_throttle_key() {
	if ( empty( $_SERVER['REMOTE_ADDR'] ) ) {
		return '';
	}

	$address = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );

	return 'themegallery_contact_' . md5( $address );
}
