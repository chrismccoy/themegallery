<?php
/**
 * The pill row that filters the catalog.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_args = wp_parse_args(
	isset( $args ) ? $args : [],
	[
		'context'    => 'home',
		'bordered'   => false,
		'show_count' => false,
	]
);

$themegallery_links = themegallery_get_filter_links( $themegallery_args['context'] );

if ( ! $themegallery_links ) {
	return;
}

$themegallery_pill = 'inline-flex items-center gap-2 rounded-sharp border border-subtle bg-panel px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-accent transition-colors hover:border-pop/30 hover:text-pop aria-[current=page]:border-pop aria-[current=page]:bg-pop aria-[current=page]:text-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop';

if ( $themegallery_args['bordered'] ) {
	echo '<div class="border-b border-subtle bg-surface/60"><div class="mx-auto flex max-w-7xl flex-col gap-4 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">';
} else {
	echo '<div class="flex flex-col gap-4 pb-6 sm:flex-row sm:items-center sm:justify-between">';
}
?>

	<nav class="flex flex-wrap gap-2" aria-label="<?php echo esc_attr( themegallery_mod( 'catalog_filter_label' ) ); ?>">
		<?php foreach ( $themegallery_links as $themegallery_link ) : ?>
			<a
				href="<?php echo esc_url( $themegallery_link['url'] ); ?>"
				class="<?php echo esc_attr( $themegallery_pill ); ?>"
				<?php echo $themegallery_link['current'] ? ' aria-current="page"' : ''; ?>
			>
				<?php
				themegallery_icon( $themegallery_link['icon'] );
				echo esc_html( $themegallery_link['label'] );
				?>
			</a>
		<?php endforeach; ?>
	</nav>

	<?php if ( $themegallery_args['show_count'] ) : ?>
		<p class="text-[10px] font-bold uppercase tracking-widest text-muted">
			<?php
			global $wp_query;

			printf(
				esc_html__( 'Showing %1$s of %2$s themes', 'themegallery' ),
				'<span class="font-black text-bright" data-count>' . esc_html( number_format_i18n( $wp_query->post_count ) ) . '</span>',
				'<span class="font-black text-bright">' . esc_html( number_format_i18n( $wp_query->found_posts ) ) . '</span>'
			);
			?>
		</p>
	<?php endif; ?>

<?php
echo $themegallery_args['bordered'] ? '</div></div>' : '</div>';
