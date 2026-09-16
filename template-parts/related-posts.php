<?php
/**
 * The related entries row at the foot of a single catalog entry.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_related = themegallery_get_related_posts( get_the_ID(), 3 );

if ( ! $themegallery_related ) {
	return;
}

$themegallery_query = new WP_Query(
	[
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__in'            => $themegallery_related,
		'orderby'             => 'post__in',
		'posts_per_page'      => count( $themegallery_related ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	]
);

if ( ! $themegallery_query->have_posts() ) {
	return;
}
?>

<section class="mt-16 border-t border-subtle pt-10">
	<?php themegallery_section_heading( themegallery_mod( 'single_related_title' ) ); ?>

	<div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
		<?php
		while ( $themegallery_query->have_posts() ) :
			$themegallery_query->the_post();

			get_template_part(
				'template-parts/content-card',
				null,
				[
					'heading'      => 'h3',
					'star'         => 'fa',
					'show_terms'   => false,
					'show_actions' => false,
					'show_badge'   => false,
				]
			);
		endwhile;

		wp_reset_postdata();
		?>
	</div>
</section>
