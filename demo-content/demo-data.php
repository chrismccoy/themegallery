<?php
/**
 * Demo content dataset.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Categories to create, with their children.
 */
function themegallery_demo_categories() {
	return [
		'Blog'       => [
			'description' => 'Built for people who write. Comfortable reading measures, a type scale that holds from phone to desktop, and no page builder to fight with.',
			'children'    => [
				'Personal'   => 'Single-author sites where the writing is the point.',
				'Magazine'   => 'Multi-author front pages with editor-picked lead stories.',
				'Newsletter' => 'Issue-based archives for email-first publishers.',
				'Long-form'  => 'Essay and reportage layouts tuned for long reading sessions.',
			],
		],
		'eCommerce'  => [
			'description' => 'WooCommerce-ready and built to convert. Fast product pages, a checkout that stays out of the way, and layouts that hold up with a thousand SKUs.',
			'children'    => [],
		],
		'Portfolio'  => [
			'description' => 'Image-first layouts for photographers, illustrators and studios showing finished work.',
			'children'    => [],
		],
		'Business'   => [
			'description' => 'Service pages, team profiles and enquiry forms for firms that sell expertise rather than objects.',
			'children'    => [],
		],
		'Membership' => [
			'description' => 'Gated content, member directories and recurring billing for sites with a door on them.',
			'children'    => [],
		],
	];
}

/**
 * Tags to create.
 */
function themegallery_demo_tags() {
	return [
		'Gutenberg'        => 'Built entirely with core blocks — no page builder, no shortcodes, nothing that breaks when you switch themes.',
		'WooCommerce'      => 'Product, cart and checkout templates styled to match the rest of the theme.',
		'Responsive'       => 'Tested at 320, 640, 768, 1024 and 1280 pixels before every release.',
		'Fast'             => 'Ships under 40KB of CSS and no render-blocking JavaScript.',
		'RTL ready'        => 'Logical properties throughout, so right-to-left languages lay out correctly.',
		'Multilingual'     => 'Translation-ready with a complete POT file and no hardcoded strings.',
		'Typography'       => 'A type scale that holds its proportions from phone to desktop.',
		'Dark mode'        => 'Light and dark palettes that follow the reader’s system preference.',
		'Full-site editing' => 'Every template is editable in the site editor.',
		'Block patterns'   => 'Ready-made section patterns you can drop into any page.',
	];
}

/**
 * The fifty catalog entries.
 */
