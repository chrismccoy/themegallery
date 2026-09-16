<?php
/**
 * The sticky purchase panel beside a single catalog entry.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_price     = themegallery_meta( 'price' );
$themegallery_price_old = themegallery_meta( 'price_old' );
$themegallery_note      = themegallery_meta( 'price_note' );

$themegallery_purchase_url   = themegallery_meta( 'purchase_url' );
$themegallery_purchase_label = themegallery_meta( 'purchase_label' );
$themegallery_preview_url    = themegallery_meta( 'preview_url' );
$themegallery_preview_label  = themegallery_meta( 'preview_label' );

$themegallery_checklist = themegallery_repeater( 'checklist' );

$themegallery_specs = [];

foreach ( [
	'version'     => 'single_spec_version',
	'updated'     => 'single_spec_updated',
	'requires_wp' => 'single_spec_requires',
	'sales'       => 'single_spec_sales',
] as $themegallery_key => $themegallery_label_key ) {
	$themegallery_value = themegallery_meta( $themegallery_key );

	if ( '' !== $themegallery_value ) {
		$themegallery_specs[] = [
			'label' => themegallery_mod( $themegallery_label_key ),
			'value' => 'sales' === $themegallery_key
				? number_format_i18n( (int) preg_replace( '/[^0-9]/', '', $themegallery_value ) )
				: $themegallery_value,
		];
	}
}

$themegallery_has_buttons = '' !== $themegallery_purchase_url || '' !== $themegallery_preview_url;
?>

<div class="sticky top-[60px] rounded-sharp border border-subtle bg-panel p-5">
	<?php if ( '' !== $themegallery_price ) : ?>
		<div class="flex items-baseline gap-3">
			<span class="text-4xl font-black tracking-tighter text-bright">
				<?php echo esc_html( $themegallery_price ); ?>
			</span>

			<?php if ( '' !== $themegallery_price_old ) : ?>
				<span class="text-sm text-muted line-through">
					<span class="sr-only"><?php esc_html_e( 'Previous price:', 'themegallery' ); ?> </span>
					<?php echo esc_html( $themegallery_price_old ); ?>
				</span>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( '' !== $themegallery_note ) : ?>
		<p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-warm">
			<?php echo esc_html( $themegallery_note ); ?>
		</p>
	<?php endif; ?>

	<?php if ( $themegallery_has_buttons ) : ?>
		<div class="mt-5 flex flex-col gap-2">
			<?php
			themegallery_link_button(
				[
					'url'   => $themegallery_purchase_url,
					'label' => '' !== $themegallery_purchase_label ? $themegallery_purchase_label : __( 'Purchase theme', 'themegallery' ),
					'icon'  => 'fa-solid fa-bolt',
					'style' => 'primary',
					'extra' => 'justify-center',
				]
			);

			themegallery_link_button(
				[
					'url'   => $themegallery_preview_url,
					'label' => '' !== $themegallery_preview_label ? $themegallery_preview_label : __( 'Live preview', 'themegallery' ),
					'icon'  => 'fa-solid fa-eye',
					'style' => 'ghost',
					'extra' => 'justify-center',
				]
			);
			?>
		</div>
	<?php endif; ?>

	<?php if ( $themegallery_checklist ) : ?>
		<hr class="my-5 border-subtle" />

		<ul class="space-y-3 text-xs text-muted">
			<?php foreach ( $themegallery_checklist as $themegallery_item ) : ?>
				<?php if ( ! empty( $themegallery_item['text'] ) ) : ?>
					<li class="flex gap-2.5">
						<?php themegallery_icon( 'fa-solid fa-check', 'mt-0.5 text-[9px] text-pop' ); ?>
						<?php echo esc_html( $themegallery_item['text'] ); ?>
					</li>
				<?php endif; ?>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $themegallery_specs ) : ?>
		<hr class="my-5 border-subtle" />

		<table class="w-full border-collapse text-xs">
			<caption class="sr-only"><?php esc_html_e( 'Theme details', 'themegallery' ); ?></caption>
			<tbody>
				<?php foreach ( $themegallery_specs as $themegallery_spec ) : ?>
					<tr class="border-b border-subtle last:border-b-0">
						<th scope="row" class="py-2 text-left text-[10px] font-bold uppercase tracking-widest text-muted">
							<?php echo esc_html( $themegallery_spec['label'] ); ?>
						</th>
						<td class="py-2 text-right font-black text-bright">
							<?php echo esc_html( $themegallery_spec['value'] ); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>
