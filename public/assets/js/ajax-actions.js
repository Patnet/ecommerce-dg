/* Cart, wishlist, review and newsletter forms submit over fetch() instead
   of a normal form POST, so these CTAs never reload the page. Each form
   opts in with a js-ajax-* class; everything else keeps submitting normally. */
(function () {
	// The header search modal (#exampleModal) uses a transparent blurred
	// backdrop (see custom.css). That styling must not leak onto other
	// modals (e.g. the WhatsApp share modal), so it's gated behind this
	// body class instead of applying to every .modal-backdrop.
	document.addEventListener('show.bs.modal', function (e) {
		if (e.target.id === 'exampleModal') {
			document.body.classList.add('search-modal-open');
		}
	});
	document.addEventListener('hidden.bs.modal', function (e) {
		if (e.target.id === 'exampleModal') {
			document.body.classList.remove('search-modal-open');
		}
	});

	function notify(message, success) {
		if (window.showToast && message) {
			window.showToast(message, success ? 'success' : 'error');
		}
	}

	function postForm(form, onDone, submitter, onError) {
		var button = submitter || form.querySelector('button[type="submit"]');
		if (window.ctaPending?.has(button)) return Promise.resolve();
		var stop = window.ctaPending?.start(button);
		var body = new FormData(form);
		if (submitter?.name) {
			body.append(submitter.name, submitter.value);
		}
		return fetch(form.getAttribute('action'), {
			method: 'POST',
			body: body,
			headers: { 'X-Requested-With': 'XMLHttpRequest' },
		})
			.then(function (response) { return response.json(); })
			.then(onDone)
			.catch(onError || function () { notify('Something went wrong. Please try again.', false); })
			.finally(function () { stop?.(); });
	}

	function setBadge(linkSelector, badgeClass, count) {
		var link = document.querySelector(linkSelector);
		if (!link) {
			return;
		}
		var badge = link.querySelector('.' + badgeClass);
		if (count > 0) {
			if (!badge) {
				badge = document.createElement('span');
				badge.className = 'header-action-count ' + badgeClass;
				link.appendChild(badge);
			}
			badge.textContent = count;
		} else if (badge) {
			badge.remove();
		}
	}

	function updateCartBadge(count) {
		setBadge('.js-cart-badge-link', 'js-cart-badge', count);
	}

	function updateWishlistBadge(count) {
		setBadge('.js-wishlist-badge-link', 'js-wishlist-badge', count);
	}

	document.addEventListener('submit', function (e) {
		var form = e.target;

		if (form.classList.contains('js-ajax-cart-add')) {
			e.preventDefault();
			postForm(form, function (data) {
				if (data.success) {
					updateCartBadge(data.cartCount);
					if (data.comparisonItem && !form.dispatchEvent(new CustomEvent('compare:cart-added', {
						bubbles: true,
						cancelable: true,
						detail: data.comparisonItem
					}))) {
						return;
					}
				}
				notify(data.message, data.success);
			}, e.submitter);
			return;
		}

		if (form.matches('.js-ajax-cart-quantity, .js-ajax-cart-remove, .js-ajax-cart-clear')) {
			e.preventDefault();
			var root = document.getElementById('cart-content-root');
			if (!root || root.getAttribute('aria-busy') === 'true') {
				return;
			}

			var itemId = form.elements.item_id?.value;
			var direction = e.submitter?.name === 'change' ? e.submitter.value : null;
			var buttons = [...root.querySelectorAll('button[type="submit"]:enabled')];
			root.setAttribute('aria-busy', 'true');
			postForm(form, function (data) {
				notify(data.message, data.success);
				if (typeof data.cartHtml !== 'string') {
					return;
				}

				updateCartBadge(data.cartCount);
				root.innerHTML = data.cartHtml;
				if (direction) {
					var row = root.querySelector('[data-cart-item="' + CSS.escape(itemId) + '"]');
					var quantityButton = row?.querySelector('[value="' + direction + '"]:enabled')
						|| row?.querySelector('.cart-quantity-form button:enabled');
					(quantityButton || root).focus({ preventScroll: true });
				} else {
					(root.querySelector('.cart-line-remove button') || root).focus({ preventScroll: true });
				}
			}, e.submitter).finally(function () {
				root.removeAttribute('aria-busy');
				buttons.forEach(function (button) { button.disabled = false; });
			});
			buttons.forEach(function (button) { button.disabled = true; });
			return;
		}

		if (form.classList.contains('js-ajax-wishlist')) {
			e.preventDefault();
			postForm(form, function (data) {
				if (data.requiresAuth) {
					window.location.href = data.redirectUrl;
					return;
				}

				notify(data.message, data.success);
				if (!data.success) {
					return;
				}

				updateWishlistBadge(data.wishlistCount);

				if (form.classList.contains('js-ajax-wishlist-remove-row')) {
					var row = form.closest('.wishlist-item');
					if (row) {
						row.remove();
					}
					return;
				}

				var button = form.querySelector('button[type="submit"]');
				if (button) {
					button.classList.toggle('active', !!data.wishlisted);
				if (button.hasAttribute('aria-pressed')) {
					button.setAttribute('aria-pressed', String(!!data.wishlisted));
				}
				}
			}, e.submitter);
			return;
		}

		if (form.classList.contains('js-ajax-review') || form.classList.contains('js-ajax-newsletter')) {
            e.preventDefault();
            var status = form.querySelector('[data-newsletter-status]');
            function showResult(message, success) {
                if (!status) {
                    notify(message, success);
                    return;
                }
                status.dataset.success = String(!!success);
                status.hidden = false;
                status.textContent = message;
            }
            postForm(form, function (data) {
                showResult(data.message, data.success);
                if (data.success) {
                    form.reset();
                }
            }, e.submitter, status ? function () { showResult(status.dataset.error, false); } : null);
            return;
        }

		if (form.classList.contains('js-ajax-whatsapp')) {
			e.preventDefault();
			postForm(form, function (data) {
				notify(data.message, data.success);
				if (!data.success) {
					return;
				}

				var modalEl = form.closest('.modal');
				if (modalEl && window.bootstrap) {
					var modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
					modal.hide();
				}
				form.reset();
			}, e.submitter, function () { notify(form.dataset.error, false); });
		}
	});
})();