function themegallery_demo_entries() {
	$rows = [
		// Blog.
		[ 'Nova', 'Blog', [ 'Personal', 'Long-form' ], [ 'Gutenberg', 'Responsive' ], 59, 79, '4.9', 1204, 'new', 'A minimal blog theme with bold typography.' ],
		[ 'Column', 'Blog', [ 'Personal', 'Magazine' ], [ 'Responsive', 'RTL ready' ], 42, 0, '4.4', 128, '', 'Two-column layout with a sticky sidebar for archives.' ],
		[ 'Ledger', 'Blog', [ 'Long-form' ], [ 'Typography', 'Dark mode' ], 54, 69, '4.7', 612, '', 'Long-form reading with a strict 66-character measure.' ],
		[ 'Quill', 'Blog', [ 'Personal' ], [ 'Gutenberg', 'Typography' ], 39, 0, '4.5', 388, '', 'A quiet writing theme that gets out of the way.' ],
		[ 'Marginalia', 'Blog', [ 'Long-form' ], [ 'Typography', 'Block patterns' ], 64, 0, '4.8', 274, '', 'Sidenotes and footnotes rendered in the margin.' ],
		[ 'Dispatch', 'Blog', [ 'Newsletter' ], [ 'Fast', 'Responsive' ], 49, 0, '4.6', 505, '', 'Newsletter archive with a built-in signup block.' ],
		[ 'Folio', 'Blog', [ 'Magazine' ], [ 'Block patterns', 'Gutenberg' ], 69, 89, '4.7', 731, 'popular', 'Magazine grid with editor-picked lead stories.' ],
		[ 'Serif', 'Blog', [ 'Long-form' ], [ 'Typography', 'Dark mode' ], 45, 0, '4.6', 219, '', 'Old-style figures and a book-weight type scale.' ],
		[ 'Longhand', 'Blog', [ 'Personal', 'Long-form' ], [ 'Typography', 'Responsive' ], 52, 0, '4.5', 163, '', 'Essay-first layout with a persistent reading progress bar.' ],
		[ 'Broadsheet', 'Blog', [ 'Magazine' ], [ 'Fast', 'Block patterns' ], 74, 0, '4.8', 402, '', 'Dense front page for high-volume publishing.' ],
		[ 'Postscript', 'Blog', [ 'Newsletter' ], [ 'Gutenberg', 'Fast' ], 44, 0, '4.3', 176, '', 'Issue-based archives with sequential navigation.' ],
		[ 'Inkwell', 'Blog', [ 'Personal' ], [ 'Dark mode', 'Responsive' ], 38, 48, '4.4', 289, '', 'Warm, low-contrast palette tuned for night reading.' ],
		[ 'Almanac', 'Blog', [ 'Magazine', 'Long-form' ], [ 'Block patterns', 'Multilingual' ], 66, 0, '4.7', 198, '', 'Chronological archives grouped by season.' ],
		[ 'Notebook', 'Blog', [ 'Personal' ], [ 'Fast', 'Gutenberg' ], 35, 0, '4.2', 341, '', 'Plain-text feel with zero decorative chrome.' ],

		// eCommerce.
		[ 'Marketa', 'eCommerce', [], [ 'WooCommerce', 'Fast' ], 79, 0, '4.8', 980, 'popular', 'Conversion-focused eCommerce theme.' ],
		[ 'Cartly', 'eCommerce', [], [ 'WooCommerce', 'Gutenberg' ], 65, 0, '4.8', 431, '', 'Minimal storefront theme with a quick checkout flow.' ],
		[ 'Kiosk', 'eCommerce', [], [ 'WooCommerce', 'Gutenberg' ], 72, 92, '4.6', 388, 'new', 'Grid-based shop layout with product quick view.' ],
		[ 'Vendr', 'eCommerce', [], [ 'WooCommerce', 'RTL ready' ], 59, 0, '4.7', 295, '', 'Multi-vendor marketplace ready theme.' ],
		[ 'Sellr', 'eCommerce', [], [ 'WooCommerce', 'Multilingual' ], 54, 0, '4.5', 240, '', 'Product-first design with a sticky add-to-cart.' ],
		[ 'Shopfront', 'eCommerce', [], [ 'WooCommerce', 'Fast' ], 68, 0, '4.8', 377, '', 'Bold hero layouts for featured product launches.' ],
		[ 'Bazaar', 'eCommerce', [], [ 'WooCommerce', 'Multilingual' ], 82, 0, '4.6', 268, '', 'Category-heavy storefront for large catalogs.' ],
		[ 'Tilt', 'eCommerce', [], [ 'WooCommerce', 'Responsive' ], 61, 75, '4.5', 154, '', 'Mobile-first checkout with a one-thumb cart.' ],
		[ 'Register', 'eCommerce', [], [ 'WooCommerce', 'Fast' ], 57, 0, '4.4', 203, '', 'Lean product pages that stay fast at a thousand SKUs.' ],
		[ 'Stockroom', 'eCommerce', [], [ 'WooCommerce', 'Gutenberg' ], 76, 0, '4.7', 311, '', 'Inventory-aware layouts with stock badges.' ],
		[ 'Counter', 'eCommerce', [], [ 'WooCommerce', 'RTL ready' ], 63, 0, '4.5', 187, '', 'Single-product storefront for one-item shops.' ],
		[ 'Pallet', 'eCommerce', [], [ 'WooCommerce', 'Multilingual' ], 88, 0, '4.6', 142, '', 'Wholesale pricing tables and bulk order forms.' ],

		// Portfolio.
		[ 'Studio', 'Portfolio', [], [ 'Gutenberg', 'Responsive' ], 69, 0, '4.9', 640, '', 'Elegant portfolio theme for creatives.' ],
		[ 'Atelier', 'Portfolio', [], [ 'Typography', 'Dark mode' ], 72, 92, '4.8', 388, '', 'Case-study layouts with generous white space.' ],
		[ 'Plinth', 'Portfolio', [], [ 'Block patterns', 'Fast' ], 58, 0, '4.6', 221, '', 'Project pages built around a single hero image.' ],
		[ 'Lightbox', 'Portfolio', [], [ 'Responsive', 'Fast' ], 49, 0, '4.5', 407, '', 'Full-bleed galleries with keyboard navigation.' ],
		[ 'Passepartout', 'Portfolio', [], [ 'Typography', 'Block patterns' ], 66, 0, '4.7', 176, '', 'Framed image grids for photographers.' ],
		[ 'Contact Sheet', 'Portfolio', [], [ 'Fast', 'Responsive' ], 44, 0, '4.4', 133, '', 'Contact-sheet index with hover-free interaction.' ],
		[ 'Gallerist', 'Portfolio', [], [ 'Multilingual', 'Gutenberg' ], 78, 0, '4.8', 259, 'new', 'Exhibition-style layouts with artwork metadata.' ],
		[ 'Easel', 'Portfolio', [], [ 'Dark mode', 'Responsive' ], 53, 68, '4.5', 198, '', 'Canvas-first pages for painters and illustrators.' ],
		[ 'Vitrine', 'Portfolio', [], [ 'Block patterns', 'Typography' ], 71, 0, '4.7', 164, '', 'Vitrine grids with per-project colour accents.' ],

		// Business.
		[ 'Bloom', 'Business', [], [ 'Gutenberg', 'Responsive' ], 49, 0, '4.7', 512, '', 'Clean business theme with page builder support.' ],
		[ 'Meridian', 'Business', [], [ 'Fast', 'Block patterns' ], 74, 0, '4.6', 366, '', 'Service pages with pricing tables and testimonials.' ],
		[ 'Cornerstone', 'Business', [], [ 'Multilingual', 'Gutenberg' ], 82, 99, '4.8', 428, 'popular', 'Corporate site with a multi-office contact system.' ],
		[ 'Quorum', 'Business', [], [ 'Responsive', 'Fast' ], 62, 0, '4.5', 214, '', 'Consultancy layouts with team and case-study blocks.' ],
		[ 'Ballast', 'Business', [], [ 'Block patterns', 'Dark mode' ], 57, 0, '4.4', 179, '', 'Industrial palette for engineering and logistics.' ],
		[ 'Lattice', 'Business', [], [ 'Gutenberg', 'Typography' ], 68, 0, '4.6', 243, '', 'Modular blocks that assemble into landing pages.' ],
		[ 'Beacon', 'Business', [], [ 'Fast', 'Multilingual' ], 71, 0, '4.7', 297, '', 'Lead-generation layouts with sticky enquiry bars.' ],
		[ 'Prospect', 'Business', [], [ 'Responsive', 'Block patterns' ], 65, 0, '4.5', 188, '', 'Sales-led pages with a built-in proposal template.' ],
		[ 'Keystone', 'Business', [], [ 'Gutenberg', 'RTL ready' ], 79, 0, '4.7', 331, '', 'Institutional site for firms with deep page trees.' ],

		// Membership.
		[ 'Threshold', 'Membership', [], [ 'Gutenberg', 'Fast' ], 84, 0, '4.6', 176, '', 'Gated content layouts with tiered access states.' ],
		[ 'Clubhouse', 'Membership', [], [ 'Responsive', 'Block patterns' ], 76, 96, '4.5', 143, '', 'Community hub with member directories.' ],
		[ 'Gatekeep', 'Membership', [], [ 'Fast', 'Dark mode' ], 88, 0, '4.7', 121, 'new', 'Paywall-aware templates with graceful teasers.' ],
		[ 'Patronage', 'Membership', [], [ 'Multilingual', 'Gutenberg' ], 92, 0, '4.8', 158, '', 'Supporter tiers with recurring pledge pages.' ],
		[ 'Enclave', 'Membership', [], [ 'Typography', 'Responsive' ], 69, 0, '4.4', 97, '', 'Private forum layouts with quiet notifications.' ],
		[ 'Tollgate', 'Membership', [], [ 'RTL ready', 'Fast' ], 81, 0, '4.6', 112, '', 'Course and lesson gating with progress tracking.' ],
	];

	$entries = [];

	foreach ( $rows as $index => $row ) {
		$entries[] = themegallery_demo_build_entry( $index, $row );
	}

	return $entries;
}

