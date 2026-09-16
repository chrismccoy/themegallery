<?php
/**
 * The empty state.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_args = wp_parse_args(
	isset( $args ) ? $args : [],
	[
		'variant' => 'panel',
		'hidden'  => false,
		'extra'   => '',
	]
);

$themegallery_classes = trim( 'rounded-sharp border border-dashed border-subtle bg-panel px-6 py-14 text-center ' . $themegallery_args['extra'] );
?>

<div
	class="<?php echo esc_attr( $themegallery_classes ); ?>"
	data-empty
	<?php echo $themegallery_args['hidden'] ? 'hidden' : ''; ?>
>
	<?php if ( 'search' === $themegallery_args['variant'] ) : ?>

		<p class="text-2xl font-black tracking-tighter">
			<?php
			printf(
				esc_html__( 'No themes match %s', 'themegallery' ),
				'“<span data-query-echo>' . esc_html( get_search_query() ) . '</span>”'
			);
			?>
		</p>

		<?php $themegallery_text = themegallery_mod( 'search_empty_text' ); ?>
		<?php if ( '' !== trim( $themegallery_text ) ) : ?>
			<p class="mx-auto mt-3 max-w-md leading-relaxed text-muted">
				<?php echo wp_kses_post( $themegallery_text ); ?>
			</p>
		<?php endif; ?>

		<div class="mt-6 flex flex-wrap justify-center gap-3">
			<?php
			themegallery_link_button(
				[
					'url'   => themegallery_mod_url( 'search_empty_btn1_url' ),
					'label' => themegallery_mod( 'search_empty_btn1_text' ),
					'style' => 'secondary',
				]
			);

			themegallery_link_button(
				[
					'url'   => themegallery_mod_url( 'search_empty_btn2_url' ),
					'label' => themegallery_mod( 'search_empty_btn2_text' ),
					'style' => 'primary',
				]
			);
			?>
		</div>

	<?php else : ?>

		<p class="text-xl font-black tracking-tighter">
			<?php echo esc_html( themegallery_mod( 'archive_empty_title' ) ); ?>
		</p>

		<?php $themegallery_text = themegallery_mod( 'archive_empty_text' ); ?>
		<?php if ( '' !== trim( $themegallery_text ) ) : ?>
			<p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-muted">
				<?php echo wp_kses_post( $themegallery_text ); ?>
			</p>
		<?php endif; ?>

	<?php endif; ?>
</div>
