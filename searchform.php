<?php
/**
 * The search form.
 */

defined( 'ABSPATH' ) || exit;

$themegallery_variant = isset( $args['themegallery_variant'] ) ? $args['themegallery_variant'] : 'hero';
$themegallery_field   = wp_unique_id( 'themegallery-search-' );

$themegallery_placeholder = 'compact' === $themegallery_variant
	? themegallery_mod( 'e404_placeholder' )
	: themegallery_mod( 'search_placeholder' );

$themegallery_wrapper = isset( $args['themegallery_class'] ) ? $args['themegallery_class'] : 'mt-6';
?>

<form
	class="<?php echo esc_attr( $themegallery_wrapper ); ?>"
	role="search"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	method="get"
>
	<label class="sr-only" for="<?php echo esc_attr( $themegallery_field ); ?>">
		<?php esc_html_e( 'Search themes', 'themegallery' ); ?>
	</label>

	<span class="relative block">
		<?php if ( 'compact' === $themegallery_variant ) : ?>
			<i
				class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[11px] text-muted"
				aria-hidden="true"
			></i>
		<?php else : ?>
			<svg
				class="pointer-events-none absolute left-4 top-1/2 h-[1.125rem] w-[1.125rem] -translate-y-1/2 text-muted"
				fill="none"
				viewBox="0 0 24 24"
				stroke="currentColor"
				aria-hidden="true"
			>
				<path
					stroke-linecap="round"
					stroke-linejoin="round"
					stroke-width="2"
					d="M21 21l-4.3-4.3M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"
				/>
			</svg>
		<?php endif; ?>

		<input
			id="<?php echo esc_attr( $themegallery_field ); ?>"
			name="s"
			type="search"
			class="focus:outline-none focus:ring-2 focus:ring-pop w-full rounded-sharp border border-subtle bg-panel py-3 pl-10 pr-28 text-sm text-bright placeholder:text-muted"
			placeholder="<?php echo esc_attr( $themegallery_placeholder ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			autocomplete="off"
			<?php echo 'hero' === $themegallery_variant ? 'data-search-input' : ''; ?>
		/>

		<?php if ( 'hero' === $themegallery_variant ) : ?>
			<button
				type="button"
				class="absolute right-2 top-1/2 inline-flex -translate-y-1/2 items-center gap-2 rounded-sharp bg-pop px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-surface transition-opacity hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
				data-search-clear
			>
				<?php esc_html_e( 'Clear', 'themegallery' ); ?>
			</button>
		<?php else : ?>
			<button
				type="submit"
				class="absolute right-2 top-1/2 inline-flex -translate-y-1/2 items-center gap-2 rounded-sharp bg-pop px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-surface transition-opacity hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
			>
				<?php esc_html_e( 'Search', 'themegallery' ); ?>
			</button>
		<?php endif; ?>
	</span>

	<?php if ( 'hero' === $themegallery_variant ) : ?>
		<noscript>
			<button
				type="submit"
				class="mt-3 inline-flex items-center gap-2 rounded-sharp bg-pop px-4 py-2.5 text-[11px] font-black uppercase tracking-wider text-surface transition-opacity hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
			>
				<?php esc_html_e( 'Search', 'themegallery' ); ?>
			</button>
		</noscript>
	<?php endif; ?>
</form>