/**
 * Expand one compact record into a full entry with every meta field set.
 */
function themegallery_demo_build_entry( $index, $row ) {
	list( $name, $category, $subcategories, $tags, $price, $price_old, $rating, $sales, $badge, $blurb ) = $row;

	$anchor    = strtotime( '2026-08-02 09:00:00' );
	$published = $anchor - ( $index * 9 * DAY_IN_SECONDS );
	$updated   = $anchor - ( $index * 3 * DAY_IN_SECONDS );

	$major   = 2 + ( $index % 2 );
	$minor   = 1 + ( $index % 6 );
	$patch   = $index % 4;
	$version = $major . '.' . $minor . '.' . $patch;

	$requires = [ '6.4+', '6.5+', '6.6+' ];

	$price_old = $price_old ? $price_old : (int) ceil( ( $price * 1.3 ) / 5 ) * 5;

	$notes = [
		'Launch price, ends 31 August',
		'Introductory price for the first 200 licences',
		'Reduced while stocks of the previous version last',
		'Bundle price when bought with any other theme',
		'Anniversary price, ends at the close of the quarter',
	];

	$price_note = 'new' === $badge ? $notes[0] : $notes[ 1 + ( $index % 4 ) ];

	return [
		'name'          => $name,
		'category'      => $category,
		'subcategories' => $subcategories,
		'tags'          => $tags,
		'blurb'         => $blurb,
		'content'       => themegallery_demo_content( $name, $category, $blurb ),
		'published'     => gmdate( 'Y-m-d H:i:s', $published ),
		'badge'         => $badge,
		'meta'          => [
			'price'          => '$' . $price,
			'price_old'      => '$' . $price_old,
			'price_note'     => $price_note,
			'purchase_label' => 'Purchase theme',
			'purchase_url'   => 'https://example.com/checkout/' . sanitize_title( $name ),
			'preview_label'  => 'Live preview',
			'preview_url'    => 'https://preview.example.com/' . sanitize_title( $name ),
			'version'        => $version,
			'updated'        => gmdate( 'j M Y', $updated ),
			'requires_wp'    => $requires[ $index % 3 ],
			'sales'          => (string) $sales,
			'rating'         => $rating,
			'keywords'       => themegallery_demo_keywords( $name, $category, $tags ),
		],
		'checklist'     => [
			[ 'text' => 'Lifetime updates included' ],
			[ 'text' => '6 months of support' ],
			[ 'text' => 'Single site licence' ],
			[ 'text' => '30-day money-back guarantee' ],
		],
		'features'      => themegallery_demo_features( $category ),
		'changelog'     => themegallery_demo_changelog( $version, $updated ),
	];
}

