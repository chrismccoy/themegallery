<?php
/**
 * The changelog timeline on a single catalog entry.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_changelog = themegallery_repeater( 'changelog' );

if ( ! $themegallery_changelog ) {
	return;
}

$themegallery_line = 'after:absolute after:-bottom-6 after:left-1 after:top-[1.2rem] after:w-px after:bg-subtle after:content-[\'\'] last:after:hidden';
?>

<section class="mt-12">
	<?php themegallery_section_heading( themegallery_mod( 'single_changelog_title' ) ); ?>

	<ol class="mt-5 space-y-6">
		<?php foreach ( $themegallery_changelog as $themegallery_index => $themegallery_entry ) : ?>
			<?php
			$themegallery_dot = 0 === $themegallery_index
				? 'before:absolute before:left-0 before:top-[0.35rem] before:h-[9px] before:w-[9px] before:rounded-full before:bg-pop before:content-[\'\']'
				: 'before:absolute before:left-0 before:top-[0.35rem] before:h-[9px] before:w-[9px] before:rounded-full before:bg-subtle before:content-[\'\']';
			?>
			<li class="relative pl-6 <?php echo esc_attr( $themegallery_dot . ' ' . $themegallery_line ); ?>">
				<div class="flex flex-wrap items-baseline gap-x-3">
					<?php if ( ! empty( $themegallery_entry['version'] ) ) : ?>
						<span class="text-[11px] font-black uppercase tracking-wider text-bright">
							<?php echo esc_html( $themegallery_entry['version'] ); ?>
						</span>
					<?php endif; ?>

					<?php if ( ! empty( $themegallery_entry['date'] ) ) : ?>
						<span class="text-[10px] font-bold uppercase tracking-widest text-muted">
							<?php echo esc_html( $themegallery_entry['date'] ); ?>
						</span>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $themegallery_entry['text'] ) ) : ?>
					<p class="mt-2 text-xs leading-relaxed text-muted">
						<?php echo esc_html( $themegallery_entry['text'] ); ?>
					</p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
