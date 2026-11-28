<?php
/**
 * Monticello Live Theme Customizer
 *
 * @package Monticello_Live
 */

function ml_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'ml_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'ml_customize_partial_blogdescription',
			)
		);
	}

	$wp_customize->add_section(
		'ml_theme_options',
		array(
			'title'    => __( 'Theme Options', 'monticello-live' ),
			'priority' => 130,
		)
	);

	$wp_customize->add_setting(
		'ml_primary_color',
		array(
			'default'           => '#1d69a4',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'ml_primary_color',
			array(
				'label'    => __( 'Primary Color (links & accents)', 'monticello-live' ),
				'section'  => 'ml_theme_options',
				'settings' => 'ml_primary_color',
			)
		)
	);
}
add_action( 'customize_register', 'ml_customize_register' );

function ml_customize_partial_blogname() {
	bloginfo( 'name' );
}

function ml_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

function ml_customize_preview_js() {
	wp_enqueue_script(
		'ml-customizer',
		get_template_directory_uri() . '/assets/js/customizer.js',
		array( 'customize-preview' ),
		ML_THEME_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'ml_customize_preview_js' );

function ml_customizer_css() {
	$primary = get_theme_mod( 'ml_primary_color', '#1d69a4' );
	if ( '#1d69a4' === $primary ) {
		return;
	}
	?>
	<style type="text/css">
		:root {
			--ml-primary: <?php echo esc_attr( $primary ); ?>;
		}
		a { color: <?php echo esc_attr( $primary ); ?>; }
		.entry-title a { color: <?php echo esc_attr( $primary ); ?>; }
		.ml-quick-links a {
			background: linear-gradient(180deg, <?php echo esc_attr( $primary ); ?> 0%, <?php echo esc_attr( $primary ); ?> 100%);
		}
		.pagination .page-numbers.current,
		.nav-links .current {
			background: <?php echo esc_attr( $primary ); ?>;
		}
		.comment-form .submit {
			background: <?php echo esc_attr( $primary ); ?>;
		}
		.sidebar .widget-title {
			border-bottom-color: <?php echo esc_attr( $primary ); ?>;
		}
		.comments-area {
			border-top-color: <?php echo esc_attr( $primary ); ?>;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'ml_customizer_css' );