/**
 * Two paragraphs of body copy for an entry.
 */
function themegallery_demo_content( $name, $category, $blurb ) {
	$openings = [
		'Blog'       => '%1$s strips away the clutter so your writing takes centre stage. The reading measure caps at 66 characters on every screen size, and the type scale holds its proportions from phone to desktop, so long posts stay comfortable wherever they are read.',
		'eCommerce'  => '%1$s is built around the two pages that decide whether a shop makes money: the product page and the checkout. Both load in under a second on a mid-range phone, and neither asks the customer to think about anything except the thing they came to buy.',
		'Portfolio'  => '%1$s puts the work first and the interface nowhere. Images run to the edge of the viewport on large screens, captions sit quietly beneath, and nothing animates unless the visitor has asked for motion.',
		'Business'   => '%1$s is a straightforward site for a firm that sells expertise. Service pages, team profiles, case studies and an enquiry form, all editable in the block editor without touching a line of code.',
		'Membership' => '%1$s handles the awkward part of a members-only site: what non-members see. Gated posts show a readable teaser rather than a wall, and the upgrade path stays one click away on every template.',
	];

	$closings = [
		'Blog'       => 'Every template is block-editable, so the archive, the single post and the front page can be rearranged without a child theme. Comments, related posts and the newsletter block can each be switched off if you do not want them.',
		'eCommerce'  => 'WooCommerce templates are styled to match the rest of the theme rather than overriding it, so a plugin update never leaves the shop looking like a different site. Stock, sale and back-order states all have their own treatment.',
		'Portfolio'  => 'Projects are ordinary posts, so they sort, filter and paginate the way WordPress already does. Add a featured image and a gallery, and the layout does the rest.',
		'Business'   => 'The enquiry form posts through the REST API and falls back to a normal form submission when JavaScript is unavailable, so a lead is never lost to a failed script.',
		'Membership' => 'Access rules live in whichever membership plugin you already use — the theme reads the state and renders accordingly, rather than trying to own your billing.',
	];

	$opening = isset( $openings[ $category ] ) ? $openings[ $category ] : $openings['Blog'];
	$closing = isset( $closings[ $category ] ) ? $closings[ $category ] : $closings['Blog'];

	return sprintf(
		"%s\n\n%s\n\n%s",
		sprintf( $opening, $name ),
		$blurb . ' Tested against the current WordPress release before every update, and against the two before it.',
		$closing
	);
}

