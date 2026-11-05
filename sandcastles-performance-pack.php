<?php
/**
 * Plugin Name:       Sandcastles Performance Pack
 * Plugin URI:        https://wordpressoptimize.com
 * Description:       Audit and install the 6-layer WordPress performance stack: Cache Enabler, Redis Object Cache, Cloudflare, Turnstile, and security hardeners.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Alex Seif
 * Author URI:        https://alexseif.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sandcastles-performance-pack
 * Domain Path:       /languages
 *
 * @package           Sandcastles_Performance_Pack
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SANDCASTLES_PERFORMANCE_PACK_VERSION', '1.0.0' );
define( 'SANDCASTLES_PERFORMANCE_PACK_FILE', __FILE__ );
define( 'SANDCASTLES_PERFORMANCE_PACK_PATH', plugin_dir_path( __FILE__ ) );
define( 'SANDCASTLES_PERFORMANCE_PACK_URL', plugin_dir_url( __FILE__ ) );

require_once SANDCASTLES_PERFORMANCE_PACK_PATH . 'includes/class-stack-manager.php';
require_once SANDCASTLES_PERFORMANCE_PACK_PATH . 'includes/class-plugin-installer.php';
require_once SANDCASTLES_PERFORMANCE_PACK_PATH . 'includes/class-admin-dashboard.php';

/**
 * Initialize Sandcastles Performance Pack when plugins are loaded.
 */
function sandcastles_performance_pack_init() {
	if ( is_admin() ) {
		$stack_manager = new Sandcastles_Performance_Pack_Stack_Manager();
		$installer     = new Sandcastles_Performance_Pack_Plugin_Installer( $stack_manager );
		$installer->init();

		$dashboard = new Sandcastles_Performance_Pack_Admin_Dashboard( $stack_manager );
		$dashboard->init();
	}
}
add_action( 'plugins_loaded', 'sandcastles_performance_pack_init' );
