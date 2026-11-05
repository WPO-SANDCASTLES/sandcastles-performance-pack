/**
 * Sandcastles Performance Pack - Admin JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
	const config = window.sppConfig || {};
	const noticeContainer = document.getElementById('spp-notices');
	const progressBar = document.getElementById('spp-progress-bar');
	const summaryCounter = document.getElementById('spp-summary-counter');
	const bulkBtn = document.getElementById('spp-bulk-install');

	/**
	 * Display an inline administrative notice.
	 */
	function showNotice(message, type = 'success') {
		if (!noticeContainer) return;
		const notice = document.createElement('div');
		notice.className = `spp-notice spp-notice-${type}`;
		notice.innerHTML = `<span class="dashicons dashicons-${type === 'success' ? 'yes' : 'warning'}"></span> ${message}`;
		noticeContainer.appendChild(notice);

		setTimeout(() => {
			notice.style.transition = 'opacity 0.4s ease';
			notice.style.opacity = '0';
			setTimeout(() => notice.remove(), 400);
		}, 5000);
	}

	/**
	 * Update the top progress bar and summary counter.
	 */
	function refreshSummary() {
		const total = document.querySelectorAll('.spp-card').length;
		const active = document.querySelectorAll('.spp-card-active').length;
		const missing = document.querySelectorAll('.spp-card-missing').length;

		if (summaryCounter) {
			summaryCounter.textContent = `${active} of ${total} recommended components active`;
		}

		if (progressBar) {
			const percentage = total > 0 ? Math.round((active / total) * 100) : 0;
			progressBar.style.width = `${percentage}%`;
			progressBar.setAttribute('aria-valuenow', percentage);
		}

		if (bulkBtn && missing === 0) {
			bulkBtn.style.display = 'none';
		}
	}

	/**
	 * Execute single plugin action (install or activate).
	 */
	async function runPluginAction(button) {
		const actionType = button.getAttribute('data-action');
		const slug = button.getAttribute('data-slug');
		const card = document.getElementById(`spp-card-${slug}`);
		if (!slug || !card) return false;

		const originalText = button.textContent;
		button.disabled = true;
		button.textContent = actionType === 'install' ? config.i18n.installing : config.i18n.activating;

		const formData = new FormData();
		formData.append('action', actionType === 'install' ? 'spp_install_plugin' : 'spp_activate_plugin');
		formData.append('slug', slug);
		formData.append('nonce', config.nonce);

		try {
			const response = await fetch(config.ajaxUrl, {
				method: 'POST',
				body: formData,
			});
			const result = await response.json();

			if (result.success) {
				showNotice(result.data.message, 'success');

				// Update Card UI to Active State
				card.className = card.className.replace(/spp-card-(missing|inactive)/, 'spp-card-active');

				const badgeWrap = card.querySelector('.spp-card-badge-wrap');
				if (badgeWrap) {
					badgeWrap.innerHTML = `
						<span class="spp-status-badge spp-status-active">
							<span class="dashicons dashicons-yes-alt"></span>
							${config.i18n.active}
						</span>
					`;
				}

				const actionsWrap = card.querySelector('.spp-card-actions');
				if (actionsWrap) {
					if (result.data.settings_url) {
						actionsWrap.innerHTML = `
							<a href="${result.data.settings_url}" class="button button-secondary spp-btn-configure">
								${config.i18n.configure}
							</a>
						`;
					} else {
						actionsWrap.innerHTML = `
							<span class="spp-zero-config">
								<span class="dashicons dashicons-yes"></span>
								${config.i18n.zeroConfig}
							</span>
						`;
					}
				}

				refreshSummary();
				return true;
			} else {
				showNotice(result.data?.message || config.i18n.installError, 'error');
				button.disabled = false;
				button.textContent = originalText;
				return false;
			}
		} catch (err) {
			showNotice(config.i18n.installError, 'error');
			button.disabled = false;
			button.textContent = originalText;
			return false;
		}
	}

	// Delegate single action buttons
	document.addEventListener('click', function (e) {
		const target = e.target.closest('.spp-action-btn');
		if (target) {
			e.preventDefault();
			runPluginAction(target);
		}
	});

	// Handle Bulk Install
	if (bulkBtn) {
		bulkBtn.addEventListener('click', async function () {
			bulkBtn.disabled = true;
			const originalBulkText = bulkBtn.innerHTML;
			bulkBtn.innerHTML = `<span class="dashicons dashicons-update spin"></span> ${config.i18n.bulkInstalling}`;

			const missingButtons = document.querySelectorAll('.spp-card-missing .spp-action-btn');
			for (const btn of missingButtons) {
				await runPluginAction(btn);
			}

			bulkBtn.disabled = false;
			bulkBtn.innerHTML = originalBulkText;
			refreshSummary();
		});
	}
});