/**
 * Search keywords for an entry.
 */
function themegallery_demo_keywords( $name, $category, $tags ) {
	$extra = [
		'Blog'       => 'blog writing posts articles publishing editorial',
		'eCommerce'  => 'shop store storefront ecommerce woocommerce cart checkout products',
		'Portfolio'  => 'portfolio gallery showcase creative photography work projects',
		'Business'   => 'business services agency corporate landing page consultancy',
		'Membership' => 'membership community gated paywall subscription members',
	];

	$words = array_merge(
		[ strtolower( $name ), strtolower( $category ) ],
		array_map( 'strtolower', $tags ),
		explode( ' ', isset( $extra[ $category ] ) ? $extra[ $category ] : '' )
	);

	return implode( ' ', array_unique( array_filter( $words ) ) );
}

/**
 * Four feature boxes appropriate to the entry's category.
 */
function themegallery_demo_features( $category ) {
	$pools = [
		'Blog'       => [
			[ 'fa-solid fa-bolt', 'Lightning fast', 'Scores 95+ on PageSpeed out of the box.' ],
			[ 'fa-solid fa-table-cells', 'Full-site editing', 'Customise every template with the block editor.' ],
			[ 'fa-solid fa-universal-access', 'WCAG accessible', 'Meets AA standards for contrast and focus order.' ],
			[ 'fa-solid fa-moon', 'Dark mode ready', 'Built-in light and dark palettes for readers.' ],
		],
		'eCommerce'  => [
			[ 'fa-solid fa-cart-shopping', 'WooCommerce ready', 'Every shop template styled to match the theme.' ],
			[ 'fa-solid fa-bolt', 'Fast checkout', 'Three fields fewer than the WooCommerce default.' ],
			[ 'fa-solid fa-credit-card', 'Payment blocks', 'Express checkout buttons render inline on the cart.' ],
			[ 'fa-solid fa-boxes-stacked', 'Stock aware', 'Low-stock and back-order states have their own styling.' ],
		],
		'Portfolio'  => [
			[ 'fa-solid fa-images', 'Gallery blocks', 'Keyboard-navigable galleries with no lightbox plugin.' ],
			[ 'fa-solid fa-expand', 'Full-bleed media', 'Images run edge to edge above 1280 pixels.' ],
			[ 'fa-solid fa-palette', 'Per-project accents', 'Each project can carry its own accent colour.' ],
			[ 'fa-solid fa-universal-access', 'WCAG accessible', 'Meets AA standards for contrast and focus order.' ],
		],
		'Business'   => [
			[ 'fa-solid fa-briefcase', 'Service pages', 'A pattern for every stage of the sales page.' ],
			[ 'fa-solid fa-chart-line', 'Conversion blocks', 'Pricing tables, testimonials and comparison rows.' ],
			[ 'fa-solid fa-users', 'Team profiles', 'Staff pages that stay readable at forty people.' ],
			[ 'fa-solid fa-envelope', 'Enquiry forms', 'Submits over REST, with a no-JavaScript fallback.' ],
		],
		'Membership' => [
			[ 'fa-solid fa-lock', 'Access control', 'Reads the state from your membership plugin.' ],
			[ 'fa-solid fa-users', 'Member directory', 'Searchable profiles with privacy controls.' ],
			[ 'fa-solid fa-credit-card', 'Recurring billing', 'Tier pages built for subscriptions, not one-offs.' ],
			[ 'fa-solid fa-chart-line', 'Progress tracking', 'Lesson and course completion states.' ],
		],
	];

	$pool = isset( $pools[ $category ] ) ? $pools[ $category ] : $pools['Blog'];
	$rows = [];

	foreach ( $pool as $feature ) {
		$rows[] = [
			'icon'  => $feature[0],
			'title' => $feature[1],
			'text'  => $feature[2],
		];
	}

	return $rows;
}

