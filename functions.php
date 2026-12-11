<?php

/*	-----------------------------------------------------------------------------------------------
	THEME SUPPORTS
--------------------------------------------------------------------------------------------------- */

function bjork_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'bjork_setup' );


/*	-----------------------------------------------------------------------------------------------
	ENQUEUE STYLESHEETS
--------------------------------------------------------------------------------------------------- */

function bjork_styles() {
	wp_enqueue_style( 'bjork-styles', get_template_directory_uri() . '/style.css', array(), wp_get_theme( get_template() )->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'bjork_styles' );


/*	-----------------------------------------------------------------------------------------------
	BLOCK PATTERNS
	Register theme specific block pattern categories. The patterns themselves are stored in /patterns/.
--------------------------------------------------------------------------------------------------- */

function bjork_register_block_patterns() {

	// The block pattern categories included in Björk.
	$bjork_block_pattern_categories = apply_filters( 'bjork_block_pattern_categories', array(
		'bjork-blog'  => array(
			'label'			=> esc_html__( 'Björk Blog', 'bjork' ),
		),
		'bjork-cta'  => array(
			'label'			=> esc_html__( 'Björk Call to Action', 'bjork' ),
		),
		'bjork-general' => array(
			'label'			=> esc_html__( 'Björk General', 'bjork' ),
		),
	) );

	// Sort the block pattern categories alphabetically based on the label value, to ensure alphabetized order when the strings are localized.
	uasort( $bjork_block_pattern_categories, function( $a, $b ) { 
		return strcmp( $a["label"], $b["label"] ); }
	);

	// Register block pattern categories.
	foreach ( $bjork_block_pattern_categories as $slug => $settings ) {
		register_block_pattern_category( $slug, $settings );
	}

}
add_action( 'init', 'bjork_register_block_patterns' );


/*	-----------------------------------------------------------------------------------------------
	BLOCK STYLES
	Register theme specific block styles.
--------------------------------------------------------------------------------------------------- */

if ( ! function_exists( 'bjork_register_block_styles' ) ) :
	function bjork_register_block_styles() {

		// Separator: Angled Separator
		register_block_style( 'core/separator', array(
			'name'  	=> 'bjork-angled-separator',
			'label' 	=> esc_html__( 'Angled', 'bjork' ),
		) );

		// Separator: Angled Separator Wide
		register_block_style( 'core/separator', array(
			'name'  	=> 'bjork-angled-separator-wide',
			'label' 	=> esc_html__( 'Angled Wide', 'bjork' ),
		) );
		
	}
	add_action( 'init', 'bjork_register_block_styles' );
endif;


/*	-----------------------------------------------------------------------------------------------
	BLOCK BINDINGS
	Register theme specific block binding sources.
--------------------------------------------------------------------------------------------------- */

function bjork_register_block_bindings() {

	// Copyright year: "© 2026" in the footer, updated every year.
	register_block_bindings_source( 'bjork/copyright-year', array(
		'label'              => esc_html__( 'Copyright year', 'bjork' ),
		'get_value_callback' => 'bjork_copyright_year_binding',
	) );

}
add_action( 'init', 'bjork_register_block_bindings' );

function bjork_copyright_year_binding() {
	return '© ' . wp_date( 'Y' );
}


/*	-----------------------------------------------------------------------------------------------
	SITE TITLE HEADING LEVEL
	The site title is an H1 by default. Keep it as the H1 only on a front page that lists the latest
	posts, where there is no other H1, and render it as a paragraph everywhere else. A level chosen in
	the block settings is left alone.
--------------------------------------------------------------------------------------------------- */

function bjork_site_title_level( $block_content, $block ) {

	// A level was chosen in the block settings.
	if ( isset( $block['attrs']['level'] ) ) return $block_content;

	if ( bjork_is_latest_posts_front_page() ) return $block_content;

	return preg_replace( array( '/^(\s*)<h1\b/', '/<\/h1>(\s*)$/' ), array( '$1<p', '</p>$1' ), $block_content );

}
add_filter( 'render_block_core/site-title', 'bjork_site_title_level', 10, 2 );

// Whether this is the front page, showing the latest posts with the Blog Home or Index template.
// The Front Page template takes over the front page even when it is set to show the latest posts,
// and its content has an H1 of its own.
function bjork_is_latest_posts_front_page() {

	global $_wp_current_template_id;

	if ( ! is_front_page() || ! is_home() ) return false;

	$template_slug = $_wp_current_template_id ? substr( strrchr( $_wp_current_template_id, '/' ), 1 ) : '';

	return in_array( $template_slug, array( 'home', 'index' ), true );

}
