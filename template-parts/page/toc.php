<?php
/**
 * The "On this page" navigation and the help panel beneath it.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_args = wp_parse_args(
	isset( $args ) ? $args : [],
	[ 'headings' => [] ]
);

$themegallery_headings = $themegallery_args['headings'];

if ( ! $themegallery_headings ) {
	$themegallery_headings = themegallery_get_content_headings();
}

$themegallery_help_title = themegallery_mod( 'page_help_title' );
$themegallery_help_text  = themegallery_mod( 'page_help_text' );
$themegallery_has_help   = '' !== trim( $themegallery_help_title ) || '' !== trim( $themegallery_help_text );
?>

<div class="sticky top-[60px] space-y-4">
	<?php if ( count( $themegallery_headings ) > 1 ) : ?>
		<nav class="rounded-sharp border border-subtle bg-panel p-4" aria-label="<?php echo esc_attr( themegallery_mod( 'page_toc_title' ) ); ?>">
			<p class="border-b border-subtle pb-2 text-[10px] font-bold uppercase tracking-widest text-accent">
				<?php echo esc_html( themegallery_mod( 'page_toc_title' ) ); ?>
			</p>

			<div class="mt-2">
				<?php foreach ( $themegallery_headings as $themegallery_heading ) : ?>
					<a
						class="block border-b border-subtle py-2 text-[11px] font-black uppercase tracking-wider text-muted transition-colors last:border-b-0 hover:text-pop focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
						href="#<?php echo esc_attr( $themegallery_heading['id'] ); ?>"
					><?php echo esc_html( $themegallery_heading['text'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</nav>
	<?php endif; ?>

	<?php if ( $themegallery_has_help ) : ?>
		<div class="rounded-sharp border border-subtle bg-panel p-4">
			<?php if ( '' !== trim( $themegallery_help_title ) ) : ?>
				<p class="text-sm font-black tracking-tighter text-bright">
					<?php echo esc_html( $themegallery_help_title ); ?>
				</p>
			<?php endif; ?>

			<?php if ( '' !== trim( $themegallery_help_text ) ) : ?>
				<p class="mt-2 text-xs leading-relaxed text-muted">
					<?php echo wp_kses_post( $themegallery_help_text ); ?>
				</p>
			<?php endif; ?>

			<?php
			themegallery_link_button(
				[
					'url'   => themegallery_mod_url( 'page_help_cta_url' ),
					'label' => themegallery_mod( 'page_help_cta_text' ),
					'icon'  => themegallery_mod( 'page_help_cta_icon' ),
					'style' => 'primary',
					'size'  => 'sm',
					'extra' => 'mt-4 w-full justify-center',
				]
			);
			?>
		</div>
	<?php endif; ?>
</div>
