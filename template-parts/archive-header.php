<?php
/**
 * The panelled header above an archive grid.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_args = wp_parse_args(
	isset( $args ) ? $args : [],
	[
		'variant'       => 'archive',
		'show_stats'    => false,
		'show_children' => false,
	]
);

$themegallery_term        = get_queried_object();
$themegallery_is_term     = $themegallery_term instanceof WP_Term;
$themegallery_description = $themegallery_is_term ? term_description( $themegallery_term ) : '';
$themegallery_padding     = 'tag' === $themegallery_args['variant'] ? 'py-9' : 'py-12';
?>

<section class="border-b border-subtle bg-panel">
	<div class="mx-auto max-w-7xl px-4 <?php echo esc_attr( $themegallery_padding ); ?>">
		<?php themegallery_breadcrumbs(); ?>

		<?php if ( 'tag' === $themegallery_args['variant'] ) : ?>

			<div class="mt-5 flex flex-wrap items-baseline gap-x-4 gap-y-2">
				<h1 class="text-4xl font-black tracking-tighter">
					<span class="text-muted" aria-hidden="true">#</span><?php echo esc_html( $themegallery_is_term ? $themegallery_term->name : '' ); ?>
				</h1>

				<?php
				if ( $themegallery_is_term ) :
					$themegallery_categories = themegallery_get_tag_category_count( $themegallery_term->term_id );
					?>
					<p class="text-[10px] font-bold uppercase tracking-widest text-muted">
						<?php
						printf(
							esc_html__( '%1$s themes across %2$s categories', 'themegallery' ),
							esc_html( number_format_i18n( $themegallery_term->count ) ),
							esc_html( number_format_i18n( $themegallery_categories ) )
						);
						?>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( '' !== trim( (string) $themegallery_description ) ) : ?>
				<div class="mt-3 max-w-2xl leading-relaxed text-muted">
					<?php echo wp_kses_post( $themegallery_description ); ?>
				</div>
			<?php endif; ?>

		<?php elseif ( 'category' === $themegallery_args['variant'] ) : ?>

			<p class="mt-6 text-xs font-black uppercase tracking-[0.09em] text-pop">
				<?php echo esc_html_x( 'Category', 'archive eyebrow label', 'themegallery' ); ?>
			</p>

			<h1 class="mt-3 text-[2.5rem] font-black tracking-tighter sm:text-5xl">
				<?php single_term_title(); ?>
			</h1>

			<?php if ( '' !== trim( (string) $themegallery_description ) ) : ?>
				<div class="mt-4 max-w-2xl leading-relaxed text-muted">
					<?php echo wp_kses_post( $themegallery_description ); ?>
				</div>
			<?php endif; ?>

			<?php
			if ( $themegallery_args['show_children'] && $themegallery_is_term ) :
				$themegallery_children = themegallery_get_filter_terms( $themegallery_term->taxonomy, $themegallery_term->term_id, 8 );

				if ( $themegallery_children ) {
					themegallery_term_pill_row( $themegallery_children, [ 'extra' => 'mt-7' ] );
				}
			endif;
			?>

		<?php else : ?>

			<div class="mt-6 flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
				<div class="max-w-xl">
					<h1 class="text-[2.5rem] font-black tracking-tighter sm:text-5xl">
						<?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?>
					</h1>

					<?php if ( '' !== trim( (string) $themegallery_description ) ) : ?>
						<div class="mt-4 leading-relaxed text-muted">
							<?php echo wp_kses_post( $themegallery_description ); ?>
						</div>
					<?php endif; ?>
				</div>

				<?php
				if ( $themegallery_args['show_stats'] && $themegallery_is_term ) :
					$themegallery_average = themegallery_get_term_average_rating( $themegallery_term->term_id, $themegallery_term->taxonomy );
					?>
					<dl class="flex shrink-0 gap-10">
						<div>
							<dt class="text-[10px] font-bold uppercase tracking-widest text-muted">
								<?php echo esc_html( themegallery_mod( 'archive_stat1_label' ) ); ?>
							</dt>
							<dd class="mt-1 text-3xl font-black tracking-tighter">
								<?php echo esc_html( number_format_i18n( $themegallery_term->count ) ); ?>
							</dd>
						</div>

						<?php if ( '' !== $themegallery_average ) : ?>
							<div>
								<dt class="text-[10px] font-bold uppercase tracking-widest text-muted">
									<?php echo esc_html( themegallery_mod( 'archive_stat2_label' ) ); ?>
								</dt>
								<dd class="mt-1 text-3xl font-black tracking-tighter">
									<?php echo esc_html( $themegallery_average ); ?>
								</dd>
							</div>
						<?php endif; ?>
					</dl>
				<?php endif; ?>
			</div>

		<?php endif; ?>
	</div>
</section>
