(function () {
    'use strict';

    const ERROR_ICON_SVG = '<svg class="nv-field-error-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" /></svg>';

    function toSafeId(name) {
        return 'nv-err-' + String(name || 'field').replace(/[^a-zA-Z0-9_-]+/g, '-');
    }

    function getValidationMessage(el) {
        if (el.dataset.customError) {
            return el.dataset.customError;
        }
        const v = el.validity;
        if (!v) return 'Please enter a valid value.';

        const tag = el.tagName.toLowerCase();
        const type = (el.getAttribute('type') || '').toLowerCase();

        if (v.valueMissing) {
            if (tag === 'select') return 'Please select an option from the list.';
            if (type === 'checkbox' || type === 'radio') return 'Please select this required option.';
            if (type === 'file') return 'Please choose a file.';
            return 'This field is required.';
        }
        if (v.typeMismatch) {
            if (type === 'email') return 'Please enter a valid email address.';
            if (type === 'url') return 'Please enter a valid URL starting with http:// or https://.';
            return 'Please enter a valid value.';
        }
        if (v.tooShort) {
            return `Please enter at least ${el.getAttribute('minlength')} characters.`;
        }
        if (v.tooLong) {
            return `Please enter no more than ${el.getAttribute('maxlength')} characters.`;
        }
        if (v.rangeUnderflow) {
            return `Value must be at least ${el.getAttribute('min')}.`;
        }
        if (v.rangeOverflow) {
            return `Value must be no more than ${el.getAttribute('max')}.`;
        }
        if (v.stepMismatch) {
            return 'Please enter a valid numeric value.';
        }
        if (v.patternMismatch) {
            return el.getAttribute('title') || 'Please match the requested format.';
        }
        return el.validationMessage || 'Please check this field.';
    }

    function getAnchorElement(el) {
        if (el.classList.contains('select2-hidden-accessible') && el.nextElementSibling && el.nextElementSibling.classList.contains('select2')) {
            return el.nextElementSibling;
        }
        if (el.type === 'hidden') {
            return el.parentElement || el;
        }
        return el;
    }

    function isCheckableOrHiddenForValidation(el) {
        if (el.disabled) return false;
        const type = (el.getAttribute('type') || '').toLowerCase();
        if (type === 'hidden' || type === 'submit' || type === 'button' || type === 'reset') {
            return false;
        }
        // Check visibility (skip elements inside hidden tabs/formats unless TinyMCE source textarea with required)
        if (el.offsetParent === null && !el.classList.contains('tinymce-required')) {
            return false;
        }
        return true;
    }

    function clearFieldError(el) {
        if (!el) return;
        el.classList.remove('nv-input-invalid');
        el.removeAttribute('aria-invalid');
        const anchor = getAnchorElement(el);
        if (anchor && anchor !== el) {
            anchor.classList.remove('nv-input-invalid');
        }
        const errId = el.dataset.nvErrorId;
        if (errId) {
            const errNode = document.getElementById(errId);
            if (errNode) errNode.remove();
            if (el.getAttribute('aria-describedby') === errId) {
                el.removeAttribute('aria-describedby');
            }
            delete el.dataset.nvErrorId;
        } else if (anchor && anchor.previousElementSibling && anchor.previousElementSibling.classList.contains('nv-field-error')) {
            anchor.previousElementSibling.remove();
        }
    }

    function showFieldError(el, message, isServer) {
        if (!el || !message) return;
        clearFieldError(el);

        const anchor = getAnchorElement(el);
        const errId = toSafeId((el.getAttribute('name') || el.id || 'field') + '-' + Math.random().toString(36).slice(2, 6));
        const errDiv = document.createElement('div');
        errDiv.id = errId;
        errDiv.className = 'nv-field-error';
        errDiv.setAttribute('role', 'alert');
        if (isServer) {
            errDiv.setAttribute('data-server-error', '1');
        } else {
            errDiv.setAttribute('data-client-error', '1');
        }
        errDiv.innerHTML = ERROR_ICON_SVG + '<span></span>';
        errDiv.querySelector('span').textContent = message;

        if (anchor && anchor.parentNode) {
            anchor.parentNode.insertBefore(errDiv, anchor);
        }

        el.classList.add('nv-input-invalid');
        el.setAttribute('aria-invalid', 'true');
        el.setAttribute('aria-describedby', errId);
        el.dataset.nvErrorId = errId;

        if (anchor && anchor !== el) {
            anchor.classList.add('nv-input-invalid');
        }
    }

    function clearFormErrors(form) {
        if (!form) return;
        form.querySelectorAll('.nv-field-error[data-client-error], .nv-field-error[data-ajax-error]').forEach((node) => node.remove());
        form.querySelectorAll('.nv-input-invalid').forEach((el) => {
            el.classList.remove('nv-input-invalid');
            el.removeAttribute('aria-invalid');
            delete el.dataset.nvErrorId;
        });
    }

    function validateForm(form) {
        if (!form) return true;
        if (typeof window.tinymce !== 'undefined' && window.tinymce && typeof window.tinymce.triggerSave === 'function') {
            try { window.tinymce.triggerSave(); } catch (_) {}
        }

        clearFormErrors(form);
        const fields = Array.from(form.querySelectorAll('input, select, textarea'));
        let firstInvalid = null;

        for (const el of fields) {
            if (!isCheckableOrHiddenForValidation(el)) continue;

            // Radio group: only validate once per name
            if ((el.type || '').toLowerCase() === 'radio' && el.name) {
                const group = form.querySelectorAll(`input[type="radio"][name="${CSS.escape(el.name)}"]`);
                if (group.length > 1 && group[0] !== el) continue;
            }

            if (typeof el.checkValidity === 'function' && !el.checkValidity()) {
                const msg = getValidationMessage(el);
                showFieldError(el, msg, false);
                if (!firstInvalid) firstInvalid = el;
            }
        }

        if (firstInvalid) {
            const anchor = getAnchorElement(firstInvalid);
            try {
                (anchor || firstInvalid).scrollIntoView({ behavior: 'smooth', block: 'center' });
            } catch (_) {}
            try {
                firstInvalid.focus({ preventScroll: true });
            } catch (_) {}
            return false;
        }
        return true;
    }

    function findFieldByErrorKey(form, key) {
        if (!form || !key) return null;
        // Exact name match
        let el = form.querySelector(`[name="${CSS.escape(key)}"]`);
        if (el) return el;

        // Dot notation e.g. gallery_titles.0 -> gallery_titles[] index 0
        if (key.includes('.')) {
            const parts = key.split('.');
            const base = parts[0];
            const idx = parseInt(parts[1], 10);
            const list = form.querySelectorAll(`[name="${CSS.escape(base + '[]')}"]`);
            if (!Number.isNaN(idx) && list[idx]) {
                return list[idx];
            }
            const bracketName = base + parts.slice(1).map((p) => `[${p}]`).join('');
            el = form.querySelector(`[name="${CSS.escape(bracketName)}"]`);
            if (el) return el;
        }
        return null;
    }

    function applyServerErrors(form, errorsObj) {
        if (!form || !errorsObj || typeof errorsObj !== 'object') return null;
        clearFormErrors(form);
        let firstInvalid = null;
        Object.keys(errorsObj).forEach((key) => {
            const msgs = errorsObj[key];
            const msg = Array.isArray(msgs) ? msgs[0] : String(msgs || '');
            if (!msg) return;
            const field = findFieldByErrorKey(form, key);
            if (field) {
                showFieldError(field, msg, false);
                const errNode = field.dataset.nvErrorId ? document.getElementById(field.dataset.nvErrorId) : null;
                if (errNode) {
                    errNode.removeAttribute('data-client-error');
                    errNode.setAttribute('data-ajax-error', '1');
                }
                if (!firstInvalid) firstInvalid = field;
            }
        });
        if (firstInvalid) {
            try { firstInvalid.focus(); } catch (_) {}
        }
        return firstInvalid;
    }

    function attachForm(form) {
        if (!form || form.dataset.nvValidationBound === '1' || form.hasAttribute('data-native-validation')) return;
        form.dataset.nvValidationBound = '1';
        form.setAttribute('novalidate', 'novalidate');
    }

    function highlightServerErrors() {
        const serverErrs = document.querySelectorAll('.nv-field-error[data-server-error]');
        let firstField = null;

        serverErrs.forEach((errEl) => {
            const fieldName = errEl.getAttribute('data-error-for');
            const form = errEl.closest('form');
            let target = null;
            if (form && fieldName) {
                target = findFieldByErrorKey(form, fieldName);
            }
            if (!target) {
                let next = errEl.nextElementSibling;
                while (next && !['INPUT', 'SELECT', 'TEXTAREA'].includes(next.tagName)) {
                    next = next.querySelector ? next.querySelector('input, select, textarea') : null;
                    if (next) break;
                    next = null;
                }
                target = next;
            }
            if (target) {
                target.classList.add('nv-input-invalid');
                target.setAttribute('aria-invalid', 'true');
                if (errEl.id) target.setAttribute('aria-describedby', errEl.id);
                target.dataset.nvErrorId = errEl.id || '';
                if (!firstField) firstField = target;
            }
        });

        if (firstField) {
            try {
                firstField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstField.focus({ preventScroll: true });
            } catch (_) {}
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('form').forEach(attachForm);
        highlightServerErrors();

        if (typeof MutationObserver !== 'undefined') {
            const obs = new MutationObserver((mutations) => {
                mutations.forEach((m) => {
                    m.addedNodes.forEach((node) => {
                        if (node.nodeType !== 1) return;
                        if (node.tagName === 'FORM') attachForm(node);
                        else if (node.querySelectorAll) node.querySelectorAll('form').forEach(attachForm);
                    });
                });
            });
            obs.observe(document.body, { childList: true, subtree: true });
        }
    });

    // Capture-phase submit validation so it runs BEFORE inline onsubmit handlers and double-submit guards
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form || form.tagName !== 'FORM') return;
        if (form.hasAttribute('data-native-validation') || form.hasAttribute('data-skip-inline-validation')) return;
        if ((form.method || 'get').toLowerCase() === 'get' && !form.querySelector('[required]')) return;

        if (!validateForm(form)) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    }, true);

    // Clear error immediately as user types or changes selection
    const clearOnInteract = (e) => {
        const el = e.target;
        if (!el || !['INPUT', 'SELECT', 'TEXTAREA'].includes(el.tagName)) return;
        if (el.classList.contains('nv-input-invalid')) {
            clearFieldError(el);
        }
    };
    document.addEventListener('input', clearOnInteract, true);
    document.addEventListener('change', clearOnInteract, true);

    window.NvFormValidation = {
        validateForm,
        applyServerErrors,
        clearFormErrors,
        showFieldError,
        clearFieldError,
    };
})();
