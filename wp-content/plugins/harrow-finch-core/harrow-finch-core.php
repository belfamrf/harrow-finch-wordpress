<?php
/**
 * Plugin Name: Harrow & Finch Core
 * Description: Services, quote form and quote requests for the Harrow & Finch concept site.
 * Version: 2.0.0
 * Requires PHP: 7.4
 * Author: Belfa Muhammad
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

function hf_register_content() {
	register_post_type( 'hf_service', array(
		'labels'       => array( 'name' => 'Services', 'singular_name' => 'Service', 'add_new_item' => 'Add service', 'edit_item' => 'Edit service' ),
		'public'       => true,
		'has_archive'  => 'services',
		'rewrite'      => array( 'slug' => 'services', 'with_front' => false ),
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-admin-home',
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
	) );

	register_post_meta( 'hf_service', 'hf_price', array(
		'type'              => 'string',
		'label'             => 'Price',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'sanitize_text_field',
	) );

	// Private: only visible in the dashboard, never on the site or in the REST API.
	register_post_type( 'hf_quote', array(
		'labels'          => array( 'name' => 'Quote requests', 'singular_name' => 'Quote request', 'edit_item' => 'Quote request' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'page',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'hf_register_content' );

register_activation_hook( __FILE__, function () {
	hf_register_content();
	flush_rewrite_rules();
} );

function hf_services() {
	return get_posts( array( 'post_type' => 'hf_service', 'numberposts' => 50, 'order' => 'ASC' ) );
}

/** The number inside a price such as "From $140". */
function hf_base_price( $service_id ) {
	return (int) preg_replace( '/\D/', '', get_post_meta( $service_id, 'hf_price', true ) );
}

/** The base price covers two bedrooms and one bathroom. Each extra room adds 20%, rounded to $5. */
function hf_estimate( $service_id, $beds, $baths ) {
	return (int) ( round( hf_base_price( $service_id ) * ( 1 + 0.2 * max( 0, $beds - 2 ) + 0.2 * max( 0, $baths - 1 ) ) / 5 ) * 5 );
}

function hf_clamp( $value, $min, $max ) {
	return min( $max, max( $min, absint( $value ) ) );
}

/** Reads and checks the submitted form. Returns array( values, errors ). */
function hf_check_quote( $post ) {
	$raw = function ( $key ) use ( $post ) {
		return isset( $post[ $key ] ) && is_string( $post[ $key ] ) ? wp_unslash( $post[ $key ] ) : '';
	};
	$v = array(
		'name'    => sanitize_text_field( $raw( 'hf_field_name' ) ),
		'email'   => sanitize_text_field( $raw( 'hf_field_email' ) ),
		'zip'     => sanitize_text_field( $raw( 'hf_field_zip' ) ),
		'service' => absint( $raw( 'hf_field_service' ) ),
		'beds'    => hf_clamp( $raw( 'hf_field_beds' ), 1, 6 ),
		'baths'   => hf_clamp( $raw( 'hf_field_baths' ), 1, 4 ),
		'message' => sanitize_textarea_field( $raw( 'hf_field_message' ) ),
	);
	$e = array();
	if ( '' === $v['name'] ) {
		$e['name'] = 'Enter your name.';
	}
	if ( ! is_email( $v['email'] ) ) {
		$e['email'] = 'Enter an email address like name@example.com.';
	}
	if ( ! preg_match( '/^\d{5}$/', $v['zip'] ) ) {
		$e['zip'] = 'Enter a 5-digit ZIP code.';
	}
	if ( 'hf_service' !== get_post_type( $v['service'] ) || 'publish' !== get_post_status( $v['service'] ) ) {
		$e['service'] = 'Choose a clean.';
	}
	return array( $v, $e );
}

