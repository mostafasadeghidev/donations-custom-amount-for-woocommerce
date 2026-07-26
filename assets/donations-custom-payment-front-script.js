/**
 * Frontend Scripts for Donations & Custom Payment Plugin
 * 
 * @package Donations_Custom_Payment
 * @version 7.7.0
 * @author Mostafa Sadeghi
 */

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('donations-custom-payment');
    const amountInput = document.getElementById('donations_custom_payment_amount');
    const submitBtn = document.getElementById('cpf-submit-btn');
    const presetBtns = document.querySelectorAll('.cpf-preset-btn');
    
    if (!form || !amountInput || !submitBtn) {
        return;
    }
    
    const btnText = submitBtn.querySelector('.cpf-btn-text');
    const loading = submitBtn.querySelector('.cpf-loading');
    
    /**
     * Format number with commas
     * @param {number} num - Number to format
     * @returns {string} Formatted number
     */
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    
    /**
     * Convert Persian numbers to English
     * @param {string} str - String with Persian numbers
     * @returns {string} String with English numbers
     */
    function convertPersianToEnglish(str) {
        const persianNumbers = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
        const englishNumbers = ['0','1','2','3','4','5','6','7','8','9'];
        for(let i = 0; i < persianNumbers.length; i++) {
            str = str.replace(new RegExp(persianNumbers[i], 'g'), englishNumbers[i]);
        }
        return str;
    }
    
    // Read amount (and optional description) from the URL.
    // Supported formats:
    //   /pay/?amount=55000&desc=Second%20installment  (named parameters)
    //   /pay/?55000                                   (legacy short format)
    const urlParams = new URLSearchParams(window.location.search);
    let amountFromUrl = urlParams.get('amount');

    if (!amountFromUrl) {
        // Legacy format: the amount is a bare key with no value
        for (const [key, value] of urlParams.entries()) {
            if (value === '' && /^[0-9]+$/.test(key)) {
                amountFromUrl = key;
                break;
            }
        }
    }

    if (amountFromUrl) {
        const numericAmount = parseInt(convertPersianToEnglish(amountFromUrl), 10);
        if (!isNaN(numericAmount) && numericAmount > 0) {
            amountInput.value = formatNumber(numericAmount);
        }
    }

    // Pre-fill the "Payment For" field from the desc parameter (if the field is enabled)
    const descFromUrl = urlParams.get('desc');
    const purposeInput = document.getElementById('donations_custom_payment_purpose');

    if (descFromUrl && purposeInput && !purposeInput.value) {
        purposeInput.value = descFromUrl.substring(0, 200);
    }

    // Pre-fill the tracking code from the code parameter. The field is either
    // a visible input or a hidden one, so links work in both cases.
    const codeFromUrl = urlParams.get('code');
    const codeInput = document.getElementById('donations_custom_payment_code');

    if (codeFromUrl && codeInput && !codeInput.value) {
        codeInput.value = codeFromUrl.substring(0, 60);
    }
    
    // Handle preset amount button clicks (mouse + keyboard for accessibility)
    function selectPreset(btn) {
        presetBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const amount = btn.getAttribute('data-amount');
        amountInput.value = formatNumber(amount);
    }

    presetBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            selectPreset(this);
        });
        btn.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                selectPreset(this);
            }
        });
    });
    
    /**
     * Show an inline validation error below the amount field
     * @param {string} message - Error message to display
     */
    function showInlineError(message) {
        let errorEl = form.querySelector('.cpf-inline-error');
        if (!errorEl) {
            errorEl = document.createElement('div');
            errorEl.className = 'cpf-inline-error';
            errorEl.setAttribute('role', 'alert');
            errorEl.setAttribute('aria-live', 'polite');
            amountInput.insertAdjacentElement('afterend', errorEl);
        }
        errorEl.textContent = message;
        amountInput.classList.add('cpf-input-error');
        amountInput.focus();
    }

    /**
     * Clear the inline validation error
     */
    function clearInlineError() {
        const errorEl = form.querySelector('.cpf-inline-error');
        if (errorEl) {
            errorEl.remove();
        }
        amountInput.classList.remove('cpf-input-error');
    }

    // Format amount input
    amountInput.addEventListener('input', function() {
        let value = convertPersianToEnglish(this.value);
        value = value.replace(/[^0-9]/g, '');
        if (value) {
            this.value = formatNumber(value);
        }

        // Clear any validation error while typing
        clearInlineError();

        // Remove active from preset buttons
        presetBtns.forEach(b => b.classList.remove('active'));
    });

    // Handle form submission
    form.addEventListener('submit', function(e) {
        const rawValue = amountInput.value.replace(/,/g, '');
        const numValue = parseInt(rawValue);

        // Get limits from DOM
        const minAmount = parseInt(amountInput.dataset.min, 10) || 1000;
        const maxAmount = parseInt(amountInput.dataset.max, 10) || 10000000;

        if (isNaN(numValue) || numValue < minAmount || numValue > maxAmount) {
            e.preventDefault();
            var message = donationsCustomPaymentStrings.invalidAmount
                .replace('%1$s', formatNumber(minAmount))
                .replace('%2$s', formatNumber(maxAmount))
                .replace('%3$s', donationsCustomPaymentStrings.currencyName);
            showInlineError(message);
            return;
        }

        clearInlineError();

        // Set clean numeric value for submission
        amountInput.value = rawValue;
        
        // Show loading state
        setTimeout(function() {
            if (submitBtn && btnText && loading) {
                submitBtn.disabled = true;
                btnText.style.display = 'none';
                loading.style.display = 'block';
            }
        }, 100);
    });
});
