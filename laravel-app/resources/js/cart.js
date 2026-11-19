export function initCart() {
    const drawer = document.getElementById('cartDrawer');
    const drawerPanel = drawer?.querySelector('.cart-drawer-panel');
    const openButton = document.querySelector('[data-cart-drawer-open]');
    const closeButtons = drawer?.querySelectorAll('[data-cart-drawer-close]');

    const updateCartDrawer = (result) => {
        if (!result || !Number.isInteger(result.cart_count) || typeof result.drawer_content !== 'string') {
            throw new Error('Phản hồi giỏ hàng không hợp lệ.');
        }

        document.querySelectorAll('[data-cart-count]').forEach((badge) => {
            badge.textContent = String(result.cart_count);
        });

        const drawerCount = document.querySelector('[data-cart-drawer-count]');
        if (drawerCount) drawerCount.textContent = String(result.cart_count);

        const drawerContent = document.getElementById('cartDrawerContent');
        if (drawerContent) drawerContent.innerHTML = result.drawer_content;
    };

    if (drawer && drawerPanel && openButton) {
        let closeTimeout;

        const closeDrawer = (restoreFocus = true) => {
            drawer.classList.remove('is-open');
            drawer.setAttribute('aria-hidden', 'true');
            openButton.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('cart-drawer-open');
            window.clearTimeout(closeTimeout);
            closeTimeout = window.setTimeout(() => {
                drawer.hidden = true;
                if (restoreFocus) openButton.focus();
            }, 220);
        };

        openButton.addEventListener('click', (event) => {
            event.preventDefault();
            window.clearTimeout(closeTimeout);
            drawer.hidden = false;
            drawer.setAttribute('aria-hidden', 'false');
            openButton.setAttribute('aria-expanded', 'true');
            document.body.classList.add('cart-drawer-open');
            window.requestAnimationFrame(() => drawer.classList.add('is-open'));
            drawerPanel.querySelector('button:not([disabled]), a[href]')?.focus();
        });

        closeButtons?.forEach((button) => {
            button.addEventListener('click', () => closeDrawer());
        });

        drawer.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDrawer();
                return;
            }

            if (event.key !== 'Tab') return;

            const focusableElements = Array.from(drawerPanel.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            ));
            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (!firstElement || !lastElement) {
                event.preventDefault();
            } else if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        });
    }

    document.querySelectorAll('[data-cart-add]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            const button = event.submitter || form.querySelector('[type="submit"]');
            if (!button) return;

            if (form.hasAttribute('data-cart-add-async')) {
                event.preventDefault();
                if (button.disabled) return;

                const feedback = form.querySelector('[data-cart-add-feedback]');
                const originalText = button.textContent;
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                button.textContent = 'Đang thêm…';
                if (feedback) {
                    feedback.textContent = '';
                }

                try {
                    const response = await fetch(form.action, {
                        method: form.method.toUpperCase(),
                        body: new FormData(form),
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    const result = await response.json().catch(() => null);

                    if (!response.ok) {
                        throw new Error(result?.message || 'Không thể thêm sản phẩm vào giỏ hàng.');
                    }

                    updateCartDrawer(result);

                    if (feedback) feedback.textContent = '';
                    button.textContent = originalText;
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                } catch (error) {
                    if (feedback) {
                        feedback.textContent = error instanceof TypeError
                            ? 'Không thể kết nối đến máy chủ. Vui lòng thử lại.'
                            : error instanceof Error ? error.message : 'Không thể thêm sản phẩm vào giỏ hàng.';
                    }
                    button.textContent = originalText;
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                }

                return;
            }

            button.setAttribute('aria-busy', 'true');
            button.textContent = 'Đang xử lý…';
        });
    });

    drawer?.addEventListener('submit', async (event) => {
        const form = event.target.closest('[data-cart-remove-async]');
        if (!form) return;

        event.preventDefault();
        const button = form.querySelector('[type="submit"]');
        if (!button || button.disabled) return;

        const feedback = document.getElementById('cartDrawerFeedback');
        if (feedback) {
            feedback.textContent = '';
            feedback.hidden = true;
        }

        button.disabled = true;
        button.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(form.action, {
                method: form.method.toUpperCase(),
                body: new FormData(form),
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            const result = await response.json().catch(() => null);

            if (!response.ok) {
                throw new Error(result?.message || 'Không thể xóa sản phẩm khỏi giỏ hàng.');
            }

            updateCartDrawer(result);
            drawerPanel.querySelector('.cart-drawer-close')?.focus();
        } catch (error) {
            if (feedback) {
                feedback.textContent = error instanceof TypeError
                    ? 'Không thể kết nối đến máy chủ. Vui lòng thử lại.'
                    : error instanceof Error ? error.message : 'Không thể xóa sản phẩm khỏi giỏ hàng.';
                feedback.hidden = false;
            }
            button.disabled = false;
            button.removeAttribute('aria-busy');
        }
    });

    drawer?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-cart-quantity-change]');
        if (!button || button.disabled) return;

        const form = button.closest('[data-cart-quantity-update]');
        const input = form?.querySelector('[data-cart-quantity-value]');
        if (!form || !input) return;

        const nextQuantity = Number(input.value) + Number(button.dataset.cartQuantityChange);
        const minimum = Number(input.min) || 1;
        const maximum = Number(input.max) || 99;
        if (nextQuantity < minimum || nextQuantity > maximum) return;

        input.value = String(nextQuantity);
        form.requestSubmit();
    });

    drawer?.addEventListener('change', (event) => {
        const input = event.target.closest('[data-cart-quantity-value]');
        if (input) input.form?.requestSubmit();
    });

    drawer?.addEventListener('submit', async (event) => {
        const form = event.target.closest('[data-cart-quantity-update]');
        if (!form) return;

        event.preventDefault();
        const input = form.querySelector('[data-cart-quantity-value]');
        if (!input || input.disabled) return;

        const feedback = document.getElementById('cartDrawerFeedback');
        if (feedback) {
            feedback.textContent = '';
            feedback.hidden = true;
        }

        const formData = new FormData(form);
        input.dataset.previousQuantity ||= input.defaultValue;
        input.disabled = true;
        form.querySelectorAll('button').forEach((quantityButton) => {
            quantityButton.disabled = true;
        });
        input.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(form.action, {
                method: form.method.toUpperCase(),
                body: formData,
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            const result = await response.json().catch(() => null);

            if (!response.ok) {
                const validationMessage = result?.errors?.quantity?.[0];
                throw new Error(validationMessage || result?.message || 'Không thể cập nhật số lượng sản phẩm.');
            }

            updateCartDrawer(result);
        } catch (error) {
            input.disabled = false;
            input.value = input.dataset.previousQuantity;
            form.querySelectorAll('button').forEach((quantityButton) => {
                const change = Number(quantityButton.dataset.cartQuantityChange);
                quantityButton.disabled = change < 0
                    ? Number(input.value) <= Number(input.min)
                    : Number(input.value) >= Number(input.max);
            });
            input.removeAttribute('aria-busy');

            if (feedback) {
                feedback.textContent = error instanceof TypeError
                    ? 'Không thể kết nối đến máy chủ. Vui lòng thử lại.'
                    : error instanceof Error ? error.message : 'Không thể cập nhật số lượng sản phẩm.';
                feedback.hidden = false;
            }
        }
    });

    document.querySelectorAll('[data-cart-quantity]').forEach((input) => {
        input.addEventListener('change', () => input.form?.requestSubmit());
    });
}