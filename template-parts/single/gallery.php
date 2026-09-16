<?php
/**
 * The gallery at the top of a single catalog entry.
 */

defined( 'ABSPATH' ) || exit;

if ( ! has_post_thumbnail() ) {
	return;
}

$themegallery_items = themegallery_gallery_items();
?>

<section id="gallery">
	<div class="aspect-[16/10] overflow-hidden rounded-sharp border border-subtle bg-panel">
		<?php
		the_post_thumbnail(
			'themegallery-gallery',
			[
				'class'          => 'h-full w-full object-cover',
				'fetchpriority'  => 'high',
				'data-shot-main' => '',
			]
		);
		?>
	</div>

	<?php if ( $themegallery_items ) : ?>
		<div class="mt-3 grid grid-cols-4 gap-3">
			<?php foreach ( $themegallery_items as $themegallery_index => $themegallery_item ) : ?>
				<button
					type="button"
					class="block aspect-[4/3] w-full overflow-hidden rounded-sharp border border-subtle bg-panel transition-colors hover:border-pop/30 aria-pressed:border-pop focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
					aria-pressed="false"
					data-shot="<?php echo esc_url( $themegallery_item['full'] ); ?>"
					data-alt="<?php echo esc_attr( $themegallery_item['alt'] ); ?>"
				>
					<img
						class="h-full w-full object-cover"
						src="<?php echo esc_url( $themegallery_item['thumb'] ); ?>"
						alt="<?php echo esc_attr( $themegallery_item['alt'] ); ?>"
						loading="lazy"
					/>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
