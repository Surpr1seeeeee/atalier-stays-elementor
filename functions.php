<?php
/**
 * Atelier Stays theme functions.
 *
 * @package Atelier_Stays
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ATELIER_STAYS_VERSION', '1.0.0' );

function atelier_stays_setup() {
	load_theme_textdomain( 'atelier-stays', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'elementor',
		array(
			'header-footer' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'atelier-stays' ),
			'footer'  => __( 'Footer navigation', 'atelier-stays' ),
		)
	);
}
add_action( 'after_setup_theme', 'atelier_stays_setup' );

function atelier_stays_activate() {
	atelier_stays_register_room_type();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'atelier_stays_activate' );

function atelier_stays_assets() {
	wp_enqueue_style(
		'atelier-stays-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=DM+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'atelier-stays-style', get_stylesheet_uri(), array( 'atelier-stays-fonts' ), ATELIER_STAYS_VERSION );
	wp_enqueue_script( 'atelier-stays-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), ATELIER_STAYS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'atelier_stays_assets' );

function atelier_stays_elementor_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'atelier_stays_elementor_locations' );

function atelier_stays_default_menu() {
	$items = array(
		'/'         => __( 'Home', 'atelier-stays' ),
		'/rooms/'   => __( 'Rooms', 'atelier-stays' ),
		'/about/'   => __( 'Our story', 'atelier-stays' ),
		'/contact/' => __( 'Contact', 'atelier-stays' ),
	);
	echo '<ul>';
	foreach ( $items as $path => $label ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( home_url( $path ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

function atelier_stays_register_room_type() {
	$labels = array(
		'name'                  => __( 'Rooms & Suites', 'atelier-stays' ),
		'singular_name'         => __( 'Room', 'atelier-stays' ),
		'add_new_item'          => __( 'Add New Room', 'atelier-stays' ),
		'edit_item'             => __( 'Edit Room', 'atelier-stays' ),
		'new_item'              => __( 'New Room', 'atelier-stays' ),
		'view_item'             => __( 'View Room', 'atelier-stays' ),
		'search_items'          => __( 'Search Rooms', 'atelier-stays' ),
		'not_found'             => __( 'No rooms found', 'atelier-stays' ),
		'not_found_in_trash'    => __( 'No rooms found in Trash', 'atelier-stays' ),
		'all_items'             => __( 'All Rooms', 'atelier-stays' ),
		'menu_name'             => __( 'Rooms', 'atelier-stays' ),
	);

	register_post_type(
		'atelier_room',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-admin-home',
			'rewrite'      => array( 'slug' => 'rooms' ),
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);
}
add_action( 'init', 'atelier_stays_register_room_type' );

function atelier_stays_booking_shortcode( $shortcode_attributes = array() ) {
	$attributes = shortcode_atts(
		array(
			'compact' => 'false',
		),
		$shortcode_attributes,
		'atelier_stays_booking_form'
	);
	ob_start();
	get_template_part(
		'template-parts/booking-form',
		null,
		array( 'compact' => 'true' === strtolower( $attributes['compact'] ) )
	);
	return ob_get_clean();
}
add_shortcode( 'atelier_stays_booking_form', 'atelier_stays_booking_shortcode' );

function atelier_stays_has_page_content( $post_id ) {
	if ( trim( (string) get_post_field( 'post_content', $post_id ) ) ) {
		return true;
	}

	$builder_data = get_post_meta( $post_id, '_elementor_data', true );
	return 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true )
		&& ! empty( $builder_data )
		&& '[]' !== $builder_data;
}

function atelier_stays_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'atelier_stays_content_width', 1200 );
}
add_action( 'after_setup_theme', 'atelier_stays_content_width', 0 );

function atelier_stays_booking_redirect( $status ) {
	$referer = wp_get_referer();
	$target  = $referer ? $referer : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'booking', $status, $target ) );
	exit;
}

function atelier_stays_handle_booking() {
	if ( 'POST' !== strtoupper( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		atelier_stays_booking_redirect( 'error' );
	}

	$nonce = isset( $_POST['atelier_stays_booking_nonce'] )
		? sanitize_text_field( wp_unslash( $_POST['atelier_stays_booking_nonce'] ) )
		: '';
	if ( ! wp_verify_nonce( $nonce, 'atelier_stays_booking' ) ) {
		atelier_stays_booking_redirect( 'error' );
	}

	$honeypot = isset( $_POST['company_website'] ) ? sanitize_text_field( wp_unslash( $_POST['company_website'] ) ) : '';
	if ( '' !== $honeypot ) {
		atelier_stays_booking_redirect( 'sent' );
	}

	$name      = isset( $_POST['guest_name'] ) ? sanitize_text_field( wp_unslash( $_POST['guest_name'] ) ) : '';
	$email     = isset( $_POST['guest_email'] ) ? sanitize_email( wp_unslash( $_POST['guest_email'] ) ) : '';
	$arrival   = isset( $_POST['arrival'] ) ? sanitize_text_field( wp_unslash( $_POST['arrival'] ) ) : '';
	$departure = isset( $_POST['departure'] ) ? sanitize_text_field( wp_unslash( $_POST['departure'] ) ) : '';
	$guests    = isset( $_POST['guests'] ) ? absint( $_POST['guests'] ) : 0;
	$room      = isset( $_POST['room_preference'] ) ? sanitize_text_field( wp_unslash( $_POST['room_preference'] ) ) : '';
	$message   = isset( $_POST['guest_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['guest_message'] ) ) : '';

	$date_format = 'Y-m-d';
	$arrival_date = DateTime::createFromFormat( $date_format, $arrival );
	$departure_date = DateTime::createFromFormat( $date_format, $departure );
	$valid_dates = $arrival_date && $departure_date
		&& $arrival_date->format( $date_format ) === $arrival
		&& $departure_date->format( $date_format ) === $departure
		&& $arrival >= current_time( $date_format )
		&& $departure_date > $arrival_date;

	if (
		'' === $name
		|| strlen( $name ) > 100
		|| ! is_email( $email )
		|| strlen( $email ) > 254
		|| strlen( $room ) > 100
		|| strlen( $message ) > 2000
		|| ! $valid_dates
		|| $guests < 1
		|| $guests > 12
	) {
		atelier_stays_booking_redirect( 'error' );
	}

	$subject = sprintf(
		/* translators: %s: guest name */
		__( 'Stay enquiry from %s', 'atelier-stays' ),
		$name
	);
	$body = implode(
		"\n",
		array(
			__( 'A guest has requested availability. Please confirm availability and rates directly with them.', 'atelier-stays' ),
			'',
			sprintf( __( 'Name: %s', 'atelier-stays' ), $name ),
			sprintf( __( 'Email: %s', 'atelier-stays' ), $email ),
			sprintf( __( 'Arrival: %s', 'atelier-stays' ), $arrival ),
			sprintf( __( 'Departure: %s', 'atelier-stays' ), $departure ),
			sprintf( __( 'Guests: %d', 'atelier-stays' ), $guests ),
			sprintf( __( 'Room preference: %s', 'atelier-stays' ), $room ? $room : __( 'No preference', 'atelier-stays' ) ),
			sprintf( __( 'Message: %s', 'atelier-stays' ), $message ? $message : __( 'None', 'atelier-stays' ) ),
		)
	);
	$sent = wp_mail(
		get_option( 'admin_email' ),
		$subject,
		$body,
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	atelier_stays_booking_redirect( $sent ? 'sent' : 'error' );
}
add_action( 'admin_post_atelier_stays_booking', 'atelier_stays_handle_booking' );
add_action( 'admin_post_nopriv_atelier_stays_booking', 'atelier_stays_handle_booking' );
