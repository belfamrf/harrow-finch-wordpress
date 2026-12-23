<?php
/**
 * Title: Home page
 * Slug: harrow-finch/home
 * Categories: harrow-finch
 */
$img   = fn( $name ) => esc_url( get_theme_file_uri( "assets/photos/$name.webp" ) );
$rooms = array(
	array( 'Kitchen', 'mint', 'kitchen', 'White kitchen with red pots on open shelves', array( 'Counters, sink and stovetop' => 0, 'Cabinet fronts wiped' => 0, 'Floor vacuumed and mopped' => 0, 'Inside the oven and fridge' => 'Deep clean' ) ),
	array( 'Bath', 'teal', 'bathroom', 'Bathroom with patterned floor tiles and an arched mirror', array( 'Shower and tub descaled' => 0, 'Toilet, sink and taps' => 0, 'Mirror without streaks' => 0, 'Tile grout scrubbed' => 'Deep clean' ) ),
	array( 'Living', 'mist', 'living', 'Living room with a gray sofa and two large windows', array( 'Surfaces dusted' => 0, 'Rugs and sofa vacuumed' => 0, 'Floor vacuumed and mopped' => 0, 'Baseboards and door frames' => 'Deep clean' ) ),
	array( 'Empty', 'pine', 'empty-room', 'Empty room with a sunlit wooden floor', array( 'Inside every cupboard' => 'Move-out', 'Inside windows' => 'Move-out', 'Marks on painted walls' => 'Move-out', 'Floor vacuumed and mopped' => 0 ) ),
);
$steps = array(
	'Tell us the rooms' => 'Pick a clean, set the bedrooms and bathrooms, and add your ZIP code.',
	'Get a time and a price' => 'We confirm one fixed price for the visit. It covers every line on your checklist.',
	'Check the list' => 'You get the checklist back, ticked room by room. If we missed a line, we come back for it.',
);
$faq = array(
	'Do I need to be home?' => 'No. Most people leave a key or a door code. We lock up and message you when we leave.',
	'Do you bring supplies?' => 'Yes, including the vacuum. If you’d like us to use your products, leave them out and tell us in the form.',
	'What don’t you clean?' => 'Outside windows above the ground floor, mold, and anything that needs a licensed contractor.',
	'Can I change the day?' => 'Yes, up to 24 hours before the visit at no cost.',
);
?>
<!-- wp:group {"align":"full","className":"hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hero"><!-- wp:image {"sizeSlug":"full","className":"photo"} -->
<figure class="wp-block-image size-full photo"><img src="<?php echo $img( 'living' ); ?>" alt="Bright living room with a gray sofa, a rust-colored rug and two large windows"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"copy","layout":{"type":"default"}} -->
<div class="wp-block-group copy"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Come home<br>to this.</h1>
<!-- /wp:heading -->
<!-- wp:group {"className":"foot","layout":{"type":"default"}} -->
<div class="wp-block-group foot"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#price">See my price</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"lede"} -->
<p class="lede">House cleaning in Minneapolis and St. Paul, from a written checklist.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section estimator-section","backgroundColor":"mist","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section estimator-section has-mist-background-color has-background"><!-- wp:heading {"anchor":"price"} -->
<h2 class="wp-block-heading" id="price">What would yours cost?</h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[hf_estimator]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section rooms-intro","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section rooms-intro"><!-- wp:heading {"anchor":"rooms"} -->
<h2 class="wp-block-heading" id="rooms">Every room has its own list</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lede"} -->
<p class="lede">A regular clean covers every line here, except the ones labeled for another clean.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"rooms","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull rooms"><?php
foreach ( $rooms as list( $name, $color, $photo, $alt, $tasks ) ) :
	$dark  = in_array( $color, array( 'teal', 'pine' ), true );
	?><!-- wp:group {"className":"room","backgroundColor":"<?php echo $color; ?>"<?php echo $dark ? ',"textColor":"paper"' : ''; ?>,"layout":{"type":"default"}} -->
<div class="wp-block-group room<?php echo $dark ? ' has-paper-color' : ''; ?> has-<?php echo $color; ?>-background-color<?php echo $dark ? ' has-text-color' : ''; ?> has-background"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"52%","className":"words"} -->
<div class="wp-block-column words" style="flex-basis:52%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $name ); ?></h3>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><?php foreach ( $tasks as $task => $tag ) : ?><!-- wp:list-item -->
<li><?php echo esc_html( $task ) . ( $tag ? ' <strong>' . esc_html( $tag ) . '</strong>' : '' ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->
<!-- wp:column {"width":"48%"} -->
<div class="wp-block-column" style="flex-basis:48%"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $img( $photo ); ?>" alt="<?php echo esc_attr( $alt ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section booking","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section booking"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $img( 'caddy' ); ?>" alt="Woman carrying a cleaning caddy and a broom up the stairs of a home"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading">How a visit gets booked</h2>
<!-- /wp:heading -->
<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><?php foreach ( $steps as $title => $text ) : ?><!-- wp:list-item -->
<li><strong><?php echo esc_html( $title ); ?></strong><br><span><?php echo esc_html( $text ); ?></span></li>
<!-- /wp:list-item --><?php endforeach; ?></ol>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section faq","backgroundColor":"mist","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section faq has-mist-background-color has-background"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"anchor":"questions"} -->
<h2 class="wp-block-heading" id="questions">Before you hand over a key</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><?php foreach ( $faq as $q => $a ) : ?><!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html( $q ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $a ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><?php endforeach; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section closing","backgroundColor":"teal","textColor":"paper","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section closing has-paper-color has-teal-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading">Take Saturday back.</h2>
<!-- /wp:heading -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/quote/' ) ); ?>">Request a visit</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
