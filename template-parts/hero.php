<?php
/**
 * The blog home hero and its status panel.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_eyebrow = themegallery_mod( 'hero_eyebrow' );
$themegallery_title   = themegallery_mod( 'hero_title' );
$themegallery_text    = themegallery_mod( 'hero_text' );

$themegallery_stats = [];

for ( $themegallery_i = 1; $themegallery_i <= 4; $themegallery_i++ ) {
	$themegallery_label = themegallery_mod( 'stat' . $themegallery_i . '_label' );
	$themegallery_value = themegallery_mod( 'stat' . $themegallery_i . '_value' );

	if ( '' !== trim( $themegallery_label ) || '' !== trim( $themegallery_value ) ) {
		$themegallery_stats[] = [
			'index' => $themegallery_i,
			'label' => $themegallery_label,
			'value' => $themegallery_value,
		];
	}
}

$themegallery_panel_title = themegallery_mod( 'hero_panel_title' );
$themegallery_has_panel   = $themegallery_stats || '' !== trim( $themegallery_panel_title );
?>

<section id="themegallery-hero" class="mx-auto max-w-7xl px-4 pb-12 pt-16">
	<div class="grid gap-10 lg:grid-cols-12 lg:items-end">
		<div class="<?php echo $themegallery_has_panel ? 'lg:col-span-8' : 'lg:col-span-12'; ?>">
			<?php if ( '' !== trim( $themegallery_eyebrow ) ) : ?>
				<p class="text-[10px] font-bold uppercase tracking-widest text-muted">
					<?php echo esc_html( $themegallery_eyebrow ); ?>
				</p>
			<?php endif; ?>

			<h1 class="mt-5 text-4xl font-black tracking-tighter text-bright sm:text-5xl lg:text-6xl">
				<?php echo esc_html( '' !== trim( $themegallery_title ) ? $themegallery_title : get_bloginfo( 'name' ) ); ?>
			</h1>

			<?php if ( '' !== trim( $themegallery_text ) ) : ?>
				<p class="mt-5 max-w-2xl text-sm leading-relaxed text-muted">
					<?php echo wp_kses_post( $themegallery_text ); ?>
				</p>
			<?php endif; ?>

			<div class="mt-8 flex flex-wrap gap-2">
				<?php
				themegallery_link_button(
					[
						'url'   => themegallery_mod_url( 'hero_cta1_url' ),
						'label' => themegallery_mod( 'hero_cta1_text' ),
						'icon'  => themegallery_mod( 'hero_cta1_icon' ),
						'style' => 'primary',
					]
				);

				themegallery_link_button(
					[
						'url'   => themegallery_mod_url( 'hero_cta2_url' ),
						'label' => themegallery_mod( 'hero_cta2_text' ),
						'icon'  => themegallery_mod( 'hero_cta2_icon' ),
						'style' => 'secondary',
					]
				);
				?>
			</div>
		</div>

		<?php if ( $themegallery_has_panel ) : ?>
			<aside class="lg:col-span-4">
				<div class="rounded-sharp border border-subtle bg-panel p-5">
					<?php if ( '' !== trim( $themegallery_panel_title ) ) : ?>
						<p class="border-b border-subtle pb-2 text-[10px] font-bold uppercase tracking-widest text-accent">
							<?php echo esc_html( $themegallery_panel_title ); ?>
						</p>
					<?php endif; ?>

					<?php if ( $themegallery_stats ) : ?>
						<dl class="mt-4 space-y-3">
							<?php foreach ( $themegallery_stats as $themegallery_stat ) : ?>
								<div class="flex items-baseline justify-between gap-4">
									<dt class="text-[10px] font-bold uppercase tracking-widest text-muted">
										<?php echo esc_html( $themegallery_stat['label'] ); ?>
									</dt>

									<?php if ( 4 === $themegallery_stat['index'] ) : ?>
										<dd class="inline-flex items-center gap-2 text-[11px] font-black uppercase tracking-wider text-pop">
											<span class="h-1.5 w-1.5 rounded-full bg-pop animate-pulse" aria-hidden="true"></span>
											<?php echo esc_html( $themegallery_stat['value'] ); ?>
										</dd>
									<?php else : ?>
										<dd class="text-xl font-black tracking-tighter <?php echo 2 === $themegallery_stat['index'] ? 'text-warm' : 'text-bright'; ?>">
											<?php echo esc_html( $themegallery_stat['value'] ); ?>
										</dd>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>
				</div>
			</aside>
		<?php endif; ?>
	</div>
</section>
