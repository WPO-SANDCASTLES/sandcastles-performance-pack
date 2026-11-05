/**
 * WPO Performance Pack - Admin JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
	const config = window.wpoPerformancePack || {};
	const noticeContainer = document.getElementById('wpo-notices');
	const progressBar = document.getElementById('wpo-progress-bar');
	const summaryCounter = document.getElementById('wpo-summary-counter');
	const bulkBtn = document.getElementById('wpo-bulk-install');

	/**
	 * Display an inline administrative notice.
	 */
	function showNotice(message, type = 'success') {
		if (!noticeContainer) return;
		const notice = document.createElement('div');
		notice.className = `wpo-notice wpo-notice-${type}`;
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
		const total = document.querySelectorAll('.wpo-card').length;
		const active = document.querySelectorAll('.wpo-card-active').length;
		const missing = document.querySelectorAll('.wpo-card-missing').length;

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
		const card = document.getElementById(`wpo-card-${slug}`);
		if (!slug || !card) return false;

		const originalText = button.textContent;
		button.disabled = true;
		button.textContent = actionType === 'install' ? config.i18n.installing : config.i18n.activating;

		const formData = new FormData();
		formData.append('action', actionType === 'install' ? 'wpo_install_plugin' : 'wpo_activate_plugin');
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
				card.className = card.className.replace(/wpo-card-(missing|inactive)/, 'wpo-card-active');

				const badgeWrap = card.querySelector('.wpo-card-badge-wrap');
				if (badgeWrap) {
					badgeWrap.innerHTML = `
						<span class="wpo-status-badge wpo-status-active">
							<span class="dashicons dashicons-yes-alt"></span>
							${config.i18n.active}
						</span>
					`;
				}

				const actionsWrap = card.querySelector('.wpo-card-actions');
				if (actionsWrap) {
					actionsWrap.innerHTML = `
						<a href="${result.data.settings_url}" class="button button-secondary wpo-btn-configure">
							${config.i18n.configure}
						</a>
					`;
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
		const target = e.target.closest('.wpo-action-btn');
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

			const missingButtons = document.querySelectorAll('.wpo-card-missing .wpo-action-btn');
			for (const btn of missingButtons) {
				await runPluginAction(btn);
			}

			bulkBtn.disabled = false;
			bulkBtn.innerHTML = originalBulkText;
			refreshSummary();
		});
	}
});
