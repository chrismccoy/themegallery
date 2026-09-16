<?php
/**
 * The panelled head band above a static page.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_intro = themegallery_excerpt();
?>

<section class="border-b border-subtle bg-panel">
	<div class="mx-auto max-w-7xl px-4 py-10">
		<?php themegallery_breadcrumbs(); ?>

		<h1 class="mt-5 text-3xl font-black tracking-tighter text-bright sm:text-5xl">
			<?php the_title(); ?>
		</h1>

		<?php if ( '' !== trim( $themegallery_intro ) ) : ?>
			<p class="mt-4 max-w-3xl text-sm leading-relaxed text-muted">
				<?php echo esc_html( $themegallery_intro ); ?>
			</p>
		<?php endif; ?>

		<?php themegallery_updated_date(); ?>
	</div>
</section>
