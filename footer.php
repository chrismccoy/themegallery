<?php
/**
 * The site footer
 */

defined( 'ABSPATH' ) || exit;

$themegallery_is_home = is_home() || is_front_page();

$themegallery_footer_class = $themegallery_is_home
	? 'mx-auto max-w-7xl px-4 py-10'
	: 'border-t border-subtle';

if ( is_singular( 'post' ) ) {
	$themegallery_footer_class = 'mt-8 border-t border-subtle';
}

$themegallery_inner_class = $themegallery_is_home
	? 'flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between'
	: 'mx-auto flex max-w-7xl flex-col gap-5 px-4 py-10 sm:flex-row sm:items-center sm:justify-between';
?>

<footer<?php echo $themegallery_is_home ? ' id="support"' : ''; ?> class="<?php echo esc_attr( $themegallery_footer_class ); ?>">
	<div class="<?php echo esc_attr( $themegallery_inner_class ); ?>">
		<?php themegallery_site_brand( 'footer' ); ?>

		<?php
		wp_nav_menu(
			[
				'theme_location'       => 'footer',
				'container'            => 'nav',
				'container_class'      => '',
				'container_aria_label' => __( 'Footer', 'themegallery' ),
				'menu_class'           => 'flex flex-wrap gap-x-5 gap-y-2 text-[10px] font-bold uppercase tracking-widest',
				'depth'                => 1,
				'walker'               => new ThemeGallery_Walker_Nav_Menu(),
				'fallback_cb'          => false,
				'themegallery_variant' => 'footer',
			]
		);
		?>

		<p class="themegallery-copyright text-[10px] font-bold uppercase tracking-widest text-muted">
			<?php echo esc_html( themegallery_get_copyright_text() ); ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
