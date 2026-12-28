<?php
/*
Plugin Name: Sticky Side Buttons
Version: 2.0.4
Plugin URI: https://wordpress.org/plugins/sticky-side-buttons/
Description: Flexible button creator allowing you to stick floating buttons to the side of your site.
Author: Maeve Lander
Author URI: https://profiles.wordpress.org/enigmaweb/
Text Domain: sticky-side-buttons
Domain Path: /languages
License: GPL v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Requires at least: 5.0
Tested up to: 6.4
Requires PHP: 7.4
Network: false
*/

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Required plugin files
 */
require_once 'ssb-main.php';
require_once 'ssb-ui.php';


/**
 * Plugin Activation
 */
function ssb_activate() {

	// Keep the choices already made on this site. A new site has none.
	if ( is_array( get_option( 'ssb_settings' ) ) ) {
		return;
	}

	update_option( 'ssb_settings', array(
		'show_on_frontpage' => 1,
		'show_on_posts' => 1,
		'show_on_pages' => 1
	) );

	update_option( 'ssb_showoncpt', array_values( get_post_types( array( '_builtin' => false ) ) ) );

}

register_activation_hook( __FILE__, 'ssb_activate' );


/**
 * Initialize the plugin
 *
 * @since 1.0
 */
function ssb_init() {
	global $ssb;
	$ssb = new ssb_main();
}
add_action( 'plugins_loaded', 'ssb_init' );
