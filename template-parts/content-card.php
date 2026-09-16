<?php
/**
 * A catalog grid card.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_args = wp_parse_args(
	isset( $args ) ? $args : [],
	[
		'heading'      => 'h3',
		'star'         => 'fa',
		'show_terms'   => true,
		'show_actions' => true,
		'show_badge'   => true,
		'taxonomies'   => [ 'post_tag' ],
		'keywords'     => false,
	]
);

$themegallery_compact = 'fa' === $themegallery_args['star'];
$themegallery_heading = in_array( $themegallery_args['heading'], [ 'h2', 'h3' ], true ) ? $themegallery_args['heading'] : 'h3';

$themegallery_article_class = $themegallery_compact
	? 'flex flex-col overflow-hidden rounded-sharp border border-subtle bg-panel transition-colors hover:border-pop/30'
	: 'group flex flex-col overflow-hidden rounded-sharp border border-subtle bg-panel transition hover:border-pop/30';

$themegallery_image_class = $themegallery_compact
	? 'h-full w-full object-cover'
	: 'h-full w-full object-cover transition-transform';

$themegallery_excerpt_class = $themegallery_compact
	? 'mt-2 text-xs leading-relaxed text-muted'
	: 'mt-1.5 text-sm leading-relaxed text-muted';

$themegallery_actions_class = $themegallery_compact
	? 'mt-auto flex gap-2 border-t border-subtle pt-4'
	: 'mt-auto flex gap-3 border-t border-subtle pt-4';

$themegallery_keywords = $themegallery_args['keywords'] ? themegallery_meta( 'keywords' ) : '';
$themegallery_preview  = themegallery_meta( 'preview_url' );
?>

<article
	<?php post_class( $themegallery_article_class ); ?>
	data-cat="<?php echo esc_attr( themegallery_get_card_filter_slugs( null, themegallery_filter_taxonomy() ) ); ?>"
	<?php if ( '' !== $themegallery_keywords ) : ?>
		data-keywords="<?php echo esc_attr( $themegallery_keywords ); ?>"
	<?php endif; ?>
>
	<div class="relative aspect-[4/3] overflow-hidden border-b border-subtle bg-surface">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'themegallery-card',
				[
					'class' => $themegallery_image_class,
				]
			);
		}

		if ( $themegallery_args['show_badge'] ) {
			themegallery_card_badge();
		}
		?>
	</div>

	<div class="flex flex-1 flex-col p-4">
		<div class="flex items-baseline justify-between gap-3">
			<<?php echo esc_html( $themegallery_heading ); ?> class="text-base font-black tracking-tighter<?php echo $themegallery_compact ? ' text-bright' : ''; ?>">
				<a
					href="<?php the_permalink(); ?>"
					class="<?php echo $themegallery_compact ? 'transition-colors hover:text-pop' : 'hover:text-pop'; ?> focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
				><?php the_title(); ?></a>
			</<?php echo esc_html( $themegallery_heading ); ?>>

			<?php themegallery_price( null, $themegallery_compact ? 'text-warm' : '' ); ?>
		</div>

		<?php $themegallery_excerpt = themegallery_excerpt(); ?>
		<?php if ( '' !== trim( $themegallery_excerpt ) ) : ?>
			<p class="<?php echo esc_attr( $themegallery_excerpt_class ); ?>">
				<?php echo esc_html( $themegallery_excerpt ); ?>
			</p>
		<?php endif; ?>

		<?php
		themegallery_rating_line(
			[
				'style' => $themegallery_args['star'],
				'extra' => 'mt-3',
			]
		);

		if ( $themegallery_args['show_terms'] ) {
			themegallery_card_terms(
				[
					'taxonomies' => (array) $themegallery_args['taxonomies'],
					'limit'      => 2,
					'extra'      => 'mt-3',
				]
			);
		}
		?>

		<?php if ( $themegallery_args['show_actions'] ) : ?>
			<div class="<?php echo esc_attr( $themegallery_actions_class ); ?>">
				<a
					href="<?php the_permalink(); ?>"
					class="inline-flex flex-1 items-center justify-center gap-2 rounded-sharp border border-subtle bg-panel px-3 py-2 text-[11px] font-black uppercase tracking-wider text-accent transition-colors hover:border-pop/30 hover:text-pop focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
				><?php esc_html_e( 'Details', 'themegallery' ); ?></a>

				<?php if ( '' !== $themegallery_preview ) : ?>
					<a
						href="<?php echo esc_url( $themegallery_preview ); ?>"
						class="inline-flex flex-1 items-center justify-center gap-2 rounded-sharp bg-pop px-3 py-2 text-[11px] font-black uppercase tracking-wider text-surface transition-opacity hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
					>
						<?php
						$themegallery_preview_label = themegallery_meta( 'preview_label' );

						echo esc_html( '' !== $themegallery_preview_label ? $themegallery_preview_label : __( 'Live preview', 'themegallery' ) );
						?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</article>
