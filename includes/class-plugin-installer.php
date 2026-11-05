<?php
/**
 * Plugin Installer & AJAX Handlers for WPO Performance Pack.
 *
 * @package WPO_Performance_Pack
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class WPO_Performance_Pack_Plugin_Installer
 */
class WPO_Performance_Pack_Plugin_Installer {

	/**
	 * Stack manager instance.
	 *
	 * @var WPO_Performance_Pack_Stack_Manager
	 */
	private $stack_manager;

	/**
	 * Constructor.
	 *
	 * @param WPO_Performance_Pack_Stack_Manager $stack_manager
	 */
	public function __construct( WPO_Performance_Pack_Stack_Manager $stack_manager ) {
		$this->stack_manager = $stack_manager;
	}

	/**
	 * Register AJAX hooks.
	 */
	public function init() {
		add_action( 'wp_ajax_wpo_install_plugin', [ $this, 'ajax_install_plugin' ] );
		add_action( 'wp_ajax_wpo_activate_plugin', [ $this, 'ajax_activate_plugin' ] );
	}

	/**
	 * Handle AJAX request to install and activate a plugin from WordPress.org.
	 */
	public function ajax_install_plugin() {
		check_ajax_referer( 'wpo_performance_pack_nonce', 'nonce' );

		if ( ! current_user_can( 'install_plugins' ) || ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error(
				[ 'message' => __( 'Insufficient permissions to install plugins.', 'wpo-performance-pack' ) ],
				403
			);
		}

		$slug   = isset( $_POST['slug'] ) ? sanitize_key( wp_unslash( $_POST['slug'] ) ) : '';
		$plugin = $this->stack_manager->get_plugin( $slug );

		if ( ! $plugin ) {
			wp_send_json_error(
				[ 'message' => __( 'Plugin not found in allowed stack.', 'wpo-performance-pack' ) ],
				400
			);
		}

		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		// Fetch download link from WordPress.org API.
		$api = plugins_api(
			'plugin_information',
			[
				'slug'   => $slug,
				'fields' => [
					'short_description' => false,
					'sections'          => false,
					'requires'          => false,
					'rating'            => false,
					'ratings'           => false,
					'downloaded'        => false,
					'last_updated'      => false,
					'added'             => false,
					'tags'              => false,
					'compatibility'     => false,
					'homepage'          => false,
					'donate_link'       => false,
				],
			]
		);

		if ( is_wp_error( $api ) ) {
			wp_send_json_error( [ 'message' => $api->get_error_message() ] );
		}

		// Install plugin via WordPress upgrader with silent AJAX skin.
		$skin     = new WP_Ajax_Upgrader_Skin();
		$upgrader = new Plugin_Upgrader( $skin );
		$result   = $upgrader->install( $api->download_link );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( [ 'message' => $result->get_error_message() ] );
		}

		if ( false === $result ) {
			wp_send_json_error( [ 'message' => __( 'Installation failed. Check filesystem permissions.', 'wpo-performance-pack' ) ] );
		}

		// Activate immediately upon successful installation.
		$activate = activate_plugin( $plugin['file'] );

		if ( is_wp_error( $activate ) ) {
			wp_send_json_error( [ 'message' => $activate->get_error_message() ] );
		}

		wp_send_json_success(
			[
				'message'      => sprintf(
					/* translators: %s: Plugin name */
					__( '%s successfully installed and activated.', 'wpo-performance-pack' ),
					$plugin['name']
				),
				'settings_url' => $plugin['settings_url'],
			]
		);
	}

	/**
	 * Handle AJAX request to activate an already installed plugin.
	 */
	public function ajax_activate_plugin() {
		check_ajax_referer( 'wpo_performance_pack_nonce', 'nonce' );

		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error(
				[ 'message' => __( 'Insufficient permissions to activate plugins.', 'wpo-performance-pack' ) ],
				403
			);
		}

		$slug   = isset( $_POST['slug'] ) ? sanitize_key( wp_unslash( $_POST['slug'] ) ) : '';
		$plugin = $this->stack_manager->get_plugin( $slug );

		if ( ! $plugin ) {
			wp_send_json_error(
				[ 'message' => __( 'Plugin not found in allowed stack.', 'wpo-performance-pack' ) ],
				400
			);
		}

		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		$activate = activate_plugin( $plugin['file'] );

		if ( is_wp_error( $activate ) ) {
			wp_send_json_error( [ 'message' => $activate->get_error_message() ] );
		}

		wp_send_json_success(
			[
				'message'      => sprintf(
					/* translators: %s: Plugin name */
					__( '%s successfully activated.', 'wpo-performance-pack' ),
					$plugin['name']
				),
				'settings_url' => $plugin['settings_url'],
			]
		);
	}
}