add_action( 'template_redirect', function () {
	if ( ! isset( $_POST['hf_quote_nonce'] ) ) {
		return;
	}
	if ( ! is_string( $_POST['hf_quote_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['hf_quote_nonce'] ), 'hf_quote' ) ) {
		$GLOBALS['hf_quote'] = array( hf_check_quote( $_POST )[0], array( 'form' => 'This page was open for too long. Send the form again.' ) );
		return;
	}
	list( $v, $e ) = hf_check_quote( $_POST );
	if ( $e ) {
		$GLOBALS['hf_quote'] = array( $v, $e );
		return;
	}
	$saved = true;
	if ( empty( $_POST['hf_website'] ) ) { // Hidden field: only bots fill it in.
		$saved = wp_insert_post( wp_slash( array(
			'post_type'    => 'hf_quote',
			'post_status'  => 'private',
			'post_title'   => $v['name'] . ', ' . $v['zip'],
			'post_content' => esc_html( sprintf( "Service: %s\nBedrooms: %d\nBathrooms: %d\nEstimate: \$%d\nEmail: %s\nZIP: %s\n\n%s", get_the_title( $v['service'] ), $v['beds'], $v['baths'], hf_estimate( $v['service'], $v['beds'], $v['baths'] ), $v['email'], $v['zip'], $v['message'] ) ),
		) ) );
	}
	if ( ! $saved ) {
		$GLOBALS['hf_quote'] = array( $v, array( 'form' => 'Your request could not be saved. Try again in a minute.' ) );
		return;
	}
	wp_safe_redirect( add_query_arg( 'sent', '1', get_permalink() ) . '#quote' );
	exit;
} );

add_shortcode( 'hf_estimator', function () {
	$services = hf_services();
	if ( ! $services ) {
		return '';
	}
	wp_enqueue_script( 'hf-estimator', plugins_url( 'assets/estimator.js', __FILE__ ), array(), '2.0.0', array( 'strategy' => 'defer' ) );
	ob_start();
	?>
	<form class="hf-est" method="get" action="<?php echo esc_url( home_url( '/quote/' ) ); ?>">
		<div>
			<fieldset><legend>Which clean?</legend><div class="hf-cleans">
			<?php foreach ( $services as $i => $s ) : ?>
				<label><?php echo get_the_post_thumbnail( $s, 'medium', array( 'alt' => '' ) ); ?><strong><?php echo esc_html( get_the_title( $s ) ); ?></strong><span class="from"><?php echo esc_html( get_post_meta( $s->ID, 'hf_price', true ) ); ?></span>
				<input type="radio" name="clean" value="<?php echo (int) $s->ID; ?>"<?php checked( 0, $i ); ?> data-base="<?php echo hf_base_price( $s->ID ); ?>" data-name="<?php echo esc_attr( get_the_title( $s ) ); ?>" data-desc="<?php echo esc_attr( $s->post_excerpt ); ?>" data-url="<?php echo esc_url( get_permalink( $s ) ); ?>"></label>
			<?php endforeach; ?>
			</div></fieldset>
			<div class="hf-sizes">
			<?php foreach ( array( 'beds' => array( 'Bedrooms', 2, 6 ), 'baths' => array( 'Bathrooms', 1, 4 ) ) as $key => list( $label, $value, $max ) ) : ?>
				<div><label for="est-<?php echo $key; ?>"><?php echo $label; ?></label><div class="hf-stepper"><button type="button" data-step="-1" aria-label="Fewer <?php echo strtolower( $label ); ?>">&minus;</button><input id="est-<?php echo $key; ?>" type="number" name="<?php echo $key; ?>" min="1" max="<?php echo $max; ?>" value="<?php echo $value; ?>"><button type="button" data-step="1" aria-label="More <?php echo strtolower( $label ); ?>">+</button></div></div>
			<?php endforeach; ?>
			</div>
		</div>
		<div class="hf-result">
			<div aria-live="polite"><p class="what" data-out="what">Your estimate</p><p class="total" data-out="total">$0</p></div>
			<p class="desc" data-out="desc"></p>
			<button class="wp-element-button" type="submit">Request this visit</button>
			<p class="small"><a data-out="link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">See what this clean covers</a></p>
		</div>
	</form>
	<?php
	return ob_get_clean();
} );

add_shortcode( 'hf_quote_form', function () {
	if ( isset( $GLOBALS['hf_quote'] ) ) {
		list( $v, $e ) = $GLOBALS['hf_quote'];
	} else {
		$pick = function ( $key, $default ) {
			return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? $_GET[ $key ] : $default;
		};
		$e = array();
		$v = array( 'name' => '', 'email' => '', 'zip' => '', 'message' => '', 'service' => absint( $pick( 'clean', url_to_postid( (string) wp_get_referer() ) ) ), 'beds' => hf_clamp( $pick( 'beds', 2 ), 1, 6 ), 'baths' => hf_clamp( $pick( 'baths', 1 ), 1, 4 ) );
	}

	// Field names must differ from the post type names, which WordPress reads as query variables.
	$attrs = function ( $key ) use ( $e ) {
		return sprintf( 'id="hf-%1$s" name="hf_field_%1$s"%2$s', $key, isset( $e[ $key ] ) ? ' aria-invalid="true" aria-describedby="hf-' . $key . '-error"' : '' );
	};
	$error = function ( $key ) use ( $e ) {
		return isset( $e[ $key ] ) ? '<p class="error" id="hf-' . $key . '-error">' . esc_html( $e[ $key ] ) . '</p>' : '';
	};

	ob_start();
	echo '<div id="quote">';
	if ( isset( $_GET['sent'] ) && ! $e ) {
		echo '<p class="hf-notice" role="status">Request saved. This is a concept site, so nobody will contact you. The request is now in the WordPress dashboard, under Quote requests.</p></div>';
		return ob_get_clean();
	}
	if ( $e ) {
		echo '<p class="hf-notice bad" role="alert">' . esc_html( isset( $e['form'] ) ? $e['form'] : 'Check the marked fields, then send the form again.' ) . '</p>';
	} elseif ( 'hf_service' === get_post_type( $v['service'] ) && 'publish' === get_post_status( $v['service'] ) ) {
		echo '<p class="hf-notice">' . esc_html( sprintf( '%s, about $%s per visit. Add your details to request it.', get_the_title( $v['service'] ), number_format( hf_estimate( $v['service'], $v['beds'], $v['baths'] ) ) ) ) . '</p>';
	}
	?>
	<form class="hf-form" method="post" action="<?php echo esc_url( get_permalink() . '#quote' ); ?>" novalidate>
		<?php wp_nonce_field( 'hf_quote', 'hf_quote_nonce' ); ?>
		<div class="trap" aria-hidden="true"><label>Leave this empty <input name="hf_website" tabindex="-1" autocomplete="off"></label></div>
		<div><label for="hf-service">Clean</label><select <?php echo $attrs( 'service' ); ?> required><option value="">Choose one</option>
			<?php foreach ( hf_services() as $s ) : ?>
				<option value="<?php echo (int) $s->ID; ?>"<?php selected( $v['service'], $s->ID ); ?>><?php echo esc_html( get_the_title( $s ) ); ?></option>
			<?php endforeach; ?></select><?php echo $error( 'service' ); ?></div>
		<div class="q"><label for="hf-beds">Bedrooms</label><input type="number" <?php echo $attrs( 'beds' ); ?> min="1" max="6" value="<?php echo (int) $v['beds']; ?>"></div>
		<div class="q"><label for="hf-baths">Bathrooms</label><input type="number" <?php echo $attrs( 'baths' ); ?> min="1" max="4" value="<?php echo (int) $v['baths']; ?>"></div>
		<div><label for="hf-name">Name</label><input <?php echo $attrs( 'name' ); ?> autocomplete="name" required value="<?php echo esc_attr( $v['name'] ); ?>"><?php echo $error( 'name' ); ?></div>
		<div><label for="hf-zip">ZIP code</label><input <?php echo $attrs( 'zip' ); ?> inputmode="numeric" autocomplete="postal-code" required value="<?php echo esc_attr( $v['zip'] ); ?>"><?php echo $error( 'zip' ); ?></div>
		<div class="full"><label for="hf-email">Email</label><input type="email" <?php echo $attrs( 'email' ); ?> autocomplete="email" required value="<?php echo esc_attr( $v['email'] ); ?>"><?php echo $error( 'email' ); ?></div>
		<div class="full"><label for="hf-message">Anything we should know? (optional)</label><textarea id="hf-message" name="hf_field_message" rows="4"><?php echo esc_textarea( $v['message'] ); ?></textarea></div>
		<p class="full">Demo form. Please use made-up details.</p>
		<div class="full"><button class="wp-element-button" type="submit">Request a visit</button></div>
	</form></div>
	<?php
	return ob_get_clean();
} );

add_action( 'wp_head', function () {
	$text = is_singular() ? get_post_field( 'post_excerpt', get_queried_object_id() ) : '';
	$text = $text ? $text : get_bloginfo( 'description' );
	echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $text ) ) . '">' . "\n";
}, 1 );
