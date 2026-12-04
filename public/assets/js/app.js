/* ============================================================
   FoodHub — front-end interactions (vanilla JS)
   - AJAX add-to-cart + badge updates
   - Quantity steppers
   - Checkout payment toggle
   - Admin confirm dialogs
   - Toast notifications
   ============================================================ */

(function () {
    'use strict';

    var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var toastEl = document.getElementById('toast');
    var toastTimer = null;

    /* --------------------------------- Toast -------------------------------- */

    function showToast(message, type) {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.className = 'toast show toast-' + (type || 'success');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toastEl.className = 'toast';
        }, 2600);
    }

    /* ----------------------------- Cart helpers ----------------------------- */

    function setBadge(count) {
        document.querySelectorAll('[data-cart-count]').forEach(function (el) {
            el.textContent = count;
            el.classList.toggle('empty', count === 0);
            el.classList.add('bump');
            setTimeout(function () { el.classList.remove('bump'); }, 250);
        });
    }

    function post(url, data) {
        var body = new URLSearchParams(data || {});
        body.set('_token', csrfToken);

        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'fetch',
                'X-CSRF-TOKEN': csrfToken
            },
            body: body.toString()
        }).then(function (res) {
            if (res.status === 419) {
                // CSRF token rotated (e.g. after logging into the admin panel):
                // reload so the page picks up the fresh token.
                showToast('Session expired — refreshing…', 'error');
                setTimeout(function () { location.reload(); }, 1200);
                return new Promise(function () {}); // halt the chain
            }
            return res.json();
        });
    }

    /* ------------------------------ Add to cart ----------------------------- */

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-add-to-cart]');
        if (!btn) return;

        var itemId = btn.getAttribute('data-add-to-cart');
        var card = btn.closest('.food-card');
        var qtyInput = card ? card.querySelector('[data-qty-for="' + itemId + '"]') : null;
        var qty = qtyInput ? Math.max(1, parseInt(qtyInput.value, 10) || 1) : 1;

        btn.disabled = true;
        var original = btn.textContent;
        btn.textContent = 'Adding…';

        post(base() + 'cart/add', { item_id: itemId, qty: qty })
            .then(function (res) {
                showToast(res.message, res.ok ? 'success' : 'error');
                if (res.ok) setBadge(res.count);
            })
            .catch(function () { showToast('Something went wrong. Please try again.', 'error'); })
            .finally(function () {
                btn.disabled = false;
                btn.textContent = original;
                if (qtyInput) qtyInput.value = 1;
            });
    });

    function base() {
        // base URL is derived from the stylesheet/js location: <base>/assets/js/app.js
        var script = document.querySelector('script[src*="app.js"]');
        if (!script) return '/';
        return script.src.replace(/assets\/js\/app\.js.*$/, '');
    }

    /* ----------------------------- Qty steppers ------------------------------ */

    document.addEventListener('click', function (e) {
        var minus = e.target.closest('[data-qty-minus]');
        var plus = e.target.closest('[data-qty-plus]');

        if (!minus && !plus) return;

        var stepper = (minus || plus).closest('.qty-stepper');
        var input = stepper ? stepper.querySelector('.qty-input') : null;
        if (!input) return;

        var min = parseInt(input.getAttribute('min'), 10) || 1;
        var max = parseInt(input.getAttribute('max'), 10) || 50;
        var value = parseInt(input.value, 10) || min;
        value = minus ? value - 1 : value + 1;
        input.value = Math.min(max, Math.max(min, value));

        // On the cart page a change auto-submits the line form.
        if (input.name === 'qty' && input.form) {
            input.form.submit();
        }
    });

    /* --------------------------- Checkout payment ---------------------------- */

    function toggleCardFields() {
        var checked = document.querySelector('input[data-payment]:checked');
        var fields = document.getElementById('card-fields');
        if (!fields) return;
        fields.classList.toggle('hidden', !checked || checked.value !== 'card');
    }

    document.addEventListener('change', function (e) {
        if (e.target.matches('input[data-payment]')) toggleCardFields();
    });
    toggleCardFields();

    /* --------------------------- Confirm dialogs ----------------------------- */

    document.addEventListener('submit', function (e) {
        var form = e.target.closest('form[data-confirm]');
        if (form && !window.confirm(form.getAttribute('data-confirm'))) {
            e.preventDefault();
        }
    });
})();
