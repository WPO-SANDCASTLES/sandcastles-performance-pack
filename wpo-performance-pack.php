<?php
/**
 * Plugin Name:       WPO Performance Pack
 * Plugin URI:        https://wordpressoptimize.com
 * Description:       The essential WordPress performance and security stack enforcer. Audits and installs Cache Enabler, Redis Object Cache, Cloudflare, Turnstile, and bloat reduction plugins.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Alex Seif
 * Author URI:        https://alexseif.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wpo-performance-pack
 * Domain Path:       /languages
 *
 * @package           WPO_Performance_Pack
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WPO_PERFORMANCE_PACK_VERSION', '1.0.0' );
define( 'WPO_PERFORMANCE_PACK_FILE', __FILE__ );
define( 'WPO_PERFORMANCE_PACK_PATH', plugin_dir_path( __FILE__ ) );
define( 'WPO_PERFORMANCE_PACK_URL', plugin_dir_url( __FILE__ ) );

require_once WPO_PERFORMANCE_PACK_PATH . 'includes/class-stack-manager.php';
require_once WPO_PERFORMANCE_PACK_PATH . 'includes/class-plugin-installer.php';
require_once WPO_PERFORMANCE_PACK_PATH . 'includes/class-admin-dashboard.php';

/**
 * Initialize WPO Performance Pack when plugins are loaded.
 */
function wpo_performance_pack_init() {
	load_plugin_textdomain(
		'wpo-performance-pack',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);

	if ( is_admin() ) {
		$stack_manager = new WPO_Performance_Pack_Stack_Manager();
		$installer     = new WPO_Performance_Pack_Plugin_Installer( $stack_manager );
		$installer->init();

		$dashboard = new WPO_Performance_Pack_Admin_Dashboard( $stack_manager );
		$dashboard->init();
	}
}
add_action( 'plugins_loaded', 'wpo_performance_pack_init' );
