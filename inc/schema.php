<?php
/**
 * Schema.org structured data.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the JSON-LD graph for the current view.
 */
function themegallery_render_schema() {
	$graph = [];

	if ( is_front_page() || is_home() ) {
		$graph[] = themegallery_schema_website();
		$graph[] = themegallery_schema_organization();
	}

	if ( is_singular( 'post' ) ) {
		$product = themegallery_schema_product();

		if ( $product ) {
			$graph[] = $product;
		}
	}

	if ( is_page() ) {
		$graph[] = themegallery_schema_webpage();
	}

	$breadcrumbs = themegallery_schema_breadcrumbs();

	if ( $breadcrumbs ) {
		$graph[] = $breadcrumbs;
	}

	if ( ! $graph ) {
		return;
	}

	$payload = [
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	];

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}

/**
 * The WebSite node, including the site search action.
 */
function themegallery_schema_website() {
	return [
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'url'             => home_url( '/' ),
		'name'            => get_bloginfo( 'name' ),
		'description'     => get_bloginfo( 'description' ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'potentialAction' => [
			'@type'       => 'SearchAction',
			'target'      => [
				'@type'       => 'EntryPoint',
				'urlTemplate' => get_option( 'permalink_structure' )
					? home_url( '/search/{search_term_string}/' )
					: home_url( '/?s={search_term_string}' ),
			],
			'query-input' => 'required name=search_term_string',
		],
	];
}

/**
 * The Organization node representing the site owner.
 */
function themegallery_schema_organization() {
	$node = [
		'@type' => 'Organization',
		'@id'   => home_url( '/#organization' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	];

	$logo_id = (int) get_theme_mod( 'custom_logo' );

	if ( $logo_id ) {
		$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );

		if ( $logo_url ) {
			$node['logo'] = [
				'@type' => 'ImageObject',
				'url'   => $logo_url,
			];
		}
	}

	return $node;
}

/**
 * The Product node for a catalog post.
 */
function themegallery_schema_product() {
	$post_id = (int) get_the_ID();

	if ( ! $post_id ) {
		return [];
	}

	$node = [
		'@type'       => 'Product',
		'@id'         => get_permalink( $post_id ) . '#product',
		'name'        => get_the_title( $post_id ),
		'description' => wp_strip_all_tags( themegallery_excerpt( $post_id ) ),
		'url'         => get_permalink( $post_id ),
		'brand'       => [
			'@type' => 'Brand',
			'name'  => get_bloginfo( 'name' ),
		],
	];

	$image = get_the_post_thumbnail_url( $post_id, 'themegallery-gallery' );

	if ( $image ) {
		$node['image'] = $image;
	}

	$version = themegallery_meta( 'version', $post_id );

	if ( '' !== $version ) {
		$node['releaseNotes'] = $version;
	}

	$price = themegallery_schema_price( themegallery_meta( 'price', $post_id ) );

	if ( '' !== $price ) {
		$node['offers'] = [
			'@type'         => 'Offer',
			'url'           => themegallery_meta( 'purchase_url', $post_id ) ? themegallery_meta( 'purchase_url', $post_id ) : get_permalink( $post_id ),
			'price'         => $price,
			'priceCurrency' => themegallery_schema_currency(),
			'availability'  => 'https://schema.org/InStock',
		];
	}

	$rating = themegallery_meta( 'rating', $post_id );
	$sales  = (int) preg_replace( '/[^0-9]/', '', themegallery_meta( 'sales', $post_id ) );

	if ( '' !== $rating && $sales > 0 ) {
		$node['aggregateRating'] = [
			'@type'       => 'AggregateRating',
			'ratingValue' => $rating,
			'ratingCount' => $sales,
			'bestRating'  => '5',
			'worstRating' => '1',
		];
	}

	return $node;
}

/**
 * The WebPage node for a static page.
 */
function themegallery_schema_webpage() {
	return [
		'@type'        => 'WebPage',
		'@id'          => get_permalink() . '#webpage',
		'url'          => get_permalink(),
		'name'         => get_the_title(),
		'description'  => wp_strip_all_tags( themegallery_excerpt() ),
		'inLanguage'   => get_bloginfo( 'language' ),
		'datePublished' => get_the_date( 'c' ),
		'dateModified' => get_the_modified_date( 'c' ),
		'isPartOf'     => [
			'@id' => home_url( '/#website' ),
		],
	];
}

/**
 * The BreadcrumbList node, built from the same trail the header renders.
 */
function themegallery_schema_breadcrumbs() {
	if ( is_front_page() || is_home() ) {
		return [];
	}

	$items = themegallery_get_breadcrumb_items();

	if ( count( $items ) < 2 ) {
		return [];
	}

	$elements = [];
	$position = 1;

	foreach ( $items as $item ) {
		$element = [
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => $item['label'],
		];

		if ( '' !== $item['url'] ) {
			$element['item'] = $item['url'];
		}

		$elements[] = $element;
		$position++;
	}

	return [
		'@type'           => 'BreadcrumbList',
		'@id'             => ( is_singular() ? get_permalink() : home_url( add_query_arg( [] ) ) ) . '#breadcrumb',
		'itemListElement' => $elements,
	];
}

/**
 * Reduce a display price to the bare number Schema.org expects.
 */
function themegallery_schema_price( $price ) {
	$numeric = preg_replace( '/[^0-9.]/', '', (string) $price );

	return is_string( $numeric ) ? $numeric : '';
}

/**
 * The ISO 4217 currency code used for offers.
 */
function themegallery_schema_currency() {
	/**
	 * Filter the currency code used in Product offers.
	 */
	return (string) apply_filters( 'themegallery_schema_currency', 'USD' );
}
