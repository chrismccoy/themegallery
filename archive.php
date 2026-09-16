<?php
/**
 * A generic archive view.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php
get_template_part(
	'template-parts/archive-header',
	null,
	[
		'variant'    => 'archive',
		'show_stats' => true,
	]
);

get_template_part(
	'template-parts/filter-bar',
	null,
	[
		'context'   => 'archive',
		'bordered'  => true,
		'show_count' => false,
	]
);
?>

<main id="primary" class="mx-auto max-w-7xl px-4 py-10">
	<?php if ( have_posts() ) : ?>

		<p class="mb-6 text-[10px] font-bold uppercase tracking-widest text-muted" aria-live="polite">
			<?php
			printf(
				esc_html__( 'Showing %1$s of %2$s themes', 'themegallery' ),
				'<span class="font-black text-bright" data-count>' . esc_html( number_format_i18n( $wp_query->post_count ) ) . '</span>',
				'<span class="font-black text-bright">' . esc_html( number_format_i18n( $wp_query->found_posts ) ) . '</span>'
			);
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
					]
				);
			endwhile;
			?>
		</div>

		<?php themegallery_pagination(); ?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content-none', null, [ 'variant' => 'panel' ] ); ?>

	<?php endif; ?>
</main>

<?php
get_footer();
