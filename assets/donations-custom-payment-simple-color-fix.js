/**
 * Color card enhancer: live preview + alpha handling.
 *
 * The card markup is rendered server-side (admin-tab-design.php). This script
 * only wires behaviour: it keeps the swatch preview and the transparency
 * percentage in sync, and appends a hidden "<name>_alpha" input on submit.
 *
 * @package Donations_Custom_Payment
 * @version 7.7.0
 */

document.addEventListener('DOMContentLoaded', function() {
    const colorInputs = document.querySelectorAll('.cpf-color-input');

    if (colorInputs.length === 0) {
        return;
    }

    const form = document.getElementById('cpf-settings-form');

    /**
     * Clamp a value to the 0..1 range.
     */
    function clamp01(value) {
        return Math.max(0, Math.min(1, value));
    }

    /**
     * Return the alpha (0..1) for a color input from its card slider.
     */
    function getAlpha(input) {
        const card = input.closest('.cpf-color-card');
        const slider = card ? card.querySelector('.cpf-alpha-slider') : null;

        if (slider && slider.value !== '') {
            return clamp01(parseFloat(slider.value) / 100);
        }

        const saved = parseFloat(input.getAttribute('data-saved-alpha'));
        return isNaN(saved) ? 1 : clamp01(saved);
    }

    // On submit, add the hidden alpha value for every colour.
    if (form) {
        form.addEventListener('submit', function() {
            colorInputs.forEach(function(input) {
                if (!input.name) {
                    return;
                }
                const alphaInput = document.createElement('input');
                alphaInput.type = 'hidden';
                alphaInput.name = input.name + '_alpha';
                alphaInput.value = getAlpha(input).toString();
                form.appendChild(alphaInput);
            });
        });
    }

    colorInputs.forEach(function(input) {
        const card = input.closest('.cpf-color-card');
        if (!card) {
            return;
        }

        const slider = card.querySelector('.cpf-alpha-slider');
        const valueLabel = card.querySelector('.cpf-alpha-value');
        const fill = card.querySelector('.cpf-color-swatch-fill');

        // Native range inputs flip in RTL (the minimum value sits on the
        // right), so the transparency gradient must flip to match - otherwise
        // a low value looks visually full.
        const isRtl = slider ? getComputedStyle(slider).direction === 'rtl' : false;
        const gradientDir = isRtl ? 'to left' : 'to right';

        // Restore the saved alpha onto the slider
        const savedAlpha = parseFloat(input.getAttribute('data-saved-alpha'));
        if (slider && !isNaN(savedAlpha) && savedAlpha >= 0 && savedAlpha <= 1) {
            slider.value = Math.round(savedAlpha * 100);
        }

        function update() {
            const color = input.value;

            if (!/^#[0-9A-Fa-f]{6}$/.test(color)) {
                return;
            }

            const alpha = slider ? clamp01(parseFloat(slider.value) / 100) : 1;
            const r = parseInt(color.slice(1, 3), 16);
            const g = parseInt(color.slice(3, 5), 16);
            const b = parseInt(color.slice(5, 7), 16);

            if (fill) {
                fill.style.backgroundColor = 'rgba(' + r + ', ' + g + ', ' + b + ', ' + alpha + ')';
            }
            if (valueLabel) {
                valueLabel.textContent = Math.round(alpha * 100) + '%';
            }
            if (slider) {
                slider.style.background = 'linear-gradient(' + gradientDir + ', transparent, ' + color + ')';
            }
        }

        input.addEventListener('input', update);
        input.addEventListener('change', update);
        if (slider) {
            slider.addEventListener('input', update);
        }

        update();
    });
});
