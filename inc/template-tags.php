<?php
/**
 * Template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'themegallery_icon' ) ) :
	/**
	 * Print a decorative Font Awesome glyph.
	 */
	function themegallery_icon( $classes, $size = 'text-[9px]' ) {
		$classes = themegallery_sanitize_icon_class( $classes );

		if ( '' === $classes ) {
			return;
		}

		printf(
			'<i class="%1$s %2$s" aria-hidden="true"></i>',
			esc_attr( $classes ),
			esc_attr( $size )
		);
	}
endif;

if ( ! function_exists( 'themegallery_link_button' ) ) :
	/**
	 * Print one of the design's three button styles as an anchor.
	 */
	function themegallery_link_button( $args ) {
		$args = wp_parse_args(
			$args,
			[
				'url'     => '',
				'label'   => '',
				'icon'    => '',
				'style'   => 'primary',
				'size'    => 'md',
				'extra'   => '',
				'current' => '',
			]
		);

		if ( '' === $args['url'] || '' === $args['label'] ) {
			return;
		}

		$focus = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop';
		$base  = 'inline-flex items-center gap-2 rounded-sharp text-[11px] font-black uppercase tracking-wider ' . $focus;
		$pad   = 'sm' === $args['size'] ? 'px-3 py-1.5' : 'px-4 py-2.5';

		switch ( $args['style'] ) {
			case 'secondary':
				$style = 'border border-subtle bg-panel text-accent transition-colors hover:border-pop/30 hover:text-pop';
				break;

			case 'ghost':
				$style = 'border border-subtle bg-surface text-accent transition-colors hover:border-pop/30 hover:text-pop';
				break;

			case 'primary':
			default:
				$style = 'bg-pop text-surface transition-opacity hover:opacity-90';
				break;
		}

		printf(
			'<a href="%1$s" class="%2$s"%3$s>',
			esc_url( $args['url'] ),
			esc_attr( trim( $base . ' ' . $pad . ' ' . $style . ' ' . $args['extra'] ) ),
			'page' === $args['current'] ? ' aria-current="page"' : ''
		);

		themegallery_icon( $args['icon'] );

		echo esc_html( $args['label'] );
		echo '</a>';
	}
endif;

if ( ! function_exists( 'themegallery_site_brand' ) ) :
	/**
	 * Print the wordmark: a cyan status dot followed by the site name.
	 */
	function themegallery_site_brand( $variant = 'header' ) {
		$dot_classes = 'header' === $variant
			? 'h-1.5 w-1.5 rounded-full bg-pop animate-pulse'
			: 'h-1.5 w-1.5 rounded-full bg-pop';

		if ( 'footer' === $variant ) {
			echo '<p class="flex items-center gap-2 text-sm font-black tracking-tighter text-bright">';
			printf( '<span class="%s" aria-hidden="true"></span>', esc_attr( $dot_classes ) );
			echo esc_html( get_bloginfo( 'name' ) );
			echo '</p>';

			return;
		}

		printf(
			'<a href="%1$s" class="flex items-center gap-2 text-base font-black tracking-tighter text-bright focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop" rel="home">',
			esc_url( home_url( '/' ) )
		);

		printf( '<span class="%s" aria-hidden="true"></span>', esc_attr( $dot_classes ) );

		if ( has_custom_logo() ) {
			$logo_id = (int) get_theme_mod( 'custom_logo' );

			$logo_img = wp_get_attachment_image(
				$logo_id,
				'custom-logo',
				false,
				[
					'class' => 'h-6 w-auto',
					'alt'   => get_bloginfo( 'name' ),
					'sizes' => '24px',
				]
			);

			echo wp_kses_post( $logo_img );
		} else {
			echo esc_html( get_bloginfo( 'name' ) );
		}

		echo '</a>';
	}
endif;

