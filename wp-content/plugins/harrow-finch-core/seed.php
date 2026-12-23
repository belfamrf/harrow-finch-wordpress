<?php
/** Fills an empty demo site with content. Run once by blueprint.json, never by the plugin itself. */
defined( 'ABSPATH' ) || exit;

if ( get_page_by_path( 'quote' ) ) {
	return;
}
update_option( 'blogname', 'Harrow & Finch' );
update_option( 'blogdescription', 'Home cleaning in Minneapolis and St. Paul, from a written checklist at one fixed price.' );
update_option( 'permalink_structure', '/%postname%/' );
foreach ( array( 1, 2, 3 ) as $default_post ) {
	wp_delete_post( $default_post, true );
}

$p    = fn( $t ) => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n";
$h    = fn( $t ) => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->\n";
$list = fn( $items ) => "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( '', array_map( fn( $i ) => "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->", $items ) ) . "</ul>\n<!-- /wp:list -->\n";
$add  = fn( $args ) => wp_insert_post( wp_slash( $args + array( 'post_status' => 'publish', 'post_type' => 'page' ) ) );

$services = array(
	array( 'Regular clean', 'From $140', 'Every one, two or four weeks. Keeps floors, kitchen and bathrooms under control.', 'The same person comes on the same day, so you explain your home once.', array( 'Floors vacuumed and mopped in every room', 'Kitchen counters, sink and stove', 'Bathrooms descaled and wiped', 'Beds made with your linen' ), 'About 2.5 hours for a two-bedroom home.' ),
	array( 'Deep clean', 'From $290', 'A one-off reset for a home that hasn’t had a full clean in a few months.', 'Most people book this once, then move to a regular clean.', array( 'Everything in the regular clean', 'Baseboards, door frames and light switches', 'Inside the oven and fridge', 'Behind furniture that one person can move' ), 'About 5 hours for a two-bedroom home.' ),
	array( 'Move-out clean', 'From $340', 'For an empty home before you hand back the keys.', 'Book it for after the movers leave. We work from the checklist, and you can forward it to your landlord.', array( 'Everything in the deep clean, except beds', 'Inside every empty cupboard and drawer', 'Inside windows', 'Marks wiped from painted walls where the paint allows' ), 'About 6 hours for a two-bedroom home.' ),
	array( 'After-renovation clean', 'From $390', 'Fine dust removed from surfaces, vents and floors once the builders are done.', 'Dust keeps settling for a day or two after the work stops, so we book this 48 hours later.', array( 'Two passes of dust removal, top to bottom', 'Vent covers taken down and washed', 'Stickers and paint specks removed from glass', 'Floors vacuumed, then mopped twice' ), 'Timing depends on the work done. We confirm it with your price.' ),
);
require_once ABSPATH . 'wp-admin/includes/image.php';
$photos = array( array( 'caddy', 'Woman carrying a cleaning caddy up the stairs' ), array( 'kitchen', 'White kitchen with red pots' ), array( 'empty-room', 'Empty room with a sunlit wooden floor' ), array( 'new-kitchen', 'New gray kitchen with a white island' ) );
foreach ( $services as $i => $s ) {
	$file     = wp_upload_bits( $photos[ $i ][0] . '.webp', null, file_get_contents( get_theme_file_path( 'assets/photos/' . $photos[ $i ][0] . '.webp' ) ) );
	$photo_id = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $photos[ $i ][1], 'post_status' => 'inherit' ), $file['file'] );
	wp_update_attachment_metadata( $photo_id, wp_generate_attachment_metadata( $photo_id, $file['file'] ) );
	update_post_meta( $photo_id, '_wp_attachment_image_alt', $photos[ $i ][1] );
	$service_id = $add( array(
		'post_type'    => 'hf_service',
		'post_title'   => $s[0],
		'post_excerpt' => $s[2],
		'post_content' => $p( $s[3] ) . $h( 'What we do' ) . $list( $s[4] ) . $h( 'How long it takes' ) . $p( $s[5] ),
		'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '2026-12-01 09:00:00' ) + $i * 60 ),
		'meta_input'   => array( 'hf_price' => $s[1] ),
	) );
	set_post_thumbnail( $service_id, $photo_id );
}

$home = $add( array( 'post_title' => 'Home', 'post_content' => WP_Block_Patterns_Registry::get_instance()->get_registered( 'harrow-finch/home' )['content'] ) );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );

$add( array(
	'post_title'   => 'Service areas',
	'post_excerpt' => 'The Minneapolis and St. Paul neighborhoods Harrow & Finch visits, and on which days.',
	'post_content' => $p( 'We group visits by neighborhood so nobody spends the morning in traffic. These are the usual days.' )
		. $h( 'Minneapolis' ) . $list( array( 'Linden Hills and Fulton: Monday, Thursday', 'Uptown and Whittier: Tuesday, Friday', 'Northeast: Wednesday, Saturday' ) )
		. $h( 'St. Paul' ) . $list( array( 'Highland Park and Macalester-Groveland: Monday, Thursday', 'Summit Hill and Cathedral Hill: Tuesday, Friday', 'Como: Wednesday' ) )
		. $p( 'Somewhere nearby? <a href="' . esc_url( home_url( '/quote/' ) ) . '">Send your ZIP code</a> and we’ll tell you if we can reach you.' ),
) );
$add( array(
	'post_title'   => 'Request a visit',
	'post_name'    => 'quote',
	'post_excerpt' => 'Choose a clean, set the size of your home and get one fixed price per visit.',
	'post_content' => "<!-- wp:columns {\"className\":\"request\"} -->\n<div class=\"wp-block-columns request\"><!-- wp:column {\"width\":\"62%\"} -->\n<div class=\"wp-block-column\" style=\"flex-basis:62%\"><!-- wp:shortcode -->\n[hf_quote_form]\n<!-- /wp:shortcode --></div>\n<!-- /wp:column -->\n<!-- wp:column -->\n<div class=\"wp-block-column\"><!-- wp:image {\"sizeSlug\":\"full\"} -->\n<figure class=\"wp-block-image size-full\"><img src=\"" . esc_url( get_theme_file_uri( 'assets/photos/bathroom.webp' ) ) . "\" alt=\"Bathroom with patterned floor tiles and an arched mirror\"/></figure>\n<!-- /wp:image -->\n" . $h( 'What happens next' ) . $p( 'We check your ZIP code against our route, then reply with a day and one fixed price. You can move the visit at no cost up to 24 hours before.' ) . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->",
) );

global $wp_rewrite;
$wp_rewrite->init();
hf_register_content();
flush_rewrite_rules();
