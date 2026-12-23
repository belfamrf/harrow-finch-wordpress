<?php
/** Harrow & Finch theme setup. */

add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'harrow-finch', get_stylesheet_uri(), array(), $version );
	if ( is_front_page() ) {
		wp_enqueue_script( 'harrow-finch-wipe', get_theme_file_uri( 'assets/wipe.js' ), array(), $version, array( 'strategy' => 'defer' ) );
		wp_add_inline_script( 'harrow-finch-wipe', 'const harrowFinch = ' . wp_json_encode( array( 'dust' => get_theme_file_uri( 'assets/photos/living-dusty.webp' ) ) ) . ';', 'before' );
	}
} );

add_action( 'after_setup_theme', function () {
	add_editor_style( 'style.css' );
} );

add_action( 'init', function () {
	register_block_pattern_category( 'harrow-finch', array( 'label' => 'Harrow & Finch' ) );
} );

// Theme photos have no media library entry, so add their size here. WordPress then sets lazy loading and priority itself.
add_filter( 'render_block_core/image', function ( $html ) {
	$tag = new WP_HTML_Tag_Processor( $html );
	if ( $tag->next_tag( 'img' ) && preg_match( '#/harrow-finch/(assets/photos/[a-z-]+\.webp)$#', (string) $tag->get_attribute( 'src' ), $file ) ) {
		list( $width, $height ) = getimagesize( get_theme_file_path( $file[1] ) );
		$tag->set_attribute( 'width', (string) $width );
		$tag->set_attribute( 'height', (string) $height );
	}
	return $tag->get_updated_html();
} );