if ( ! function_exists( 'themegallery_breadcrumbs' ) ) :
	/**
	 * Print the breadcrumb trail.
	 */
	function themegallery_breadcrumbs( $extra = '' ) {
		$items = themegallery_get_breadcrumb_items();

		if ( count( $items ) < 2 ) {
			return;
		}

		printf(
			'<nav aria-label="%1$s" class="%2$s">',
			esc_attr__( 'Breadcrumb', 'themegallery' ),
			esc_attr( trim( 'text-[10px] font-bold uppercase tracking-widest text-muted ' . $extra ) )
		);

		$total = count( $items );

		foreach ( $items as $index => $item ) {
			if ( $item['current'] || '' === $item['url'] ) {
				printf(
					'<span class="text-accent" aria-current="page">%s</span>',
					esc_html( $item['label'] )
				);
			} else {
				printf(
					'<a href="%1$s" class="transition-colors hover:text-pop focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop">%2$s</a>',
					esc_url( $item['url'] ),
					esc_html( $item['label'] )
				);
			}

			if ( $index < $total - 1 ) {
				echo '<span class="px-1.5 text-subtle" aria-hidden="true">/</span>';
			}
		}

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'themegallery_pagination' ) ) :
	/**
	 * Print the pagination block.
	 */
	function themegallery_pagination( $query = null, $extra = 'mt-12' ) {
		$items = themegallery_get_pagination_items( $query );

		if ( ! $items ) {
			return;
		}

		$base    = 'inline-flex h-8 min-w-[2rem] items-center justify-center rounded-sharp border border-subtle bg-panel text-[11px] font-black';
		$link    = $base . ' text-accent transition-colors hover:border-pop/30 hover:text-pop focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop';
		$active  = $base . ' border-pop bg-pop text-surface';
		$dimmed  = $base . ' text-muted/50';
		$symbols = [
			'prev' => '‹',
			'next' => '›',
		];

		printf(
			'<nav aria-label="%1$s" class="%2$s">',
			esc_attr__( 'Pagination', 'themegallery' ),
			esc_attr( trim( 'flex flex-wrap items-center justify-center gap-2 ' . $extra ) )
		);

		foreach ( $items as $item ) {
			if ( 'dots' === $item['type'] ) {
				printf( '<span class="%s" aria-hidden="true">…</span>', esc_attr( $dimmed ) );

				continue;
			}

			if ( 'prev' === $item['type'] || 'next' === $item['type'] ) {
				$symbol = $symbols[ $item['type'] ];
				$label  = 'prev' === $item['type']
					? __( 'Previous page', 'themegallery' )
					: __( 'Next page', 'themegallery' );

				if ( $item['disabled'] ) {
					printf(
						'<span class="%1$s" aria-disabled="true" aria-label="%2$s">%3$s</span>',
						esc_attr( $dimmed ),
						esc_attr( $label ),
						esc_html( $symbol )
					);
				} else {
					printf(
						'<a href="%1$s" class="%2$s" aria-label="%3$s"><span aria-hidden="true">%4$s</span></a>',
						esc_url( $item['url'] ),
						esc_attr( $link ),
						esc_attr( $label ),
						esc_html( $symbol )
					);
				}

				continue;
			}

			if ( $item['current'] ) {
				printf(
					'<a href="%1$s" class="%2$s" aria-current="page"><span class="sr-only">%3$s </span>%4$s</a>',
					esc_url( $item['url'] ),
					esc_attr( $active ),
					esc_html__( 'Page', 'themegallery' ),
					esc_html( number_format_i18n( $item['number'] ) )
				);

				continue;
			}

			printf(
				'<a href="%1$s" class="%2$s"><span class="sr-only">%3$s </span>%4$s</a>',
				esc_url( $item['url'] ),
				esc_attr( $link ),
				esc_html__( 'Page', 'themegallery' ),
				esc_html( number_format_i18n( $item['number'] ) )
			);
		}

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'themegallery_card_badge' ) ) :
	/**
	 * Print the corner badge on a catalog card image.
	 */
	function themegallery_card_badge( $post_id = null ) {
		$badge = themegallery_meta( 'badge', $post_id );

		if ( '' === $badge ) {
			return;
		}

		$classes = 'new' === $badge
			? 'absolute left-3 top-3 rounded-sharp bg-pop px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-surface'
			: 'absolute left-3 top-3 rounded-sharp border border-subtle bg-surface px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-accent';

		$labels = [
			'new'     => __( 'New', 'themegallery' ),
			'popular' => __( 'Popular', 'themegallery' ),
		];

		$label = isset( $labels[ $badge ] ) ? $labels[ $badge ] : $badge;

		printf(
			'<span class="%1$s">%2$s</span>',
			esc_attr( $classes ),
			esc_html( $label )
		);
	}
endif;

if ( ! function_exists( 'themegallery_rating_line' ) ) :
	/**
	 * Print the star, rating and sales line.
	 */
	function themegallery_rating_line( $args = [] ) {
		$args = wp_parse_args(
			$args,
			[
				'post_id' => null,
				'style'   => 'fa',
				'extra'   => 'mt-3',
			]
		);

		$rating = themegallery_meta( 'rating', $args['post_id'] );
		$sales  = themegallery_meta( 'sales', $args['post_id'] );

		if ( '' === $rating && '' === $sales ) {
			return;
		}

		printf(
			'<p class="%s">',
			esc_attr( trim( 'flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-muted ' . $args['extra'] ) )
		);

		if ( 'svg' === $args['style'] ) {
			echo '<svg class="h-3.5 w-3.5 shrink-0 fill-warm" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8L1.5 7.7l5.9-.9L10 1.5z" /></svg>';
		} else {
			themegallery_icon( 'fa-solid fa-star', 'text-[9px] text-warm' );
		}

		if ( '' !== $rating ) {
			$rating_classes = 'svg' === $args['style'] ? 'font-black text-bright' : 'text-accent';

			printf(
				'<span class="%1$s"><span class="sr-only">%2$s </span>%3$s</span>',
				esc_attr( $rating_classes ),
				esc_html__( 'Average rating:', 'themegallery' ),
				esc_html( $rating )
			);
		}

		if ( '' !== $sales ) {
			$sales_count = (int) preg_replace( '/[^0-9]/', '', $sales );

			if ( '' !== $rating ) {
				echo ' · ';
			}

			printf(
				esc_html( _n( '%s sale', '%s sales', $sales_count, 'themegallery' ) ),
				esc_html( number_format_i18n( $sales_count ) )
			);
		}

		echo '</p>';
	}
