<?php
/**
 * The title block and overview section of a single catalog entry.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_badge   = themegallery_meta( 'badge' );
$themegallery_terms   = get_the_terms( get_the_ID(), 'post_tag' );
$themegallery_terms   = ( $themegallery_terms && ! is_wp_error( $themegallery_terms ) ) ? $themegallery_terms : [];
$themegallery_excerpt = themegallery_excerpt();
$themegallery_content = get_the_content();
?>

<section class="mt-10">
	<?php if ( '' !== $themegallery_badge || $themegallery_terms ) : ?>
		<div class="flex flex-wrap items-center gap-2">
			<?php
			if ( '' !== $themegallery_badge ) {
				$themegallery_badge_labels = [
					'new'     => __( 'New', 'themegallery' ),
					'popular' => __( 'Popular', 'themegallery' ),
				];

				$themegallery_badge_label = isset( $themegallery_badge_labels[ $themegallery_badge ] )
					? $themegallery_badge_labels[ $themegallery_badge ]
					: $themegallery_badge;

				printf(
					'<span class="%1$s">%2$s</span>',
					esc_attr(
						'new' === $themegallery_badge
							? 'rounded-sharp bg-pop px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-surface'
							: 'rounded-sharp border border-subtle bg-panel px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-accent'
					),
					esc_html( $themegallery_badge_label )
				);
			}

			foreach ( $themegallery_terms as $themegallery_term ) :
				$themegallery_link = get_term_link( $themegallery_term );

				if ( is_wp_error( $themegallery_link ) ) {
					continue;
				}
				?>
				<a
					href="<?php echo esc_url( $themegallery_link ); ?>"
					class="rounded-sharp border border-subtle bg-panel px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-muted transition-colors hover:border-pop/30 hover:text-pop focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
				><?php echo esc_html( $themegallery_term->name ); ?></a>
				<?php
			endforeach;
			?>
		</div>
	<?php endif; ?>

	<h1 class="mt-4 text-4xl font-black tracking-tighter text-bright sm:text-5xl"><?php the_title(); ?></h1>

	<?php themegallery_rating_line( [ 'style' => 'fa' ] ); ?>

	<?php if ( '' !== trim( $themegallery_excerpt ) ) : ?>
		<p class="mt-4 max-w-2xl text-sm leading-relaxed text-muted">
			<?php echo esc_html( $themegallery_excerpt ); ?>
		</p>
	<?php endif; ?>
</section>

<?php if ( '' !== trim( $themegallery_content ) ) : ?>
	<section class="mt-12">
		<?php themegallery_section_heading( themegallery_mod( 'single_overview_title' ) ); ?>

		<div class="entry-content mt-4 max-w-2xl">
			<?php
			the_content();

			wp_link_pages(
				[
					'before'      => '<nav class="mt-8 flex flex-wrap items-center gap-2 text-[11px] font-black uppercase tracking-wider text-muted" aria-label="' . esc_attr__( 'Post sections', 'themegallery' ) . '">',
					'after'       => '</nav>',
					'link_before' => '<span class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-sharp border border-subtle bg-panel px-2 text-accent">',
					'link_after'  => '</span>',
				]
			);
			?>
		</div>
	</section>
<?php endif; ?>
