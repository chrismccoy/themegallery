<?php
/**
 * The not-found page.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$themegallery_popular_ids = themegallery_get_popular_posts( 3 );

$themegallery_popular = null;

if ( $themegallery_popular_ids ) {
	$themegallery_popular = new WP_Query(
		[
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'post__in'            => $themegallery_popular_ids,
			'orderby'             => 'post__in',
			'posts_per_page'      => count( $themegallery_popular_ids ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		]
	);
}
?>

<main id="primary">
	<section id="recover" class="border-b border-subtle bg-panel">
		<div class="mx-auto max-w-3xl px-4 py-20 text-center">
			<p class="text-[10px] font-bold uppercase tracking-widest text-warm">
				<?php echo esc_html( themegallery_mod( 'e404_eyebrow' ) ); ?>
			</p>

			<h1 class="mt-4 text-3xl font-black tracking-tighter text-bright sm:text-5xl">
				<?php echo esc_html( themegallery_mod( 'e404_title' ) ); ?>
			</h1>

			<?php $themegallery_text = themegallery_mod( 'e404_text' ); ?>
			<?php if ( '' !== trim( $themegallery_text ) ) : ?>
				<p class="mx-auto mt-4 max-w-lg text-sm leading-relaxed text-muted">
					<?php echo wp_kses_post( $themegallery_text ); ?>
				</p>
			<?php endif; ?>

			<?php
			get_search_form(
				[
					'themegallery_variant' => 'compact',
					'themegallery_class'   => 'mx-auto mt-8 max-w-xl',
				]
			);
			?>

			<div class="mt-6 flex flex-wrap justify-center gap-2">
				<?php
				for ( $themegallery_i = 1; $themegallery_i <= 5; $themegallery_i++ ) {
					$themegallery_label = themegallery_mod( 'e404_link' . $themegallery_i . '_text' );

					if ( '' === trim( $themegallery_label ) ) {
						continue;
					}

					themegallery_link_button(
						[
							'url'   => themegallery_mod_url( 'e404_link' . $themegallery_i . '_url', 1 === $themegallery_i ? 'home' : 'posts' ),
							'label' => $themegallery_label,
							'icon'  => themegallery_mod( 'e404_link' . $themegallery_i . '_icon' ),
							'style' => 'ghost',
							'size'  => 'sm',
						]
					);
				}
				?>
			</div>
		</div>
	</section>

	<?php if ( $themegallery_popular instanceof WP_Query && $themegallery_popular->have_posts() ) : ?>
		<section class="mx-auto max-w-7xl px-4 py-12">
			<?php themegallery_section_heading( themegallery_mod( 'e404_popular_title' ) ); ?>

			<?php $themegallery_popular_text = themegallery_mod( 'e404_popular_text' ); ?>
			<?php if ( '' !== trim( $themegallery_popular_text ) ) : ?>
				<p class="mt-3 text-[10px] font-bold uppercase tracking-widest text-muted">
					<?php echo esc_html( $themegallery_popular_text ); ?>
				</p>
			<?php endif; ?>

			<div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				while ( $themegallery_popular->have_posts() ) :
					$themegallery_popular->the_post();

					get_template_part(
						'template-parts/content-card',
						null,
						[
							'heading'      => 'h3',
							'star'         => 'fa',
							'show_terms'   => false,
							'show_actions' => false,
							'show_badge'   => false,
						]
					);
				endwhile;

				wp_reset_postdata();
				?>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
