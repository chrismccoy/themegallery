<?php
/**
 * A static page.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	ob_start();
	the_content();
	$themegallery_content = ob_get_clean();

	$themegallery_headings  = themegallery_get_content_headings();
	$themegallery_help_text = themegallery_mod( 'page_help_text' );
	$themegallery_has_aside = count( $themegallery_headings ) > 1 || '' !== trim( $themegallery_help_text );

	$themegallery_main_column = $themegallery_has_aside ? 'lg:col-span-8' : 'lg:col-span-12';
	?>

	<?php get_template_part( 'template-parts/content-page', null, [ 'position' => 'head' ] ); ?>

	<main id="primary" class="mx-auto max-w-7xl px-4 py-10">
		<div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-content ' . $themegallery_main_column ); ?>>
				<?php
				echo $themegallery_content;

				wp_link_pages(
					[
						'before'      => '<nav class="mt-8 flex flex-wrap items-center gap-2 text-[11px] font-black uppercase tracking-wider text-muted" aria-label="' . esc_attr__( 'Page sections', 'themegallery' ) . '">',
						'after'       => '</nav>',
						'link_before' => '<span class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-sharp border border-subtle bg-panel px-2 text-accent">',
						'link_after'  => '</span>',
					]
				);
				?>
			</article>

			<?php if ( $themegallery_has_aside ) : ?>
				<aside class="lg:col-span-4">
					<?php
					get_template_part(
						'template-parts/page/toc',
						null,
						[ 'headings' => $themegallery_headings ]
					);
					?>
				</aside>
			<?php endif; ?>
		</div>
	</main>

	<?php
endwhile;

get_footer();
