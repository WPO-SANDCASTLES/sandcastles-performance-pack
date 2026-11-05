<?php
/**
 * Uninstall routine for WPO Performance Pack.
 *
 * Cleans up options and transient data when the plugin is deleted via WP Admin.
 *
 * @package WPO_Performance_Pack
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Delete options and transient caches stored by the plugin.
delete_option( 'wpo_performance_pack_settings' );
delete_transient( 'wpo_performance_pack_stack_status' );
