<?php
/**
 * A category archive.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$themegallery_term = get_queried_object();
?>

<?php
get_template_part(
	'template-parts/archive-header',
	null,
	[
		'variant'      => 'category',
		'show_stats'   => false,
		'show_children' => true,
	]
);

get_template_part(
	'template-parts/filter-bar',
	null,
	[
		'context'    => 'category',
		'bordered'   => true,
		'show_count' => false,
	]
);
?>

<main id="primary" class="mx-auto max-w-7xl px-4 py-10">
	<?php if ( have_posts() ) : ?>

		<p class="mb-6 text-[10px] font-bold uppercase tracking-widest text-muted" aria-live="polite">
			<?php
			printf(
				esc_html__( 'Showing %1$s of %2$s %3$s themes', 'themegallery' ),
				'<span class="font-black text-bright" data-count>' . esc_html( number_format_i18n( $wp_query->post_count ) ) . '</span>',
				'<span class="font-black text-bright">' . esc_html( number_format_i18n( $wp_query->found_posts ) ) . '</span>',
				esc_html( $themegallery_term instanceof WP_Term ? strtolower( $themegallery_term->name ) : '' )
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

	<?php
	$themegallery_siblings = themegallery_get_sibling_terms(
		'category',
		$themegallery_term instanceof WP_Term ? $themegallery_term->term_id : 0,
		8
	);

	if ( $themegallery_siblings ) :
		?>
		<section class="mt-16 border-t border-subtle pt-8">
			<?php
			themegallery_section_heading( themegallery_mod( 'archive_other_title' ) );
			themegallery_term_pill_row( $themegallery_siblings );
			?>
		</section>
		<?php
	endif;
	?>
</main>

<?php
get_footer();
