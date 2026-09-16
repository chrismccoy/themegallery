<?php
/**
 * The blog home, and the fallback for any archive without a more specific
 * template (date and author views).
 */

defined( 'ABSPATH' ) || exit;

get_header();

$themegallery_is_home = is_home() || is_front_page();
?>

<main id="primary">
	<?php
	if ( $themegallery_is_home ) {
		if ( is_paged() ) {
			printf(
				'<h1 class="sr-only">%s</h1>',
				esc_html(
					sprintf(
						__( 'Catalog, page %s', 'themegallery' ),
						number_format_i18n( max( 1, (int) get_query_var( 'paged' ) ) )
					)
				)
			);
		} else {
			get_template_part( 'template-parts/hero' );
		}
	} else {
		get_template_part(
			'template-parts/archive-header',
			null,
			[ 'variant' => 'archive' ]
		);
	}
	?>

	<section id="catalog" class="mx-auto max-w-7xl px-4 pb-20<?php echo $themegallery_is_home ? '' : ' pt-10'; ?>">
		<?php
		if ( $themegallery_is_home ) {
			themegallery_section_heading( themegallery_mod( 'catalog_title' ), 'h2', 'mb-4' );
		}

		get_template_part(
			'template-parts/filter-bar',
			null,
			[
				'context'    => $themegallery_is_home ? 'home' : 'archive',
				'show_count' => true,
			]
		);
		?>

		<?php if ( have_posts() ) : ?>

			<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3" data-grid>
				<?php
				while ( have_posts() ) :
					the_post();

					get_template_part(
						'template-parts/content-card',
						null,
						[
							'heading'      => 'h3',
							'star'         => 'fa',
							'show_terms'   => true,
							'show_actions' => true,
						]
					);
				endwhile;
				?>
			</div>

			<?php
			themegallery_pagination( null, 'mt-10' );

			if ( $themegallery_is_home ) :
				$themegallery_all_text = themegallery_mod( 'catalog_all_text' );

				if ( '' !== $themegallery_all_text ) :
					?>
					<p class="mt-6 text-center">
						<a
							href="<?php echo esc_url( themegallery_mod_url( 'catalog_all_url' ) ); ?>"
							class="inline-flex items-center gap-2 text-[11px] font-black uppercase tracking-wider text-pop transition-colors hover:text-warm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
						>
							<?php
							themegallery_icon( 'fa-solid fa-arrow-right' );
							echo esc_html( $themegallery_all_text );
							?>
						</a>
					</p>
					<?php
				endif;
			endif;
			?>

		<?php else : ?>

			<?php get_template_part( 'template-parts/content-none', null, [ 'variant' => 'panel' ] ); ?>

		<?php endif; ?>
	</section>

	<?php
	if ( $themegallery_is_home ) {
		get_template_part( 'template-parts/cta' );
	}
	?>
</main>

<?php
get_footer();