/**
 * Three changelog rows counting back from the current version.
 */
function themegallery_demo_changelog( $version, $updated ) {
	list( $major, $minor, $patch ) = array_map( 'intval', explode( '.', $version ) );

	$notes = [
		'Added the dark mode toggle. Mobile navigation now opens without a layout shift.',
		'Full-site editing support and new block patterns for long-form posts.',
		'First public release.',
	];

	$releases   = [ [ $major, $minor, $patch ] ];
	$releases[] = $minor > 1 ? [ $major, $minor - 1, 0 ] : [ $major - 1, 9, 0 ];
	$releases[] = $releases[1][1] > 1
		? [ $releases[1][0], $releases[1][1] - 1, 0 ]
		: [ $releases[1][0] - 1, 9, 0 ];

	$rows = [];

	foreach ( $releases as $step => $release ) {
		$rows[] = [
			'version' => 'v' . implode( '.', $release ),
			'date'    => gmdate( 'j F Y', $updated - ( $step * 47 * DAY_IN_SECONDS ) ),
			'text'    => $notes[ $step ],
		];
	}

	return $rows;
}

/**
 * Supporting pages to create.
 */
function themegallery_demo_pages() {
	return [
		[
			'title'    => 'Licence and support',
			'excerpt'  => 'What you can do with a theme once you buy it, how long updates last, and what our support covers. Plain terms, no legal maze.',
			'template' => '',
			'content'  => implode(
				"\n\n",
				[
					'Every purchase includes the theme files, lifetime updates, and six months of support. The only thing that varies between licences is how many sites you can install on.',
					'<h2>What the licence covers</h2>',
					'You get a non-exclusive, perpetual licence to use the theme on the number of sites your tier allows. You can modify the files, build a child theme, and keep using the version you have for as long as you like — a lapsed support window never disables anything.',
					'<ul><li>Install on live, staging and local copies of the same site</li><li>Modify templates, styles and block patterns however you need</li><li>Use it for a client project, billed at whatever you charge</li><li>Keep every version you have downloaded, indefinitely</li></ul>',
					'You cannot resell or redistribute the theme files themselves, or include them in another product that is sold on.',
					'<h2>Licence tiers</h2>',
					'Pick the tier when you buy. You can upgrade later and pay only the difference. Single covers one site and is included in the list price. Studio covers ten sites for an extra $120 per theme. Unlimited removes the cap for $340 per theme and includes priority support.',
					'<h2>Updates</h2>',
					'Updates are free for the life of the theme, and that is not a marketing phrase with an asterisk. When WordPress ships a major release we test every theme against it and patch what breaks, usually within two weeks.',
					'<h2>Support</h2>',
					'Six months of support comes with every purchase, extendable at $29 per year per theme. Support means we help you use the theme as built: setup questions, bug reports, block patterns behaving oddly. It does not cover custom development, third-party plugin conflicts we cannot reproduce, server problems, or teaching WordPress from scratch.',
					'<h2>Refunds</h2>',
					'Thirty days, no questions. If a theme is not what you expected, email us with your order number and we refund in full. We do not ask you to prove you tried.',
					'<h2>Using themes for clients</h2>',
					'You can hand a theme over to a client as part of a build. Transfer the licence to them at no cost by emailing us both names — the support window transfers with it. One licence covers one client site, so a ten-site agency year usually means the Studio tier.',
				]
			),
		],
		[
			'title'    => 'Contact',
			'excerpt'  => 'Pre-sales questions, bug reports and custom theme briefs all land in the same inbox. A person reads every one.',
			'template' => 'template-pages/template-contact.php',
			'content'  => '',
		],
	];
}

