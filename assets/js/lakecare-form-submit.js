(function () {
	'use strict';
	if (!window.LakeCareFormConfig) return;

	// CARE Media quick-action buttons and the category select share one value.
	document.querySelectorAll('#cmInquiryForm').forEach(function (form) {
		var category = form.querySelector('#cmTopic');
		var actions = document.querySelector('.cm-inquiry-actions');
		if (!category || !actions) return;
		var buttons = actions.querySelectorAll('[data-cm-category]');
		function syncButtons() {
			buttons.forEach(function (button) {
				var selected = button.getAttribute('data-cm-category') === category.value;
				button.classList.toggle('cm-btn-primary', selected);
				button.classList.toggle('cm-btn-secondary', !selected);
				button.setAttribute('aria-pressed', selected ? 'true' : 'false');
			});
		}
		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				category.value = button.getAttribute('data-cm-category');
				category.dispatchEvent(new Event('change', { bubbles: true }));
				category.focus({ preventScroll: true });
			});
		});
		category.addEventListener('change', syncButtons);
		form.addEventListener('reset', function () { window.setTimeout(syncButtons, 0); });
		syncButtons();
	});

	document.querySelectorAll('form[data-lakecare-form]').forEach(function (form) {
		form.addEventListener('submit', function (event) {
			event.preventDefault();
			if (typeof form.reportValidity === 'function' && !form.reportValidity()) return;
			var button = form.querySelector('[type="submit"]');
			var status = form.querySelector('[role="status"]');
			if (!status) {
				status = document.createElement('p');
				status.setAttribute('role', 'status');
				status.setAttribute('aria-live', 'polite');
				form.appendChild(status);
			}
			var originalText = button ? button.textContent : '';
			if (button) { button.disabled = true; button.textContent = 'Sending…'; }
			status.textContent = '';

			var payload = new FormData(form);
			payload.set('action', 'lakecare_form_submit');
			payload.set('nonce', LakeCareFormConfig.nonce);
			payload.set('form_key', form.getAttribute('data-lakecare-form') || LakeCareFormConfig.formKey);

			window.fetch(LakeCareFormConfig.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: payload })
				.then(function (response) { return response.json().then(function (data) { return { ok: response.ok, data: data }; }); })
				.then(function (result) {
					var message = result.data && result.data.data && result.data.data.message;
					if (!result.ok || !result.data.success) throw new Error(message || 'We could not send your inquiry. Please try again.');
					form.reset();
					status.textContent = message || LakeCareFormConfig.successMessage || 'Thank you. Your inquiry has been received.';
				})
				.catch(function (error) { status.textContent = error.message || 'We could not send your inquiry. Please try again.'; })
				.finally(function () {
					if (button) { button.disabled = false; button.textContent = originalText; }
				});
		});
	});
})();
