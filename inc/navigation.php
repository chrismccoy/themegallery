<?php
/**
 * Navigation: menu walker, per-item icon field and menu fallbacks.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Primary navigation walker.
 */
class ThemeGallery_Walker_Nav_Menu extends Walker_Nav_Menu {

	/**
	 * Open a submenu level.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="mt-2 flex w-full flex-col gap-2 pl-4 md:absolute md:left-0 md:top-full md:z-50 md:mt-1 md:w-56 md:rounded-sharp md:border md:border-subtle md:bg-panel md:p-2 md:pl-2">';
	}

	/**
	 * Close a submenu level.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * Render a single menu item.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item    = $data_object;
		$variant = isset( $args->themegallery_variant ) ? $args->themegallery_variant : 'desktop';
		$classes = (array) $item->classes;

		$is_current = in_array( 'current-menu-item', $classes, true )
			|| in_array( 'current_page_item', $classes, true )
			|| in_array( 'current-menu-ancestor', $classes, true );

		$focus = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop';

		if ( 'footer' === $variant ) {
			$link = 'text-muted transition-colors hover:text-pop ' . $focus;

			if ( $is_current ) {
				$link = 'text-pop ' . $focus;
			}
		} elseif ( 'mobile' === $variant ) {
			$base = 'flex w-full items-center gap-2 rounded-sharp px-3 py-3 text-[11px] font-black uppercase tracking-wider ' . $focus;
			$link = $is_current
				? $base . ' bg-pop text-surface'
				: $base . ' border border-subtle bg-panel text-accent transition-colors hover:border-pop/30 hover:text-pop';
		} else {
			$base = 'inline-flex items-center gap-2 rounded-sharp px-3 py-1.5 text-[11px] font-black uppercase tracking-wider ' . $focus;
			$link = $is_current
				? $base . ' bg-pop text-surface'
				: $base . ' border border-subtle bg-panel text-accent transition-colors hover:border-pop/30 hover:text-pop';
		}

		$icon       = themegallery_sanitize_icon_class( get_post_meta( $item->ID, '_themegallery_menu_icon', true ) );
		$title      = apply_filters( 'the_title', $item->title, $item->ID );
		$attributes = '';

		foreach ( [
			'href'   => $item->url,
			'title'  => $item->attr_title,
			'target' => $item->target,
			'rel'    => $item->xfn,
		] as $attribute => $value ) {
			if ( '' === $value || null === $value ) {
				continue;
			}

			$value = 'href' === $attribute ? esc_url( $value ) : esc_attr( $value );

			$attributes .= sprintf( ' %1$s="%2$s"', esc_attr( $attribute ), $value );
		}

		if ( '_blank' === $item->target && '' === $item->xfn ) {
			$attributes .= ' rel="noopener noreferrer"';
		}

		if ( 'mobile' === $variant ) {
			$output .= '<li class="w-full">';
		} elseif ( 'footer' === $variant ) {
			$output .= '<li>';
		} else {
			$output .= '<li class="relative">';
		}

		$output .= sprintf(
			'<a%1$s class="%2$s"%3$s>',
			$attributes,
			esc_attr( $link ),
			$is_current ? ' aria-current="page"' : ''
		);

		if ( '' !== $icon && 'footer' !== $variant ) {
			$output .= sprintf( '<i class="%s text-[9px]" aria-hidden="true"></i>', esc_attr( $icon ) );
		}

		$output .= esc_html( $title );
	}

	/**
	 * Close a menu item.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</a></li>';
	}
}

/**
 * Fallback for the primary menu location when no menu is assigned.
 */
function themegallery_nav_menu_fallback( $args ) {
	$variant = isset( $args['themegallery_variant'] ) ? $args['themegallery_variant'] : 'desktop';

	$pages = get_pages(
		[
			'parent'      => 0,
			'sort_column' => 'menu_order,post_title',
			'number'      => 5,
		]
	);

	if ( ! $pages ) {
		return;
	}

	$focus = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop';
	$base  = 'mobile' === $variant
		? 'flex w-full items-center gap-2 rounded-sharp px-3 py-3 text-[11px] font-black uppercase tracking-wider ' . $focus
		: 'inline-flex items-center gap-2 rounded-sharp px-3 py-1.5 text-[11px] font-black uppercase tracking-wider ' . $focus;

	printf(
		'<ul id="%1$s" class="%2$s">',
		esc_attr( isset( $args['menu_id'] ) ? $args['menu_id'] : 'primary-menu' ),
		esc_attr( isset( $args['menu_class'] ) ? $args['menu_class'] : '' )
	);

	foreach ( $pages as $page ) {
		$is_current = is_page( $page->ID );
		$classes    = $is_current
			? $base . ' bg-pop text-surface'
			: $base . ' border border-subtle bg-panel text-accent transition-colors hover:border-pop/30 hover:text-pop';

		printf(
			'<li class="relative"><a href="%1$s" class="%2$s"%3$s>%4$s</a></li>',
			esc_url( (string) get_permalink( $page->ID ) ),
			esc_attr( $classes ),
			$is_current ? ' aria-current="page"' : '',
			esc_html( get_the_title( $page->ID ) )
		);
	}

	echo '</ul>';
}

/**
 * Render the icon field on the Menus admin screen.
 */
function themegallery_nav_menu_icon_field( $item_id, $item ) {
	$icon = themegallery_sanitize_icon_class( get_post_meta( $item_id, '_themegallery_menu_icon', true ) );

	printf(
		'<p class="field-themegallery-icon description description-wide">
			<label for="themegallery-menu-icon-%1$d">%2$s<br />
				<input type="text" id="themegallery-menu-icon-%1$d" class="widefat code" name="themegallery_menu_icon[%1$d]" value="%3$s" placeholder="fa-solid fa-grip" />
			</label>
			<span class="description">%4$s</span>
		</p>',
		(int) $item_id,
		esc_html__( 'Font Awesome icon classes', 'themegallery' ),
		esc_attr( $icon ),
		esc_html__( 'Example: fa-solid fa-cart-shopping. Leave blank for no icon.', 'themegallery' )
	);
}

/**
 * Save the icon field when a menu is saved.
 */
function themegallery_nav_menu_icon_save( $menu_id, $menu_item_db_id ) {
	if ( ! isset( $_POST['update-nav-menu-nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['update-nav-menu-nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'update-nav_menu' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( ! isset( $_POST['themegallery_menu_icon'][ $menu_item_db_id ] ) ) {
		delete_post_meta( $menu_item_db_id, '_themegallery_menu_icon' );

		return;
	}

	$icon = themegallery_sanitize_icon_class(
		sanitize_text_field( wp_unslash( $_POST['themegallery_menu_icon'][ $menu_item_db_id ] ) )
	);

	if ( '' === $icon ) {
		delete_post_meta( $menu_item_db_id, '_themegallery_menu_icon' );

		return;
	}

	update_post_meta( $menu_item_db_id, '_themegallery_menu_icon', $icon );
}
