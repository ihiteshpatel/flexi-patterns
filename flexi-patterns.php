<?php
/**
 * Plugin Name: Flexi Patterns
 * Plugin URI: https://github.com/ihiteshpatel/flexi-patterns
 * Author: Hitesh
 * Author URI: https://profiles.wordpress.org/patelhitesh/
 * Version: 1.0.1
 * Description: A collection of ready-to-use block patterns for the WordPress block editor, including call to action, two columns, image-text alternator and home page layouts.
 * Requires at least: 5.5
 * Requires PHP: 7.0
 * Tags: patterns, layouts, gutenberg
 * License: GNU General Public License v2 or later
 * License URI: http://gnu.org/licenses/gpl-2.0.html
 * Text Domain: flexi-patterns
 * Domain Path: /languages
 */

// Exit if accessed directly
if( ! defined( 'ABSPATH' ) ) exit;

// Define plugin version.
if( ! defined( 'FLEXI_PATTERNS_VERSION' ) ) {
      define( 'FLEXI_PATTERNS_VERSION', '1.0.1' );
}

// Define plugin dir path.
if( ! defined( 'FLEXI_PATTERNS_PATH' ) ) {
      define( 'FLEXI_PATTERNS_PATH', plugin_dir_path( __FILE__ ) );
}

// Define plugin dir url.
if( ! defined( 'FLEXI_PATTERNS_URL' ) ) {
      define( 'FLEXI_PATTERNS_URL', plugin_dir_url( __FILE__ ) );
}

// Define plugin menu slug.
if( ! defined( 'FLEXI_PATTERNS_MENU_SLUG' ) ) {
      define( 'FLEXI_PATTERNS_MENU_SLUG', 'flexi-patterns' );
}

// Define plugin basename.
if( ! defined( 'FLEXI_PATTERNS_BASENAME' ) ) {
      define( 'FLEXI_PATTERNS_BASENAME', plugin_basename( __FILE__ ) );
}

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 * 
 * @since 1.0.0
 * @package flexi-patterns
 */
require FLEXI_PATTERNS_PATH . '/includes/class-flexi-patterns.php';

/**
 * Begins execution of the plugin.
 * 
 * @since 1.0.0
 * @package flexi-patterns
 */
function flexi_patterns_load() {
      Flexi_Patterns_Handler::get_instance();
}
add_action( 'plugins_loaded', 'flexi_patterns_load', apply_filters( 'flexi_patterns_priority_action', 10 ) );