<?php
/**
 * The feature grid on a single catalog entry.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_features = themegallery_repeater( 'features' );

if ( ! $themegallery_features ) {
	return;
}
?>

<section class="mt-12">
	<?php themegallery_section_heading( themegallery_mod( 'single_features_title' ) ); ?>

	<div class="mt-5 grid gap-4 sm:grid-cols-2">
		<?php foreach ( $themegallery_features as $themegallery_feature ) : ?>
			<div class="flex gap-3 rounded-sharp border border-subtle bg-panel p-4">
				<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sharp border border-subtle bg-surface text-pop">
					<?php themegallery_icon( isset( $themegallery_feature['icon'] ) ? $themegallery_feature['icon'] : '', 'text-[11px]' ); ?>
				</span>

				<div>
					<?php if ( ! empty( $themegallery_feature['title'] ) ) : ?>
						<h3 class="text-[11px] font-black uppercase tracking-wider text-bright">
							<?php echo esc_html( $themegallery_feature['title'] ); ?>
						</h3>
					<?php endif; ?>

					<?php if ( ! empty( $themegallery_feature['text'] ) ) : ?>
						<p class="mt-1.5 text-xs leading-relaxed text-muted">
							<?php echo esc_html( $themegallery_feature['text'] ); ?>
						</p>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
