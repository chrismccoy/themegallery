<?php
/**
 * The document head
 */

defined( 'ABSPATH' ) || exit;

$themegallery_cta_text = themegallery_mod( 'header_cta_text' );
$themegallery_cta_url  = themegallery_mod_url( 'header_cta_url' );
$themegallery_cta_icon = themegallery_mod( 'header_cta_icon' );

if ( is_archive() || is_search() ) {
	$themegallery_cta_text = themegallery_mod( 'header_archive_cta_text' );
	$themegallery_cta_url  = themegallery_mod_url( 'header_archive_cta_url' );
	$themegallery_cta_icon = themegallery_mod( 'header_archive_cta_icon' );
} elseif ( is_singular( 'post' ) ) {
	$themegallery_purchase_url = themegallery_meta( 'purchase_url' );

	if ( '' !== $themegallery_purchase_url ) {
		$themegallery_cta_text = themegallery_meta( 'purchase_label' );
		$themegallery_cta_text = '' !== $themegallery_cta_text
			? $themegallery_cta_text
			: __( 'Purchase', 'themegallery' );
		$themegallery_cta_url  = $themegallery_purchase_url;
		$themegallery_cta_icon = 'fa-solid fa-bolt';
	}
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'scanline bg-surface font-mono text-bright antialiased selection:bg-pop selection:text-surface' ); ?>>
<?php wp_body_open(); ?>

<a
	href="#primary"
	class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-sharp focus:bg-pop focus:px-4 focus:py-2 focus:text-[11px] focus:font-black focus:uppercase focus:tracking-wider focus:text-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
	><?php esc_html_e( 'Skip to main content', 'themegallery' ); ?></a
>

<header class="sticky top-0 z-50 border-b border-subtle bg-surface/95 backdrop-blur">
	<nav aria-label="<?php esc_attr_e( 'Primary', 'themegallery' ); ?>" class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-3">
		<?php themegallery_site_brand( 'header' ); ?>

		<?php
		wp_nav_menu(
			[
				'theme_location'       => 'primary',
				'container'            => false,
				'menu_id'              => 'primary-menu',
				'menu_class'           => 'hidden items-center gap-2 md:flex',
				'depth'                => 2,
				'walker'               => new ThemeGallery_Walker_Nav_Menu(),
				'fallback_cb'          => 'themegallery_nav_menu_fallback',
				'themegallery_variant' => 'desktop',
			]
		);
		?>

		<div class="flex items-center gap-2">
			<button
				type="button"
				class="inline-flex h-11 w-11 items-center justify-center rounded-sharp border border-subtle bg-panel text-accent transition-colors hover:border-pop/30 hover:text-pop focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop md:hidden"
				aria-expanded="false"
				aria-controls="primary-menu-panel"
				data-nav-toggle
				data-nav-toggle-open="<?php esc_attr_e( 'Open menu', 'themegallery' ); ?>"
				data-nav-toggle-close="<?php esc_attr_e( 'Close menu', 'themegallery' ); ?>"
			>
				<span class="sr-only" data-nav-toggle-label><?php esc_html_e( 'Open menu', 'themegallery' ); ?></span>
				<i class="fa-solid fa-bars text-[13px]" aria-hidden="true" data-nav-toggle-icon></i>
			</button>

			<?php
			themegallery_link_button(
				[
					'url'   => $themegallery_cta_url,
					'label' => $themegallery_cta_text,
					'icon'  => $themegallery_cta_icon,
					'style' => 'primary',
					'size'  => 'sm',
				]
			);
			?>
		</div>
	</nav>

	<div id="primary-menu-panel" class="border-t border-subtle bg-surface md:hidden" hidden data-nav-panel>
		<?php
		wp_nav_menu(
			[
				'theme_location'       => 'primary',
				'container'            => false,
				'menu_id'              => 'primary-menu-mobile',
				'menu_class'           => 'mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4',
				'depth'                => 2,
				'walker'               => new ThemeGallery_Walker_Nav_Menu(),
				'fallback_cb'          => 'themegallery_nav_menu_fallback',
				'themegallery_variant' => 'mobile',
			]
		);
		?>
	</div>
</header>
