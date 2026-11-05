<?php
/**
 * Admin Dashboard UI for WPO Performance Pack.
 *
 * @package WPO_Performance_Pack
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class WPO_Performance_Pack_Admin_Dashboard
 */
class WPO_Performance_Pack_Admin_Dashboard {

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
	 * Register hooks.
	 */
	public function init() {
		add_action( 'admin_menu', [ $this, 'register_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
	}

	/**
	 * Register Tools > WPO Performance Pack menu item.
	 */
	public function register_menu() {
		add_management_page(
			__( 'WPO Performance Pack', 'wpo-performance-pack' ),
			__( 'WPO Performance Pack', 'wpo-performance-pack' ),
			'manage_options',
			'wpo-performance-pack',
			[ $this, 'render_dashboard' ]
		);
	}

	/**
	 * Enqueue assets only on the plugin admin dashboard page.
	 *
	 * @param string $hook
	 */
	public function enqueue_assets( $hook ) {
		if ( 'tools_page_wpo-performance-pack' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'wpo-performance-pack-admin',
			WPO_PERFORMANCE_PACK_URL . 'assets/css/admin.css',
			[ 'dashicons' ],
			WPO_PERFORMANCE_PACK_VERSION
		);

		wp_enqueue_script(
			'wpo-performance-pack-admin',
			WPO_PERFORMANCE_PACK_URL . 'assets/js/admin.js',
			[],
			WPO_PERFORMANCE_PACK_VERSION,
			true
		);

		wp_localize_script(
			'wpo-performance-pack-admin',
			'wpoPerformancePack',
			[
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'wpo_performance_pack_nonce' ),
				'i18n'    => [
					'installing'     => __( 'Installing & Activating...', 'wpo-performance-pack' ),
					'activating'     => __( 'Activating...', 'wpo-performance-pack' ),
					'active'         => __( 'Active', 'wpo-performance-pack' ),
					'configure'      => __( 'Configure', 'wpo-performance-pack' ),
					'installError'   => __( 'Action failed. Please try again.', 'wpo-performance-pack' ),
					'allActive'      => __( 'All recommended plugins are active!', 'wpo-performance-pack' ),
					'bulkInstalling' => __( 'Installing All Missing Plugins...', 'wpo-performance-pack' ),
				],
			]
		);
	}

	/**
	 * Render the administrative stack dashboard.
	 */
	public function render_dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'wpo-performance-pack' ) );
		}

		$stack   = $this->stack_manager->get_stack();
		$summary = $this->stack_manager->get_summary();
		?>
		<div class="wrap wpo-wrap">
			<div class="wpo-header">
				<div class="wpo-header-content">
					<div class="wpo-brand-meta">
						<span class="wpo-badge-brand"><?php esc_html_e( 'Sandcastles Holdings', 'wpo-performance-pack' ); ?></span>
						<span class="wpo-badge-version">v<?php echo esc_html( WPO_PERFORMANCE_PACK_VERSION ); ?></span>
					</div>
					<h1 class="wpo-title"><?php esc_html_e( 'WPO Performance Pack', 'wpo-performance-pack' ); ?></h1>
					<p class="wpo-subtitle">
						<?php esc_html_e( 'The essential 6-layer WordPress performance and security stack. Audits and provisions sub-200ms TTFB, zero bloat, and Core Web Vitals optimization.', 'wpo-performance-pack' ); ?>
					</p>
				</div>
			</div>

			<div id="wpo-notices" class="wpo-notices"></div>

			<div class="wpo-summary-card">
				<div class="wpo-summary-header">
					<div class="wpo-summary-title-group">
						<h2 class="wpo-summary-title"><?php esc_html_e( 'Stack Health & Coverage', 'wpo-performance-pack' ); ?></h2>
						<span id="wpo-summary-counter" class="wpo-summary-counter">
							<?php
							printf(
								/* translators: 1: Active plugins count, 2: Total plugins count */
								esc_html__( '%1$d of %2$d recommended components active', 'wpo-performance-pack' ),
								absint( $summary['active'] ),
								absint( $summary['total'] )
							);
							?>
						</span>
					</div>
					<?php if ( $summary['missing'] > 0 ) : ?>
						<button type="button" id="wpo-bulk-install" class="button button-primary button-hero wpo-bulk-btn">
							<span class="dashicons dashicons-download"></span>
							<?php esc_html_e( 'Install All Missing Plugins', 'wpo-performance-pack' ); ?>
						</button>
					<?php endif; ?>
				</div>

				<div class="wpo-progress-bar-container">
					<div
						id="wpo-progress-bar"
						class="wpo-progress-bar"
						style="width: <?php echo esc_attr( $summary['percentage'] ); ?>%;"
						role="progressbar"
						aria-valuenow="<?php echo esc_attr( $summary['percentage'] ); ?>"
						aria-valuemin="0"
						aria-valuemax="100"
					></div>
				</div>
			</div>

			<div class="wpo-grid">
				<?php foreach ( $stack as $slug => $plugin ) : ?>
					<?php
					$status = $this->stack_manager->get_status( $plugin['file'] );
					?>
					<div
						id="wpo-card-<?php echo esc_attr( $slug ); ?>"
						class="wpo-card wpo-card-<?php echo esc_attr( $status ); ?>"
						data-slug="<?php echo esc_attr( $slug ); ?>"
						data-file="<?php echo esc_attr( $plugin['file'] ); ?>"
					>
						<div class="wpo-card-header">
							<span class="wpo-category-tag"><?php echo esc_html( $plugin['category'] ); ?></span>
							<div class="wpo-card-badge-wrap">
								<?php if ( 'active' === $status ) : ?>
									<span class="wpo-status-badge wpo-status-active">
										<span class="dashicons dashicons-yes-alt"></span>
										<?php esc_html_e( 'Active', 'wpo-performance-pack' ); ?>
									</span>
								<?php elseif ( 'inactive' === $status ) : ?>
									<span class="wpo-status-badge wpo-status-inactive">
										<span class="dashicons dashicons-warning"></span>
										<?php esc_html_e( 'Installed (Inactive)', 'wpo-performance-pack' ); ?>
									</span>
								<?php else : ?>
									<span class="wpo-status-badge wpo-status-missing">
										<span class="dashicons dashicons-minus"></span>
										<?php esc_html_e( 'Not Installed', 'wpo-performance-pack' ); ?>
									</span>
								<?php endif; ?>
							</div>
						</div>

						<div class="wpo-card-body">
							<h3 class="wpo-card-title">
								<a href="<?php echo esc_url( $plugin['wp_org_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $plugin['name'] ); ?>
									<span class="dashicons dashicons-external"></span>
								</a>
							</h3>
							<p class="wpo-card-desc"><?php echo esc_html( $plugin['description'] ); ?></p>
						</div>

						<div class="wpo-card-footer">
							<div class="wpo-card-actions">
								<?php if ( 'active' === $status ) : ?>
									<a href="<?php echo esc_url( $plugin['settings_url'] ); ?>" class="button button-secondary wpo-btn-configure">
										<?php esc_html_e( 'Configure', 'wpo-performance-pack' ); ?>
									</a>
								<?php elseif ( 'inactive' === $status ) : ?>
									<button
										type="button"
										class="button button-secondary wpo-action-btn"
										data-action="activate"
										data-slug="<?php echo esc_attr( $slug ); ?>"
									>
										<?php esc_html_e( 'Activate', 'wpo-performance-pack' ); ?>
									</button>
								<?php else : ?>
									<button
										type="button"
										class="button button-primary wpo-action-btn"
										data-action="install"
										data-slug="<?php echo esc_attr( $slug ); ?>"
									>
										<?php esc_html_e( 'Install & Activate', 'wpo-performance-pack' ); ?>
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
