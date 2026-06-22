<?php
/**
 * wpbuilder theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'WPB_VER', '1.0.0' );

/* ---------- Theme setup ---------- */
function wpb_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'align-wide' );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'wpbuilder' ),
	) );

	// Image size for portfolio cards (matches .cd-port .shot height ~300px, 2-col).
	add_image_size( 'wpb_portfolio', 720, 460, true );
}
add_action( 'after_setup_theme', 'wpb_setup' );

/* ---------- Enqueue assets ---------- */
function wpb_assets() {
	// Google Fonts (Noto Sans Thai + IBM Plex family + Mono).
	wp_enqueue_style(
		'wpb-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&family=IBM+Plex+Sans+Thai:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'wpb-main', get_theme_file_uri( 'assets/css/main.css' ), array(), WPB_VER );
	wp_enqueue_script( 'wpb-main', get_theme_file_uri( 'assets/js/main.js' ), array(), WPB_VER, true );
}
add_action( 'wp_enqueue_scripts', 'wpb_assets' );

// Preconnect for Google Fonts.
function wpb_preconnect( $hints, $relation ) {
	if ( 'preconnect' === $relation ) {
		$hints[] = 'https://fonts.googleapis.com';
		$hints[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $hints;
}
add_filter( 'wp_resource_hints', 'wpb_preconnect', 10, 2 );

/* ---------- Content helper (static / hardcode mode) ---------- */
/**
 * Returns the hardcoded default for a section field.
 * Content lives directly in the PHP templates (the 2nd arg of each call).
 * To edit the site, change those defaults in front-page.php /
 * template-parts/*.php — no ACF, no plugin needed.
 *
 * (Signature kept identical to the ACF version so templates need no changes;
 *  if you ever want admin-editable content back, restore the ACF lookup here.)
 */
function wpb_field( $name, $default = '' ) {
	return $default;
}

/* ---------- Portfolio: posts tagged "portfolio" ---------- */
/**
 * Returns a WP_Query of posts that have the "portfolio" tag.
 * @param int $limit
 * @return WP_Query
 */
function wpb_portfolio_query( $limit = 4 ) {
	return new WP_Query( array(
		'post_type'           => 'post',
		'posts_per_page'      => $limit,
		'tag'                 => 'portfolio',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
}

/* ---------- Helpers ---------- */
function wpb_contact_url() {
	$p = get_page_by_path( 'contact' );
	return $p ? get_permalink( $p ) : '#';
}

function wpb_line_url() {
	return wpb_field( 'line_url', '#' );
}

/* ---------- Nav walker: output <a> tags only (no <li>), matching .cd-nav design ---------- */
class WPB_Nav_Walker extends Walker_Nav_Menu {
	function start_lvl( &$output, $depth = 0, $args = null ) {}
	function end_lvl( &$output, $depth = 0, $args = null ) {}
	function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$active  = in_array( 'current-menu-item', $classes, true ) ? 'active' : '';
		$url     = ! empty( $item->url ) ? $item->url : '#';
		$output .= sprintf(
			'<a class="%s" href="%s">%s</a>',
			esc_attr( trim( $active ) ),
			esc_url( $url ),
			esc_html( $item->title )
		);
	}
	function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

/* ---------- Cleanup ---------- */
remove_action( 'wp_head', 'wp_generator' );
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );
