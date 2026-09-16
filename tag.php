<?php
/**
 * A tag archive.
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
		'variant'    => 'tag',
		'show_stats' => false,
	]
);

get_template_part(
	'template-parts/filter-bar',
	null,
	[
		'context'    => 'tag',
		'bordered'   => true,
		'show_count' => true,
	]
);
?>

<main id="primary" class="mx-auto max-w-7xl px-4 py-10">
	<?php if ( have_posts() ) : ?>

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
	$themegallery_related_tags = themegallery_get_sibling_terms(
		'post_tag',
		$themegallery_term instanceof WP_Term ? $themegallery_term->term_id : 0,
		8
	);

	if ( $themegallery_related_tags ) :
		?>
		<section class="mt-16 border-t border-subtle pt-8">
			<?php
			themegallery_section_heading( themegallery_mod( 'tag_related_title' ) );
			themegallery_term_pill_row( $themegallery_related_tags );
			?>
		</section>
		<?php
	endif;
	?>
</main>

<?php
get_footer();
