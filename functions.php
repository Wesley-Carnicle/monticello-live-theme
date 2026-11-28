<?php
/**
 * Monticello Live Theme functions and definitions
 *
 * @package Monticello_Live
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ML_THEME_VERSION', '1.0.0' );
define( 'ML_THEME_DIR', get_template_directory() );
define( 'ML_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup
 */
function ml_theme_setup() {
	load_theme_textdomain( 'monticello-live', ML_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 720, 405, true );
	add_image_size( 'ml-featured', 800, 450, true );
	add_image_size( 'ml-thumbnail', 300, 200, true );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'monticello-live' ),
			'footer'  => esc_html__( 'Footer Menu', 'monticello-live' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 420,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'ml_theme_setup' );

function ml_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ml_content_width', 720 );
}
add_action( 'after_setup_theme', 'ml_content_width', 0 );

/**
 * Register widget areas
 */
function ml_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Left Sidebar', 'monticello-live' ),
			'id'            => 'sidebar-left',
			'description'   => esc_html__( 'Appears on the left side. Ideal for search, quick links, and vertical ads.', 'monticello-live' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Right Sidebar', 'monticello-live' ),
			'id'            => 'sidebar-right',
			'description'   => esc_html__( 'Appears on the right side. Ideal for vertical ads and widgets.', 'monticello-live' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Header Ad Banner', 'monticello-live' ),
			'id'            => 'header-ads',
			'description'   => esc_html__( 'Wide ad area directly below the main navigation. Place banner images or ad widgets here.', 'monticello-live' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<span class="screen-reader-text">',
			'after_title'   => '</span>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer', 'monticello-live' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Footer widget area.', 'monticello-live' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'ml_widgets_init' );

/**
 * Enqueue scripts and styles
 */
function ml_scripts() {
	wp_enqueue_style(
		'ml-style',
		get_stylesheet_uri(),
		array(),
		ML_THEME_VERSION
	);

	wp_enqueue_script(
		'ml-navigation',
		ML_THEME_URI . '/assets/js/navigation.js',
		array(),
		ML_THEME_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ml_scripts' );

require ML_THEME_DIR . '/inc/template-tags.php';
require ML_THEME_DIR . '/inc/customizer.php';

function ml_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'ml_pingback_header' );

function ml_body_classes( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'singular';
	}

	if ( is_active_sidebar( 'sidebar-left' ) && is_active_sidebar( 'sidebar-right' ) ) {
		$classes[] = 'has-both-sidebars';
	} elseif ( is_active_sidebar( 'sidebar-left' ) ) {
		$classes[] = 'has-left-sidebar';
	} elseif ( is_active_sidebar( 'sidebar-right' ) ) {
		$classes[] = 'has-right-sidebar';
	} else {
		$classes[] = 'no-sidebars';
	}

	return $classes;
}
add_filter( 'body_class', 'ml_body_classes' );

function ml_excerpt_length( $length ) {
	return 35;
}
add_filter( 'excerpt_length', 'ml_excerpt_length' );

function ml_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'ml_excerpt_more' );
