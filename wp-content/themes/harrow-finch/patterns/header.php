<?php
/**
 * Title: Header
 * Slug: harrow-finch/header
 * Categories: harrow-finch
 * Inserter: no
 */
$links = array( 'Services' => '/services/', 'Room by room' => '/#rooms', 'Service areas' => '/service-areas/', 'Questions' => '/#questions' );
?>
<!-- wp:group {"className":"site-header","backgroundColor":"paper","textColor":"pine","layout":{"type":"constrained"}} -->
<div class="wp-block-group site-header has-pine-color has-paper-background-color has-text-color has-background"><!-- wp:group {"className":"bar","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group bar"><!-- wp:group {"className":"brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group brand"><!-- wp:image {"width":"44px","sizeSlug":"full"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/mark.svg' ) ); ?>" alt="" style="width:44px"/></figure>
<!-- /wp:image -->
<!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"800"}},"fontFamily":"display"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"2rem"}}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"mist","overlayTextColor":"pine"} -->
<?php foreach ( $links as $label => $path ) : ?>
<!-- wp:navigation-link {"label":"<?php echo esc_attr( $label ); ?>","url":"<?php echo esc_url( home_url( $path ) ); ?>","kind":"custom"} /-->
<?php endforeach; ?>
<!-- /wp:navigation -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#price' ) ); ?>">See my price</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
