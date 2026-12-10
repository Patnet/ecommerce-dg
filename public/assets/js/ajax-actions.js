/* Cart, wishlist, review and newsletter forms submit over fetch() instead
   of a normal form POST, so these CTAs never reload the page. Each form
   opts in with a js-ajax-* class; everything else keeps submitting normally. */
(function () {
	// The header search modal (#exampleModal) uses a transparent blurred
	// backdrop (see custom.css). That styling must not leak onto other
	// modals (e.g. the WhatsApp inquiry modal), so it's gated behind this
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

	function postForm(form, onDone) {
		fetch(form.getAttribute('action'), {
			method: 'POST',
			body: new FormData(form),
			headers: { 'X-Requested-With': 'XMLHttpRequest' },
		})
			.then(function (response) { return response.json(); })
			.then(onDone)
			.catch(function () { notify('Something went wrong. Please try again.', false); });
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
				notify(data.message, data.success);
				if (data.success) {
					updateCartBadge(data.cartCount);
				}
			});
			return;
		}

		if (form.classList.contains('js-ajax-cart-remove') || form.classList.contains('js-ajax-cart-clear')) {
			e.preventDefault();
			postForm(form, function (data) {
				notify(data.message, data.success);
				if (!data.success) {
					return;
				}
				updateCartBadge(data.cartCount);
				var root = document.getElementById('cart-content-root');
				if (root && typeof data.cartHtml === 'string') {
					root.innerHTML = data.cartHtml;
				}
			});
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
				}
			});
			return;
		}

		if (form.classList.contains('js-ajax-review') || form.classList.contains('js-ajax-newsletter')) {
			e.preventDefault();
			postForm(form, function (data) {
				notify(data.message, data.success);
				if (data.success) {
					form.reset();
				}
			});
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

				if (data.fallbackLink) {
					window.open(data.fallbackLink, '_blank');
				}
			});
		}
	});
})();
