<?php
/**
 * Customizer registration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize callback map, keyed by field type.
 */
function themegallery_customizer_sanitizers() {
	return [
		'text'     => 'sanitize_text_field',
		'textarea' => 'wp_kses_post',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
		'icon'     => 'themegallery_sanitize_icon_class',
		'checkbox' => 'themegallery_sanitize_checkbox',
	];
}

/**
 * Sanitize a Customizer checkbox.
 */
function themegallery_sanitize_checkbox( $value ) {
	return ( '1' === (string) $value || true === $value ) ? '1' : '';
}

/**
 * Customizer structure: sections, and the fields inside each.
 */
function themegallery_customizer_config() {
	return [
		'header'       => [
			'title'       => __( 'Header', 'themegallery' ),
			'description' => __( 'The button at the right of the header. Archive views can use a different call to action.', 'themegallery' ),
			'fields'      => [
				'header_cta_text'         => [
					'label' => __( 'Button text', 'themegallery' ),
					'type'  => 'text',
				],
				'header_cta_url'          => [
					'label' => __( 'Button URL', 'themegallery' ),
					'type'  => 'url',
				],
				'header_cta_icon'         => [
					'label' => __( 'Button icon', 'themegallery' ),
					'type'  => 'icon',
				],
				'header_archive_cta_text' => [
					'label' => __( 'Archive button text', 'themegallery' ),
					'type'  => 'text',
				],
				'header_archive_cta_url'  => [
					'label' => __( 'Archive button URL', 'themegallery' ),
					'type'  => 'url',
				],
				'header_archive_cta_icon' => [
					'label' => __( 'Archive button icon', 'themegallery' ),
					'type'  => 'icon',
				],
			],
		],
		'hero'         => [
			'title'       => __( 'Home hero', 'themegallery' ),
			'description' => __( 'The opening block of the blog home, and the status panel beside it.', 'themegallery' ),
			'fields'      => [
				'hero_eyebrow'     => [
					'label' => __( 'Eyebrow line', 'themegallery' ),
					'type'  => 'text',
				],
				'hero_title'       => [
					'label' => __( 'Heading', 'themegallery' ),
					'type'  => 'text',
				],
				'hero_text'        => [
					'label' => __( 'Introduction', 'themegallery' ),
					'type'  => 'textarea',
				],
				'hero_cta1_text'   => [
					'label' => __( 'Primary button text', 'themegallery' ),
					'type'  => 'text',
				],
				'hero_cta1_url'    => [
					'label' => __( 'Primary button URL', 'themegallery' ),
					'type'  => 'url',
				],
				'hero_cta1_icon'   => [
					'label' => __( 'Primary button icon', 'themegallery' ),
					'type'  => 'icon',
				],
				'hero_cta2_text'   => [
					'label' => __( 'Secondary button text', 'themegallery' ),
					'type'  => 'text',
				],
				'hero_cta2_url'    => [
					'label' => __( 'Secondary button URL', 'themegallery' ),
					'type'  => 'url',
				],
				'hero_cta2_icon'   => [
					'label' => __( 'Secondary button icon', 'themegallery' ),
					'type'  => 'icon',
				],
				'hero_panel_title' => [
					'label' => __( 'Status panel title', 'themegallery' ),
					'type'  => 'text',
				],
				'stat1_label'      => [
					'label' => __( 'Stat 1 label', 'themegallery' ),
					'type'  => 'text',
				],
				'stat1_value'      => [
					'label' => __( 'Stat 1 value', 'themegallery' ),
					'type'  => 'text',
				],
				'stat2_label'      => [
					'label' => __( 'Stat 2 label', 'themegallery' ),
					'type'  => 'text',
				],
				'stat2_value'      => [
					'label' => __( 'Stat 2 value', 'themegallery' ),
					'type'  => 'text',
				],
				'stat3_label'      => [
					'label' => __( 'Stat 3 label', 'themegallery' ),
					'type'  => 'text',
				],
				'stat3_value'      => [
					'label' => __( 'Stat 3 value', 'themegallery' ),
					'type'  => 'text',
				],
				'stat4_label'      => [
					'label' => __( 'Stat 4 label', 'themegallery' ),
					'type'  => 'text',
				],
				'stat4_value'      => [
					'label' => __( 'Stat 4 value', 'themegallery' ),
					'type'  => 'text',
				],
			],
		],
		'catalog'    => [
			'title'       => __( 'Catalog grid', 'themegallery' ),
			'description' => __( 'The filterable grid on the blog home.', 'themegallery' ),
			'fields'      => [
				'catalog_title'        => [
					'label' => __( 'Section heading', 'themegallery' ),
					'type'  => 'text',
				],
				'catalog_filter_label' => [
					'label' => __( 'Filter group label', 'themegallery' ),
					'type'  => 'text',
				],
				'catalog_all_text'     => [
					'label' => __( '“See all” link text', 'themegallery' ),
					'type'  => 'text',
				],
				'catalog_all_url'      => [
					'label' => __( '“See all” link URL', 'themegallery' ),
					'type'  => 'url',
				],
			],
		],
		'cta'          => [
			'title'       => __( 'Call-to-action band', 'themegallery' ),
			'description' => __( 'The panelled band below the catalog on the blog home.', 'themegallery' ),
			'fields'      => [
				'cta_eyebrow'   => [
					'label' => __( 'Eyebrow line', 'themegallery' ),
					'type'  => 'text',
				],
				'cta_title'     => [
					'label' => __( 'Heading', 'themegallery' ),
					'type'  => 'text',
				],
				'cta_text'      => [
					'label' => __( 'Body copy', 'themegallery' ),
					'type'  => 'textarea',
				],
				'cta_btn1_text' => [
					'label' => __( 'Primary button text', 'themegallery' ),
					'type'  => 'text',
				],
				'cta_btn1_url'  => [
					'label' => __( 'Primary button URL', 'themegallery' ),
					'type'  => 'url',
				],
				'cta_btn1_icon' => [
					'label' => __( 'Primary button icon', 'themegallery' ),
					'type'  => 'icon',
				],
				'cta_btn2_text' => [
					'label' => __( 'Secondary button text', 'themegallery' ),
					'type'  => 'text',
				],
				'cta_btn2_url'  => [
					'label' => __( 'Secondary button URL', 'themegallery' ),
					'type'  => 'url',
				],
				'cta_btn2_icon' => [
					'label' => __( 'Secondary button icon', 'themegallery' ),
					'type'  => 'icon',
				],
			],
		],
		'archive'      => [
			'title'       => __( 'Archives', 'themegallery' ),
			'description' => __( 'Labels used on category, tag and date archive views.', 'themegallery' ),
			'fields'      => [
				'archive_stat1_label' => [
					'label' => __( 'Stat 1 label (count)', 'themegallery' ),
					'type'  => 'text',
				],
				'archive_stat2_label' => [
					'label' => __( 'Stat 2 label (rating)', 'themegallery' ),
					'type'  => 'text',
				],
				'archive_other_title' => [
					'label' => __( '“Other categories” heading', 'themegallery' ),
					'type'  => 'text',
				],
				'tag_related_title'   => [
					'label' => __( '“Related tags” heading', 'themegallery' ),
					'type'  => 'text',
				],
				'archive_empty_title' => [
					'label' => __( 'Empty state heading', 'themegallery' ),
					'type'  => 'text',
				],
				'archive_empty_text'  => [
					'label' => __( 'Empty state body', 'themegallery' ),
					'type'  => 'textarea',
				],
			],
		],
		'single'       => [
			'title'       => __( 'Single post', 'themegallery' ),
			'description' => __( 'Section headings and spec table labels on the detail view.', 'themegallery' ),
			'fields'      => [
				'single_overview_title'  => [
					'label' => __( 'Overview heading', 'themegallery' ),
					'type'  => 'text',
				],
				'single_features_title'  => [
					'label' => __( 'Features heading', 'themegallery' ),
					'type'  => 'text',
				],
				'single_changelog_title' => [
					'label' => __( 'Changelog heading', 'themegallery' ),
					'type'  => 'text',
				],
				'single_related_title'   => [
					'label' => __( 'Related posts heading', 'themegallery' ),
					'type'  => 'text',
				],
				'single_spec_version'    => [
					'label' => __( 'Spec label: version', 'themegallery' ),
					'type'  => 'text',
				],
				'single_spec_updated'    => [
					'label' => __( 'Spec label: last updated', 'themegallery' ),
					'type'  => 'text',
				],
				'single_spec_requires'   => [
					'label' => __( 'Spec label: requires', 'themegallery' ),
					'type'  => 'text',
				],
				'single_spec_sales'      => [
					'label' => __( 'Spec label: sales', 'themegallery' ),
					'type'  => 'text',
				],
			],
		],
		'search'       => [
			'title'       => __( 'Search results', 'themegallery' ),
			'description' => __( 'The search hero, the suggested terms and the no-results panel.', 'themegallery' ),
			'fields'      => [
				'search_title'           => [
					'label' => __( 'Heading', 'themegallery' ),
					'type'  => 'text',
				],
				'search_text'            => [
					'label' => __( 'Introduction', 'themegallery' ),
					'type'  => 'textarea',
				],
				'search_placeholder'     => [
					'label' => __( 'Field placeholder', 'themegallery' ),
					'type'  => 'text',
				],
				'search_popular_label'   => [
					'label' => __( 'Suggested terms label', 'themegallery' ),
					'type'  => 'text',
				],
				'search_popular_terms'   => [
					'label' => __( 'Suggested terms (comma separated)', 'themegallery' ),
					'type'  => 'text',
				],
				'search_empty_text'      => [
					'label' => __( 'No-results body', 'themegallery' ),
					'type'  => 'textarea',
				],
				'search_empty_btn1_text' => [
					'label' => __( 'No-results button 1 text', 'themegallery' ),
					'type'  => 'text',
				],
				'search_empty_btn1_url'  => [
					'label' => __( 'No-results button 1 URL', 'themegallery' ),
					'type'  => 'url',
				],
				'search_empty_btn2_text' => [
					'label' => __( 'No-results button 2 text', 'themegallery' ),
					'type'  => 'text',
				],
				'search_empty_btn2_url'  => [
					'label' => __( 'No-results button 2 URL', 'themegallery' ),
					'type'  => 'url',
				],
			],
		],
		'e404'         => [
			'title'       => __( '404 page', 'themegallery' ),
			'description' => __( 'The recovery band and its five shortcut links.', 'themegallery' ),
			'fields'      => [
				'e404_eyebrow'       => [
					'label' => __( 'Eyebrow line', 'themegallery' ),
					'type'  => 'text',
				],
				'e404_title'         => [
					'label' => __( 'Heading', 'themegallery' ),
					'type'  => 'text',
				],
				'e404_text'          => [
					'label' => __( 'Body copy', 'themegallery' ),
					'type'  => 'textarea',
				],
				'e404_placeholder'   => [
					'label' => __( 'Search field placeholder', 'themegallery' ),
					'type'  => 'text',
				],
				'e404_link1_text'    => [
					'label' => __( 'Link 1 text', 'themegallery' ),
					'type'  => 'text',
				],
				'e404_link1_url'     => [
					'label'    => __( 'Link 1 URL', 'themegallery' ),
					'type'     => 'url',
					'fallback' => 'home',
				],
				'e404_link1_icon'    => [
					'label' => __( 'Link 1 icon', 'themegallery' ),
					'type'  => 'icon',
				],
				'e404_link2_text'    => [
					'label' => __( 'Link 2 text', 'themegallery' ),
					'type'  => 'text',
				],
				'e404_link2_url'     => [
					'label' => __( 'Link 2 URL', 'themegallery' ),
					'type'  => 'url',
				],
				'e404_link2_icon'    => [
					'label' => __( 'Link 2 icon', 'themegallery' ),
					'type'  => 'icon',
				],
				'e404_link3_text'    => [
					'label' => __( 'Link 3 text', 'themegallery' ),
					'type'  => 'text',
				],
				'e404_link3_url'     => [
					'label' => __( 'Link 3 URL', 'themegallery' ),
					'type'  => 'url',
				],
				'e404_link3_icon'    => [
					'label' => __( 'Link 3 icon', 'themegallery' ),
					'type'  => 'icon',
				],
				'e404_link4_text'    => [
					'label' => __( 'Link 4 text', 'themegallery' ),
					'type'  => 'text',
				],
				'e404_link4_url'     => [
					'label' => __( 'Link 4 URL', 'themegallery' ),
					'type'  => 'url',
				],
				'e404_link4_icon'    => [
					'label' => __( 'Link 4 icon', 'themegallery' ),
					'type'  => 'icon',
				],
				'e404_link5_text'    => [
					'label' => __( 'Link 5 text', 'themegallery' ),
					'type'  => 'text',
				],
				'e404_link5_url'     => [
					'label' => __( 'Link 5 URL', 'themegallery' ),
					'type'  => 'url',
				],
				'e404_link5_icon'    => [
					'label' => __( 'Link 5 icon', 'themegallery' ),
					'type'  => 'icon',
				],
				'e404_popular_title' => [
					'label' => __( 'Popular section heading', 'themegallery' ),
					'type'  => 'text',
				],
				'e404_popular_text'  => [
					'label' => __( 'Popular section body', 'themegallery' ),
					'type'  => 'text',
				],
			],
		],
		'page_sidebar' => [
			'title'       => __( 'Page sidebar', 'themegallery' ),
			'description' => __( 'The table of contents heading and the help panel beneath it.', 'themegallery' ),
			'fields'      => [
				'page_toc_title'     => [
					'label' => __( 'Contents heading', 'themegallery' ),
					'type'  => 'text',
				],
				'page_help_title'    => [
					'label' => __( 'Help panel heading', 'themegallery' ),
					'type'  => 'text',
				],
				'page_help_text'     => [
					'label' => __( 'Help panel body', 'themegallery' ),
					'type'  => 'textarea',
				],
				'page_help_cta_text' => [
					'label' => __( 'Help panel button text', 'themegallery' ),
					'type'  => 'text',
				],
				'page_help_cta_url'  => [
					'label' => __( 'Help panel button URL', 'themegallery' ),
					'type'  => 'url',
				],
				'page_help_cta_icon' => [
					'label' => __( 'Help panel button icon', 'themegallery' ),
					'type'  => 'icon',
				],
			],
		],
		'contact'      => [
			'title'       => __( 'Contact page', 'themegallery' ),
			'description' => __( 'The contact form labels and the three sidebar panels beside it.', 'themegallery' ),
			'fields'      => [
				'contact_form_title'   => [
					'label' => __( 'Form heading', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_form_note'    => [
					'label' => __( 'Required-fields note', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_form_reply'   => [
					'label' => __( 'Reply-time note', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_topics'       => [
					'label' => __( 'Topic options (comma separated)', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_recipient'    => [
					'label' => __( 'Recipient email', 'themegallery' ),
					'type'  => 'email',
				],
				'contact_success'      => [
					'label' => __( 'Success message', 'themegallery' ),
					'type'  => 'textarea',
				],
				'contact_faster_title' => [
					'label' => __( 'Panel 1 heading', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_faster1_term' => [
					'label' => __( 'Panel 1 term 1', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_faster1_desc' => [
					'label' => __( 'Panel 1 description 1', 'themegallery' ),
					'type'  => 'textarea',
				],
				'contact_faster2_term' => [
					'label' => __( 'Panel 1 term 2', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_faster2_desc' => [
					'label' => __( 'Panel 1 description 2', 'themegallery' ),
					'type'  => 'textarea',
				],
				'contact_faster3_term' => [
					'label' => __( 'Panel 1 term 3', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_faster3_desc' => [
					'label' => __( 'Panel 1 description 3', 'themegallery' ),
					'type'  => 'textarea',
				],
				'contact_hours_title'  => [
					'label' => __( 'Panel 2 heading', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_hours1_label' => [
					'label' => __( 'Hours row 1 label', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_hours1_value' => [
					'label' => __( 'Hours row 1 value', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_hours1_warm' => [
					'label' => __( 'Highlight row 1 value in pink', 'themegallery' ),
					'type'  => 'checkbox',
				],
				'contact_hours2_label' => [
					'label' => __( 'Hours row 2 label', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_hours2_value' => [
					'label' => __( 'Hours row 2 value', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_hours2_warm' => [
					'label' => __( 'Highlight row 2 value in pink', 'themegallery' ),
					'type'  => 'checkbox',
				],
				'contact_hours3_label' => [
					'label' => __( 'Hours row 3 label', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_hours3_value' => [
					'label' => __( 'Hours row 3 value', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_hours3_warm' => [
					'label' => __( 'Highlight row 3 value in pink', 'themegallery' ),
					'type'  => 'checkbox',
				],
				'contact_hours4_label' => [
					'label' => __( 'Hours row 4 label', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_hours4_value' => [
					'label' => __( 'Hours row 4 value', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_hours4_warm' => [
					'label' => __( 'Highlight row 4 value in pink', 'themegallery' ),
					'type'  => 'checkbox',
				],
				'contact_hours_note'   => [
					'label' => __( 'Hours footnote', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_custom_title' => [
					'label' => __( 'Panel 3 heading', 'themegallery' ),
					'type'  => 'text',
				],
				'contact_custom_text'  => [
					'label' => __( 'Panel 3 body', 'themegallery' ),
					'type'  => 'textarea',
				],
			],
		],
		'footer'       => [
			'title'       => __( 'Footer', 'themegallery' ),
			'description' => __( 'Use %year% for the current year and %site% for the site name.', 'themegallery' ),
			'fields'      => [
				'footer_copyright' => [
					'label' => __( 'Copyright line', 'themegallery' ),
					'type'  => 'text',
				],
			],
		],
	];
}

/**
 * Build the placeholder and description shown on a Customizer control.
 */
function themegallery_customizer_guidance( $type, $default, $field ) {
	$description = isset( $field['description'] ) ? $field['description'] : '';
	$input_attrs = [];

	switch ( $type ) {
		case 'url':
			$fallback = isset( $field['fallback'] ) ? $field['fallback'] : 'posts';
			$resolved = themegallery_fallback_url( $fallback );

			$input_attrs['placeholder'] = '' !== $default ? $default : $resolved;

			if ( '' === $description ) {
				$description = sprintf(
					esc_html__( 'Where this link points. Empty the field and it falls back to %s.', 'themegallery' ),
					esc_html( $resolved )
				);
			}
			break;

		case 'email':
			$admin_email = (string) get_option( 'admin_email' );

			$input_attrs['placeholder'] = '' !== $default ? $default : $admin_email;

			if ( '' === $description ) {
				$description = sprintf(
					esc_html__( 'Where contact messages are delivered. Empty the field and it falls back to the site admin address (%s).', 'themegallery' ),
					esc_html( $admin_email )
				);
			}
			break;

		case 'icon':
			$input_attrs['placeholder'] = '' !== $default ? $default : 'fa-solid fa-grip';

			if ( '' === $description ) {
				$description = esc_html__( 'Font Awesome classes, e.g. fa-solid fa-grip. Leave blank for no icon.', 'themegallery' );
			}
			break;

		case 'text':
		case 'textarea':
			if ( '' !== $default ) {
				$input_attrs['placeholder'] = $default;
			}
			break;
	}

	return [
		'description' => $description,
		'input_attrs' => $input_attrs,
	];
}

/**
 * Register the theme's Customizer panel, sections, settings and controls.
 */
function themegallery_customize_register( $wp_customize ) {
	$defaults    = themegallery_defaults();
	$sanitizers  = themegallery_customizer_sanitizers();
	$panel_id    = 'themegallery_options';
	$priority    = 10;
	$control_map = [
		'text'     => 'text',
		'textarea' => 'textarea',
		'url'      => 'url',
		'email'    => 'email',
		'icon'     => 'text',
		'checkbox' => 'checkbox',
	];

	$wp_customize->add_panel(
		$panel_id,
		[
			'title'       => esc_html__( 'ThemeGallery Options', 'themegallery' ),
			'description' => esc_html__( 'Every piece of copy in the design that does not come from a post, a page or a term.', 'themegallery' ),
			'priority'    => 130,
		]
	);

	foreach ( themegallery_customizer_config() as $section_key => $section ) {
		$section_id = 'themegallery_' . $section_key;

		$wp_customize->add_section(
			$section_id,
			[
				'title'       => esc_html( $section['title'] ),
				'description' => esc_html( $section['description'] ),
				'panel'       => $panel_id,
				'priority'    => $priority,
			]
		);

		$priority += 10;

		foreach ( $section['fields'] as $field_key => $field ) {
			$setting_id = 'themegallery_' . $field_key;
			$type       = isset( $sanitizers[ $field['type'] ] ) ? $field['type'] : 'text';
			$default    = isset( $defaults[ $field_key ] ) ? $defaults[ $field_key ] : '';
			$guidance   = themegallery_customizer_guidance( $type, $default, $field );

			$wp_customize->add_setting(
				$setting_id,
				[
					'default'           => $default,
					'sanitize_callback' => $sanitizers[ $type ],
					'transport'         => 'refresh',
				]
			);

			$wp_customize->add_control(
				$setting_id,
				[
					'label'       => esc_html( $field['label'] ),
					'section'     => $section_id,
					'type'        => $control_map[ $type ],
					'description' => $guidance['description'],
					'input_attrs' => $guidance['input_attrs'],
				]
			);
		}
	}

	themegallery_register_customizer_partials( $wp_customize );
}

/**
 * Register selective refresh partials for the largest editable blocks.
 */
function themegallery_register_customizer_partials( $wp_customize ) {
	if ( ! isset( $wp_customize->selective_refresh ) ) {
		return;
	}

	$hero_settings = [];
	$cta_settings  = [];
	$config        = themegallery_customizer_config();

	foreach ( array_keys( $config['hero']['fields'] ) as $field_key ) {
		$hero_settings[] = 'themegallery_' . $field_key;
	}

	foreach ( array_keys( $config['cta']['fields'] ) as $field_key ) {
		$cta_settings[] = 'themegallery_' . $field_key;
	}

	$wp_customize->selective_refresh->add_partial(
		'themegallery_hero',
		[
			'selector'        => '#themegallery-hero',
			'settings'        => $hero_settings,
			'render_callback' => 'themegallery_render_hero_partial',
		]
	);

	$wp_customize->selective_refresh->add_partial(
		'themegallery_cta',
		[
			'selector'        => '#pricing',
			'settings'        => $cta_settings,
			'render_callback' => 'themegallery_render_cta_partial',
		]
	);

	$wp_customize->selective_refresh->add_partial(
		'themegallery_footer_copyright',
		[
			'selector'        => '.themegallery-copyright',
			'settings'        => [ 'themegallery_footer_copyright' ],
			'render_callback' => 'themegallery_render_copyright_partial',
		]
	);
}

/**
 * Render the hero block for selective refresh.
 */
function themegallery_render_hero_partial() {
	get_template_part( 'template-parts/hero' );
}

/**
 * Render the call-to-action band for selective refresh.
 */
function themegallery_render_cta_partial() {
	get_template_part( 'template-parts/cta' );
}

/**
 * Render the footer copyright line for selective refresh.
 */
function themegallery_render_copyright_partial() {
	return themegallery_get_copyright_text();
}

/**
 * Resolve the copyright line, replacing the %year% and %site% tokens.
 */
function themegallery_get_copyright_text() {
	return str_replace(
		[ '%year%', '%site%' ],
		[ date_i18n( 'Y' ), get_bloginfo( 'name' ) ],
		themegallery_mod( 'footer_copyright' )
	);
}
