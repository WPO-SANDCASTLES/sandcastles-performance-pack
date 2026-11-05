<?php
/**
 * Admin Dashboard UI for Sandcastles Performance Pack.
 *
 * @package Sandcastles_Performance_Pack
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Sandcastles_Performance_Pack_Admin_Dashboard
 */
class Sandcastles_Performance_Pack_Admin_Dashboard {

	/**
	 * Stack manager instance.
	 *
	 * @var Sandcastles_Performance_Pack_Stack_Manager
	 */
	private $stack_manager;

	/**
	 * Constructor.
	 *
	 * @param Sandcastles_Performance_Pack_Stack_Manager $stack_manager
	 */
	public function __construct( Sandcastles_Performance_Pack_Stack_Manager $stack_manager ) {
		$this->stack_manager = $stack_manager;
	}

	/**
	 * Register hooks.
	 */
	public function init() {
		add_action( 'admin_menu', [ $this, 'register_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_filter(
			'plugin_action_links_' . plugin_basename( SANDCASTLES_PERFORMANCE_PACK_FILE ),
			[ $this, 'add_action_links' ]
		);
	}

	/**
	 * Add custom action links on the Plugins list screen.
	 *
	 * @param array $links Existing plugin action links.
	 * @return array
	 */
	public function add_action_links( $links ) {
		$dashboard_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'tools.php?page=sandcastles-performance-pack' ) ),
			esc_html__( 'Dashboard', 'sandcastles-performance-pack' )
		);
		array_unshift( $links, $dashboard_link );
		return $links;
	}

	/**
	 * Register Tools > Performance Pack menu item.
	 */
	public function register_menu() {
		add_management_page(
			__( 'Performance Pack', 'sandcastles-performance-pack' ),
			__( 'Performance Pack', 'sandcastles-performance-pack' ),
			'manage_options',
			'sandcastles-performance-pack',
			[ $this, 'render_dashboard' ]
		);
	}

	/**
	 * Enqueue assets only on the plugin admin dashboard page.
	 *
	 * @param string $hook
	 */
	public function enqueue_assets( $hook ) {
		if ( 'tools_page_sandcastles-performance-pack' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'sandcastles-performance-pack-admin',
			SANDCASTLES_PERFORMANCE_PACK_URL . 'assets/css/admin.css',
			[ 'dashicons' ],
			SANDCASTLES_PERFORMANCE_PACK_VERSION
		);

		wp_enqueue_script(
			'sandcastles-performance-pack-admin',
			SANDCASTLES_PERFORMANCE_PACK_URL . 'assets/js/admin.js',
			[],
			SANDCASTLES_PERFORMANCE_PACK_VERSION,
			true
		);

		wp_localize_script(
			'sandcastles-performance-pack-admin',
			'sppConfig',
			[
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'sandcastles_performance_pack_nonce' ),
				'i18n'    => [
					'installing'     => __( 'Installing & Activating...', 'sandcastles-performance-pack' ),
					'activating'     => __( 'Activating...', 'sandcastles-performance-pack' ),
					'active'         => __( 'Active', 'sandcastles-performance-pack' ),
					'configure'      => __( 'Configure', 'sandcastles-performance-pack' ),
					'zeroConfig'     => __( 'Zero Config Required', 'sandcastles-performance-pack' ),
					'installError'   => __( 'Action failed. Please try again.', 'sandcastles-performance-pack' ),
					'allActive'      => __( 'All recommended plugins are active!', 'sandcastles-performance-pack' ),
					'bulkInstalling' => __( 'Installing All Missing Plugins...', 'sandcastles-performance-pack' ),
				],
			]
		);
	}

	/**
	 * Render the administrative stack dashboard.
	 */
	public function render_dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'sandcastles-performance-pack' ) );
		}

		$stack   = $this->stack_manager->get_stack();
		$summary = $this->stack_manager->get_summary();
		?>
		<div class="wrap spp-wrap">
			<div class="spp-header">
				<div class="spp-header-brand">
					<img
						src="<?php echo esc_url( SANDCASTLES_PERFORMANCE_PACK_URL . 'assets/img/logo.png' ); ?>"
						alt="<?php esc_attr_e( 'Sandcastles Holdings Logo', 'sandcastles-performance-pack' ); ?>"
						class="spp-header-logo"
					/>
					<div class="spp-header-meta">
						<div class="spp-brand-badges">
							<span class="spp-badge-brand"><?php esc_html_e( 'Sandcastles Holdings', 'sandcastles-performance-pack' ); ?></span>
							<span class="spp-badge-version">v<?php echo esc_html( SANDCASTLES_PERFORMANCE_PACK_VERSION ); ?></span>
						</div>
						<h1 class="spp-title"><?php esc_html_e( 'Performance Pack', 'sandcastles-performance-pack' ); ?></h1>
						<p class="spp-subtitle">
							<?php esc_html_e( 'The essential 6-layer WordPress performance and security stack. Audits and provisions sub-200ms TTFB, zero bloat, and Core Web Vitals optimization.', 'sandcastles-performance-pack' ); ?>
						</p>
					</div>
				</div>
			</div>

			<div id="spp-notices" class="spp-notices"></div>

			<div class="spp-summary-card">
				<div class="spp-summary-header">
					<div class="spp-summary-title-group">
						<h2 class="spp-summary-title"><?php esc_html_e( 'Stack Health & Coverage', 'sandcastles-performance-pack' ); ?></h2>
						<span id="spp-summary-counter" class="spp-summary-counter">
							<?php
							printf(
								/* translators: 1: Active plugins count, 2: Total plugins count */
								esc_html__( '%1$d of %2$d recommended components active', 'sandcastles-performance-pack' ),
								absint( $summary['active'] ),
								absint( $summary['total'] )
							);
							?>
						</span>
					</div>
					<?php if ( $summary['missing'] > 0 ) : ?>
						<button type="button" id="spp-bulk-install" class="button button-primary button-hero spp-bulk-btn">
							<span class="dashicons dashicons-download"></span>
							<?php esc_html_e( 'Install All Missing Plugins', 'sandcastles-performance-pack' ); ?>
						</button>
					<?php endif; ?>
				</div>

				<div class="spp-progress-bar-container">
					<div
						id="spp-progress-bar"
						class="spp-progress-bar"
						style="width: <?php echo esc_attr( $summary['percentage'] ); ?>%;"
						role="progressbar"
						aria-valuenow="<?php echo esc_attr( $summary['percentage'] ); ?>"
						aria-valuemin="0"
						aria-valuemax="100"
					></div>
				</div>
			</div>

			<div class="spp-grid">
				<?php foreach ( $stack as $slug => $plugin ) : ?>
					<?php
					$status = $this->stack_manager->get_status( $plugin['file'] );
					?>
					<div
						id="spp-card-<?php echo esc_attr( $slug ); ?>"
						class="spp-card spp-card-<?php echo esc_attr( $status ); ?>"
						data-slug="<?php echo esc_attr( $slug ); ?>"
						data-file="<?php echo esc_attr( $plugin['file'] ); ?>"
					>
						<div class="spp-card-header">
							<span class="spp-category-tag"><?php echo esc_html( $plugin['category'] ); ?></span>
							<div class="spp-card-badge-wrap">
								<?php if ( 'active' === $status ) : ?>
									<span class="spp-status-badge spp-status-active">
										<span class="dashicons dashicons-yes-alt"></span>
										<?php esc_html_e( 'Active', 'sandcastles-performance-pack' ); ?>
									</span>
								<?php elseif ( 'inactive' === $status ) : ?>
									<span class="spp-status-badge spp-status-inactive">
										<span class="dashicons dashicons-warning"></span>
										<?php esc_html_e( 'Installed (Inactive)', 'sandcastles-performance-pack' ); ?>
									</span>
								<?php else : ?>
									<span class="spp-status-badge spp-status-missing">
										<span class="dashicons dashicons-minus"></span>
										<?php esc_html_e( 'Not Installed', 'sandcastles-performance-pack' ); ?>
									</span>
								<?php endif; ?>
							</div>
						</div>

						<div class="spp-card-body">
							<h3 class="spp-card-title">
								<a href="<?php echo esc_url( $plugin['wp_org_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $plugin['name'] ); ?>
									<span class="dashicons dashicons-external"></span>
								</a>
							</h3>
							<p class="spp-card-desc"><?php echo esc_html( $plugin['description'] ); ?></p>
						</div>

						<div class="spp-card-footer">
							<div class="spp-card-actions">
								<?php if ( 'active' === $status ) : ?>
									<?php if ( ! empty( $plugin['settings_url'] ) ) : ?>
										<a href="<?php echo esc_url( $plugin['settings_url'] ); ?>" class="button button-secondary spp-btn-configure">
											<?php esc_html_e( 'Configure', 'sandcastles-performance-pack' ); ?>
										</a>
									<?php else : ?>
										<span class="spp-zero-config">
											<span class="dashicons dashicons-yes"></span>
											<?php esc_html_e( 'Zero Config Required', 'sandcastles-performance-pack' ); ?>
										</span>
									<?php endif; ?>
								<?php elseif ( 'inactive' === $status ) : ?>
									<button
										type="button"
										class="button button-secondary spp-action-btn"
										data-action="activate"
										data-slug="<?php echo esc_attr( $slug ); ?>"
									>
										<?php esc_html_e( 'Activate', 'sandcastles-performance-pack' ); ?>
									</button>
								<?php else : ?>
									<button
										type="button"
										class="button button-primary spp-action-btn"
										data-action="install"
										data-slug="<?php echo esc_attr( $slug ); ?>"
									>
										<?php esc_html_e( 'Install & Activate', 'sandcastles-performance-pack' ); ?>
									</button>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
