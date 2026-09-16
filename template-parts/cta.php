<?php
/**
 * The call-to-action below the catalog on the blog home.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_eyebrow = themegallery_mod( 'cta_eyebrow' );
$themegallery_title   = themegallery_mod( 'cta_title' );
$themegallery_text    = themegallery_mod( 'cta_text' );

if ( '' === trim( $themegallery_title ) && '' === trim( $themegallery_text ) ) {
	return;
}
?>

<section id="pricing" class="border-y border-subtle bg-panel">
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 lg:flex-row lg:items-center lg:justify-between">
		<div class="max-w-2xl">
			<?php if ( '' !== trim( $themegallery_eyebrow ) ) : ?>
				<p class="text-[10px] font-bold uppercase tracking-widest text-pop">
					<?php echo esc_html( $themegallery_eyebrow ); ?>
				</p>
			<?php endif; ?>

			<?php if ( '' !== trim( $themegallery_title ) ) : ?>
				<h2 class="mt-4 text-2xl font-black tracking-tighter text-bright sm:text-3xl">
					<?php echo esc_html( $themegallery_title ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( '' !== trim( $themegallery_text ) ) : ?>
				<p class="mt-4 text-sm leading-relaxed text-muted">
					<?php echo wp_kses_post( $themegallery_text ); ?>
				</p>
			<?php endif; ?>
		</div>

		<div class="flex flex-wrap gap-2">
			<?php
			themegallery_link_button(
				[
					'url'   => themegallery_mod_url( 'cta_btn1_url' ),
					'label' => themegallery_mod( 'cta_btn1_text' ),
					'icon'  => themegallery_mod( 'cta_btn1_icon' ),
					'style' => 'primary',
				]
			);

			themegallery_link_button(
				[
					'url'   => themegallery_mod_url( 'cta_btn2_url' ),
					'label' => themegallery_mod( 'cta_btn2_text' ),
					'icon'  => themegallery_mod( 'cta_btn2_icon' ),
					'style' => 'ghost',
				]
			);
			?>
		</div>
	</div>
</section>