/**
 * Menus to create, and the items inside them.
 */
function themegallery_demo_menus() {
	return [
		'primary' => [
			'name'  => 'Primary',
			'items' => [
				[
					'title' => 'Themes',
					'type'  => 'category',
					'ref'   => 'Blog',
					'icon'  => 'fa-solid fa-grip',
				],
				[
					'title' => 'Pricing',
					'type'  => 'custom',
					'ref'   => '/#pricing',
					'icon'  => 'fa-solid fa-tag',
				],
				[
					'title' => 'Contact',
					'type'  => 'page',
					'ref'   => 'Contact',
					'icon'  => 'fa-solid fa-envelope',
				],
				[
					'title' => 'Search',
					'type'  => 'search',
					'ref'   => '',
					'icon'  => 'fa-solid fa-magnifying-glass',
				],
			],
		],
		'footer'  => [
			'name'  => 'Footer',
			'items' => [
				[
					'title' => 'Themes',
					'type'  => 'category',
					'ref'   => 'Blog',
					'icon'  => '',
				],
				[
					'title' => 'Categories',
					'type'  => 'category',
					'ref'   => 'eCommerce',
					'icon'  => '',
				],
				[
					'title' => 'Tags',
					'type'  => 'tag',
					'ref'   => 'Gutenberg',
					'icon'  => '',
				],
				[
					'title' => 'Licence',
					'type'  => 'page',
					'ref'   => 'Licence and support',
					'icon'  => '',
				],
				[
					'title' => 'Contact',
					'type'  => 'page',
					'ref'   => 'Contact',
					'icon'  => '',
				],
			],
		],
	];
}

/**
 * Customizer values to write.
 */
function themegallery_demo_theme_mods( $context ) {
	$contact_url  = ! empty( $context['contact_page'] ) ? (string) get_permalink( $context['contact_page'] ) : home_url( '/' );
	$licence_url  = ! empty( $context['licence_page'] ) ? (string) get_permalink( $context['licence_page'] ) : home_url( '/' );
	$blog_url     = ! empty( $context['blog_category'] ) ? (string) get_category_link( $context['blog_category'] ) : home_url( '/' );
	$catalog    = home_url( '/#catalog' );
	$shop_url     = ! empty( $context['shop_category'] ) ? (string) get_category_link( $context['shop_category'] ) : home_url( '/' );

	$mods = themegallery_defaults();

	$mods['header_cta_url']         = $catalog;
	$mods['header_archive_cta_url'] = $contact_url;
	$mods['hero_cta1_url']          = '#catalog';
	$mods['hero_cta2_url']          = $contact_url;
	$mods['catalog_all_url']      = $blog_url;
	$mods['cta_btn1_url']           = $contact_url;
	$mods['cta_btn2_url']           = $blog_url;
	$mods['search_empty_btn1_url']  = $catalog;
	$mods['search_empty_btn2_url']  = $contact_url;
	$mods['e404_link1_url']         = home_url( '/' );
	$mods['e404_link2_url']         = $catalog;
	$mods['e404_link3_url']         = $blog_url;
	$mods['e404_link4_url']         = $shop_url;
	$mods['e404_link5_url']         = $contact_url;
	$mods['page_help_cta_url']      = $contact_url;
	$mods['contact_recipient']      = (string) get_option( 'admin_email' );

	$mods['hero_eyebrow']       = '50 themes · 4.6 average · updated weekly';
	$mods['stat1_value']        = '50';
	$mods['stat2_value']        = '4.6';
	$mods['catalog_all_text'] = 'See all 50 themes';
	$mods['e404_placeholder']   = 'Search 50 themes';

	$mods['contact_faster2_desc'] = sprintf(
		'Most are answered on the <a href="%s">licence page</a>.',
		esc_url( $licence_url )
	);

	return $mods;
}
