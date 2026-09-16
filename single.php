<?php
/**
 * A single catalog entry.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$themegallery_has_panel = false;

	foreach ( [ 'price', 'purchase_url', 'preview_url', 'version', 'updated', 'requires_wp', 'sales' ] as $themegallery_field ) {
		if ( '' !== themegallery_meta( $themegallery_field ) ) {
			$themegallery_has_panel = true;

			break;
		}
	}

	if ( ! $themegallery_has_panel && themegallery_repeater( 'checklist' ) ) {
		$themegallery_has_panel = true;
	}

	$themegallery_main_column = $themegallery_has_panel ? 'lg:col-span-8' : 'lg:col-span-12';
	?>

	<div class="mx-auto max-w-7xl px-4 pt-6">
		<?php themegallery_breadcrumbs(); ?>
	</div>

	<main id="primary" class="mx-auto max-w-7xl px-4 py-8">
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
				<div class="<?php echo esc_attr( $themegallery_main_column ); ?>">
					<?php
					get_template_part( 'template-parts/single/gallery' );
					get_template_part( 'template-parts/content-single' );
					get_template_part( 'template-parts/single/features' );
					get_template_part( 'template-parts/single/changelog' );
					?>
				</div>

				<?php if ( $themegallery_has_panel ) : ?>
					<aside id="buy" class="lg:col-span-4">
						<?php get_template_part( 'template-parts/single/purchase-box' ); ?>
					</aside>
				<?php endif; ?>
			</div>
		</article>

		<?php get_template_part( 'template-parts/related-posts' ); ?>
	</main>

	<?php
endwhile;

get_footer();
