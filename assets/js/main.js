/**
 * KJA theme JS — vanilla, no dependencies, loaded deferred.
 *  1. Mobile menu drawer (bottom "Menu" bar).
 *  2. Sidebar submenu toggles (accessible, keyboard friendly).
 *  3. Live character counters on textareas with data-counter.
 *  4. reCAPTCHA v3 token fetch on form submit (when configured).
 *  5. Move focus to form status notices after redirect.
 */
(function () {
	'use strict';

	/* ---- 1. Mobile drawer ------------------------------------------ */
	var toggle = document.querySelector('[data-menu-toggle]');
	var overlay = document.querySelector('[data-menu-overlay]');
	var sidebar = document.getElementById('kja-sidebar');

	function setMenu(open) {
		document.body.classList.toggle('kja-menu-open', open);
		if (toggle) {
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			var label = toggle.querySelector('.kja-menubar__label');
			if (label) {
				label.textContent = open ? (toggle.dataset.closeLabel || 'Close') : (toggle.dataset.openLabel || 'Menu');
			}
		}
		if (overlay) {
			overlay.hidden = !open;
		}
		if (open && sidebar) {
			var first = sidebar.querySelector('a, button');
			if (first) { first.focus(); }
		}
	}

	if (toggle) {
		toggle.dataset.openLabel = (toggle.querySelector('.kja-menubar__label') || {}).textContent || 'Menu';
		toggle.dataset.closeLabel = 'Close';
		toggle.addEventListener('click', function () {
			setMenu(toggle.getAttribute('aria-expanded') !== 'true');
		});
	}
	if (overlay) {
		overlay.addEventListener('click', function () { setMenu(false); });
	}
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && document.body.classList.contains('kja-menu-open')) {
			setMenu(false);
			if (toggle) { toggle.focus(); }
		}
	});

	/* ---- 2. Submenu toggles ------------------------------------------ */
	document.querySelectorAll('.kja-nav__toggle').forEach(function (btn) {
		var item = btn.closest('.kja-nav__item--parent');
		if (!item) { return; }
		if (item.classList.contains('is-current')) {
			btn.setAttribute('aria-expanded', 'true');
		}
		btn.addEventListener('click', function () {
			var open = btn.getAttribute('aria-expanded') === 'true';
			btn.setAttribute('aria-expanded', open ? 'false' : 'true');
			item.classList.toggle('is-open', !open);
			// `.is-closed` beats the `.is-current` auto-open in CSS, so a
			// user can collapse the section holding the current page.
			item.classList.toggle('is-closed', open);
		});
	});

	/* ---- 3. Character counters ------------------------------------------ */
	document.querySelectorAll('textarea[data-counter]').forEach(function (field) {
		var counter = document.querySelector('[data-counter-for="' + field.id + '"]');
		if (!counter) { return; }
		var max = field.getAttribute('maxlength') || '';
		var update = function () {
			counter.textContent = field.value.length + '/' + max;
		};
		field.addEventListener('input', update);
		update();
	});

	/* ---- 4. reCAPTCHA v3 --------------------------------------------------- */
	document.querySelectorAll('form[data-kja-form]').forEach(function (form) {
		form.addEventListener('submit', function (e) {
			var tokenField = form.querySelector('input[name="kja_recaptcha_token"]');
			if (!tokenField || tokenField.value || typeof grecaptcha === 'undefined') {
				return; // no reCAPTCHA configured, or token already fetched
			}
			e.preventDefault();
			var siteKey = (document.querySelector('script[src*="recaptcha/api.js"]') || {}).src || '';
			siteKey = (siteKey.split('render=')[1] || '').split('&')[0];
			if (!siteKey) { form.submit(); return; }
			grecaptcha.ready(function () {
				grecaptcha.execute(siteKey, { action: 'kja_form' }).then(function (token) {
					tokenField.value = token;
					form.submit();
				}, function () {
					form.submit(); // fail open — server treats missing token per its config
				});
			});
		});
	});

	/* ---- 5. Focus the status notice after redirect ---------------------------- */
	var notice = document.querySelector('.kja-notice');
	if (notice && window.location.search.indexOf('kja_status=') !== -1) {
		notice.focus({ preventScroll: false });
	}
})();
