<?php
/**
 * Search results.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$themegallery_popular = themegallery_mod_list( 'search_popular_terms' );
?>

<section class="border-b border-subtle bg-panel">
	<div class="mx-auto max-w-3xl px-4 py-12">
		<h1 class="font-black tracking-tighter text-[2.25rem] sm:text-[2.75rem]">
			<?php echo esc_html( themegallery_mod( 'search_title' ) ); ?>
		</h1>

		<?php $themegallery_search_text = themegallery_mod( 'search_text' ); ?>
		<?php if ( '' !== trim( $themegallery_search_text ) ) : ?>
			<p class="mt-3 text-muted"><?php echo wp_kses_post( $themegallery_search_text ); ?></p>
		<?php endif; ?>

		<?php get_search_form( [ 'themegallery_variant' => 'hero' ] ); ?>

		<?php if ( $themegallery_popular ) : ?>
			<div class="mt-5 flex flex-wrap items-center gap-2">
				<span class="mr-1 text-[10px] font-bold uppercase tracking-widest text-muted">
					<?php echo esc_html( themegallery_mod( 'search_popular_label' ) ); ?>
				</span>

				<?php foreach ( $themegallery_popular as $themegallery_term ) : ?>
					<button
						type="button"
						class="inline-flex items-center gap-2 rounded-sharp border border-subtle bg-panel px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-accent transition-colors hover:border-pop/30 hover:text-pop focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
						data-search-term="<?php echo esc_attr( $themegallery_term ); ?>"
					>
						<?php echo esc_html( $themegallery_term ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<main id="primary" class="mx-auto max-w-7xl px-4 py-10">
	<?php if ( have_posts() ) : ?>

		<p class="mb-6 text-[10px] font-bold uppercase tracking-widest text-muted" aria-live="polite">
			<?php
			if ( '' === trim( (string) get_search_query() ) ) {
				printf(
					esc_html__( 'Showing %1$s of %2$s themes', 'themegallery' ),
					'<span class="font-black text-bright" data-count>' . esc_html( number_format_i18n( $wp_query->post_count ) ) . '</span>',
					'<span class="font-black text-bright">' . esc_html( number_format_i18n( $wp_query->found_posts ) ) . '</span>'
				);
			} else {
				printf(
					esc_html__( '%1$s results for %2$s', 'themegallery' ),
					'<span class="font-black text-bright" data-count>' . esc_html( number_format_i18n( $wp_query->post_count ) ) . '</span>',
					'<span class="font-black text-bright">“<span data-query-echo>' . esc_html( get_search_query() ) . '</span>”</span>'
				);
			}
			?>
		</p>

		<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3" data-grid>
			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part(
					'template-parts/content-card',
					null,
					[
						'heading'      => 'h2',
						'star'         => 'svg',
						'show_terms'   => true,
						'show_actions' => true,
						'taxonomies'   => [ 'category', 'post_tag' ],
						'keywords'     => true,
					]
				);
			endwhile;
			?>
		</div>

		<?php
		get_template_part(
			'template-parts/content-none',
			null,
			[
				'variant' => 'search',
				'hidden'  => true,
			]
		);

		themegallery_pagination();
		?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content-none', null, [ 'variant' => 'search' ] ); ?>

	<?php endif; ?>
</main>

<?php
get_footer();