endif;

if ( ! function_exists( 'themegallery_card_terms' ) ) :
	/**
	 * Print the small term pills shown on a catalog card.
	 */
	function themegallery_card_terms( $args = [] ) {
		$args = wp_parse_args(
			$args,
			[
				'post_id'    => null,
				'taxonomies' => [ 'post_tag' ],
				'limit'      => 2,
				'extra'      => 'mt-3',
			]
		);

		$post_id = $args['post_id'] ? (int) $args['post_id'] : (int) get_the_ID();
		$pills   = [];

		foreach ( (array) $args['taxonomies'] as $taxonomy ) {
			$terms = get_the_terms( $post_id, $taxonomy );

			if ( ! $terms || is_wp_error( $terms ) ) {
				continue;
			}

			foreach ( $terms as $term ) {
				if ( count( $pills ) >= (int) $args['limit'] ) {
					break 2;
				}

				$pills[] = $term;
			}
		}

		if ( ! $pills ) {
			return;
		}

		printf(
			'<div class="%s">',
			esc_attr( trim( 'flex flex-wrap gap-1.5 ' . $args['extra'] ) )
		);

		foreach ( $pills as $term ) {
			$term_link = get_term_link( $term );

			if ( is_wp_error( $term_link ) ) {
				continue;
			}

			printf(
				'<a href="%1$s" class="rounded-sharp border border-subtle bg-panel px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-muted transition-colors hover:border-pop/30 hover:text-pop focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop">%2$s</a>',
				esc_url( $term_link ),
				esc_html( $term->name )
			);
		}

		echo '</div>';
	}
endif;

if ( ! function_exists( 'themegallery_term_pill_row' ) ) :
	/**
	 * Print a row of term pills with post counts.
	 */
	function themegallery_term_pill_row( $terms, $args = [] ) {
		if ( ! $terms ) {
			return;
		}

		$args = wp_parse_args(
			$args,
			[
				'current' => 0,
				'extra'   => 'mt-4',
			]
		);

		printf(
			'<div class="%s">',
			esc_attr( trim( 'flex flex-wrap gap-2 ' . $args['extra'] ) )
		);

		foreach ( $terms as $term ) {
			$term_link = get_term_link( $term );

			if ( is_wp_error( $term_link ) ) {
				continue;
			}

			$is_current = (int) $args['current'] === (int) $term->term_id;

			printf(
				'<a href="%1$s" class="inline-flex items-center gap-2 rounded-sharp border border-subtle bg-panel px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-accent transition-colors hover:border-pop/30 hover:text-pop aria-[current=page]:border-pop aria-[current=page]:bg-pop aria-[current=page]:text-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"%2$s>%3$s <span class="tabular-nums opacity-70">%4$s</span></a>',
				esc_url( $term_link ),
				$is_current ? ' aria-current="page"' : '',
				esc_html( $term->name ),
				esc_html( number_format_i18n( $term->count ) )
			);
		}

		echo '</div>';
	}
endif;

if ( ! function_exists( 'themegallery_price' ) ) :
	/**
	 * Print the price shown on a catalog card.
	 */
	function themegallery_price( $post_id = null, $extra = 'text-warm' ) {
		$price = themegallery_meta( 'price', $post_id );

		if ( '' === $price ) {
			return;
		}

		printf(
			'<span class="%1$s">%2$s</span>',
			esc_attr( trim( 'text-sm font-black tracking-tighter ' . $extra ) ),
			esc_html( $price )
		);
	}
endif;

if ( ! function_exists( 'themegallery_updated_date' ) ) :
	/**
	 * Print the "Last updated" line used on static pages.
	 */
	function themegallery_updated_date( $extra = 'mt-5' ) {
		$modified = get_the_modified_date( 'c' );
		$display  = get_the_modified_date( '' );

		if ( ! $modified || ! $display ) {
			return;
		}

		printf(
			'<p class="%s">',
			esc_attr( trim( 'text-[10px] font-bold uppercase tracking-widest text-muted ' . $extra ) )
		);

		printf(
			esc_html__( 'Last updated %s', 'themegallery' ),
			sprintf(
				'<time datetime="%1$s">%2$s</time>',
				esc_attr( $modified ),
				esc_html( $display )
			)
		);

		echo '</p>';
	}
endif;

if ( ! function_exists( 'themegallery_section_heading' ) ) :
	/**
	 * Print the underlined section heading used across the design.
	 */
	function themegallery_section_heading( $text, $level = 'h2', $extra = '' ) {
		if ( '' === trim( $text ) ) {
			return;
		}

		$tag = in_array( $level, [ 'h2', 'h3' ], true ) ? $level : 'h2';

		printf(
			'<%1$s class="%2$s">%3$s</%1$s>',
			esc_html( $tag ),
			esc_attr( trim( 'border-b border-subtle pb-2 text-lg font-black uppercase tracking-tight text-bright ' . $extra ) ),
			esc_html( $text )
		);
	}
endif;
