<?php
/**
 * Stack Manager for Sandcastles Performance Pack.
 *
 * Defines the managed plugin stack and provides status detection.
 *
 * @package Sandcastles_Performance_Pack
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Sandcastles_Performance_Pack_Stack_Manager
 */
class Sandcastles_Performance_Pack_Stack_Manager {

	/**
	 * Retrieve the defined performance and security plugin stack.
	 *
	 * @return array
	 */
	public function get_stack() {
		return [
			'cache-enabler'              => [
				'slug'         => 'cache-enabler',
				'file'         => 'cache-enabler/cache-enabler.php',
				'name'         => __( 'Cache Enabler', 'sandcastles-performance-pack' ),
				'category'     => __( 'Page Caching', 'sandcastles-performance-pack' ),
				'description'  => __( 'Lightweight static HTML disk caching engine with WebP support and instant sub-200ms TTFB.', 'sandcastles-performance-pack' ),
				'settings_url' => admin_url( 'options-general.php?page=cache-enabler' ),
				'wp_org_url'   => 'https://wordpress.org/plugins/cache-enabler/',
			],
			'redis-cache'                => [
				'slug'         => 'redis-cache',
				'file'         => 'redis-cache/redis-cache.php',
				'name'         => __( 'Redis Object Cache', 'sandcastles-performance-pack' ),
				'category'     => __( 'Object Caching', 'sandcastles-performance-pack' ),
				'description'  => __( 'Persistent in-memory object caching for lightning-fast database responses and zero admin lag.', 'sandcastles-performance-pack' ),
				'settings_url' => admin_url( 'options-general.php?page=redis-cache' ),
				'wp_org_url'   => 'https://wordpress.org/plugins/redis-cache/',
			],
			'disable-comments'           => [
				'slug'         => 'disable-comments',
				'file'         => 'disable-comments/disable-comments.php',
				'name'         => __( 'Disable Comments', 'sandcastles-performance-pack' ),
				'category'     => __( 'Bloat Removal', 'sandcastles-performance-pack' ),
				'description'  => __( 'Globally eliminates comment query overhead, spam processing, and unused comment post types.', 'sandcastles-performance-pack' ),
				'settings_url' => admin_url( 'options-general.php?page=disable_comments_settings' ),
				'wp_org_url'   => 'https://wordpress.org/plugins/disable-comments/',
			],
			'disable-xml-rpc'            => [
				'slug'         => 'disable-xml-rpc',
				'file'         => 'disable-xml-rpc/disable-xml-rpc.php',
				'name'         => __( 'Disable XML-RPC', 'sandcastles-performance-pack' ),
				'category'     => __( 'API Hardening', 'sandcastles-performance-pack' ),
				'description'  => __( 'Eliminates legacy XML-RPC brute-force amplification vectors and unwanted pingback traffic.', 'sandcastles-performance-pack' ),
				'settings_url' => admin_url( 'options-general.php' ),
				'wp_org_url'   => 'https://wordpress.org/plugins/disable-xml-rpc/',
			],
			'cloudflare'                 => [
				'slug'         => 'cloudflare',
				'file'         => 'cloudflare/cloudflare.php',
				'name'         => __( 'Cloudflare', 'sandcastles-performance-pack' ),
				'category'     => __( 'Edge Optimization', 'sandcastles-performance-pack' ),
				'description'  => __( 'Official Cloudflare integration for edge cache purging, APO delivery, and CDN acceleration.', 'sandcastles-performance-pack' ),
				'settings_url' => admin_url( 'options-general.php?page=cloudflare' ),
				'wp_org_url'   => 'https://wordpress.org/plugins/cloudflare/',
			],
			'simple-cloudflare-turnstile' => [
				'slug'         => 'simple-cloudflare-turnstile',
				'file'         => 'simple-cloudflare-turnstile/simple-cloudflare-turnstile.php',
				'name'         => __( 'Simple Cloudflare Turnstile', 'sandcastles-performance-pack' ),
				'category'     => __( 'Bot Protection', 'sandcastles-performance-pack' ),
				'description'  => __( 'Frictionless, privacy-respecting CAPTCHA alternative protecting forms without tracking cookies or layout shifts.', 'sandcastles-performance-pack' ),
				'settings_url' => admin_url( 'options-general.php?page=simple-cloudflare-turnstile' ),
				'wp_org_url'   => 'https://wordpress.org/plugins/simple-cloudflare-turnstile/',
			],
		];
	}

	/**
	 * Get a single plugin definition by slug.
	 *
	 * @param string $slug
	 * @return array|null
	 */
	public function get_plugin( $slug ) {
		$stack = $this->get_stack();
		return $stack[ $slug ] ?? null;
	}

	/**
	 * Check if a plugin file exists in wp-content/plugins.
	 *
	 * @param string $file
	 * @return bool
	 */
	public function is_installed( $file ) {
		return file_exists( WP_PLUGIN_DIR . '/' . $file );
	}

	/**
	 * Check if a plugin is currently active.
	 *
	 * @param string $file
	 * @return bool
	 */
	public function is_active( $file ) {
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		return is_plugin_active( $file );
	}

	/**
	 * Get current status of a plugin ('active', 'inactive', 'missing').
	 *
	 * @param string $file
	 * @return string
	 */
	public function get_status( $file ) {
		if ( $this->is_active( $file ) ) {
			return 'active';
		}

		if ( $this->is_installed( $file ) ) {
			return 'inactive';
		}

		return 'missing';
	}

	/**
	 * Retrieve a summary of the stack status.
	 *
	 * @return array
	 */
	public function get_summary() {
		$stack = $this->get_stack();
		$total = count( $stack );
		$active   = 0;
		$inactive = 0;
		$missing  = 0;

		foreach ( $stack as $plugin ) {
			$status = $this->get_status( $plugin['file'] );
			if ( 'active' === $status ) {
				$active++;
			} elseif ( 'inactive' === $status ) {
				$inactive++;
			} else {
				$missing++;
			}
		}

		$percentage = $total > 0 ? (int) round( ( $active / $total ) * 100 ) : 0;

		return [
			'total'      => $total,
			'active'     => $active,
			'inactive'   => $inactive,
			'missing'    => $missing,
			'percentage' => $percentage,
		];
	}
}
