/**
 * Admin panel scripts for Custom Payment Form
 * 
 * @package Donations_Custom_Payment
 * @version 7.7.0
 */

document.addEventListener('DOMContentLoaded', function() {
    const tabLinks = document.querySelectorAll('.cpf-tab-link');
    const tabContents = document.querySelectorAll('.cpf-tab-content');

    // ------------------------------------------------------------------
    // Settings page tabs (the reports page has no tabs - the code below
    // must NOT stop the rest of this script from running there)
    // ------------------------------------------------------------------
    if (tabLinks.length > 0 && tabContents.length > 0) {

        const switchTab = function(targetTab) {
            // Remember the active tab so a settings save (page reload) returns here
            try {
                window.sessionStorage.setItem('cpfActiveTab', targetTab);
            } catch (e) {}

            // Hide all tabs
            tabContents.forEach(content => {
                content.classList.remove('active');
                content.style.display = 'none';
                content.style.visibility = 'hidden';
                content.style.opacity = '0';
                content.style.position = 'absolute';
            });

            // Remove active class from all links
            tabLinks.forEach(link => {
                link.classList.remove('active');
                link.style.backgroundColor = '#f1f1f1';
                link.style.color = '#333';
            });

            // Activate target tab
            const targetElement = document.getElementById('tab-' + targetTab);
            const targetLink = document.querySelector(`[data-tab="${targetTab}"]`);

            if (targetElement && targetLink) {
                targetElement.classList.add('active');
                targetElement.style.display = 'block';
                targetElement.style.visibility = 'visible';
                targetElement.style.opacity = '1';
                targetElement.style.position = 'static';

                targetLink.classList.add('active');
                targetLink.style.backgroundColor = '#0073aa';
                targetLink.style.color = '#fff';
            }

            // The Guide tab is documentation only - hide the Save button there
            const saveWrap = document.querySelector('.cpf-save-wrap');
            if (saveWrap) {
                saveWrap.style.display = (targetTab === 'help') ? 'none' : '';
            }
        };

        // Add event listener to tabs
        tabLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetTab = this.getAttribute('data-tab');
                switchTab(targetTab);
            });
        });

        // Choose the initial tab: URL ?tab= first, then the last tab the user
        // was on (kept across a settings save), otherwise the first tab.
        const urlParams = new URLSearchParams(window.location.search);
        let initialTab = urlParams.get('tab');

        if (!initialTab) {
            try {
                initialTab = window.sessionStorage.getItem('cpfActiveTab');
            } catch (e) {}
        }

        if (!initialTab || !document.getElementById('tab-' + initialTab) || !document.querySelector(`[data-tab="${initialTab}"]`)) {
            initialTab = tabLinks[0].getAttribute('data-tab');
        }

        switchTab(initialTab);
    }
    
    // ------------------------------------------------------------------
    // Reports: custom date range toggle
    // ------------------------------------------------------------------
    const dateFilterSelect = document.getElementById('cpf-date-filter');
    const customRangeWrap = document.getElementById('cpf-custom-range');

    if (dateFilterSelect && customRangeWrap) {
        const toggleCustomRange = function() {
            customRangeWrap.style.display = dateFilterSelect.value === 'custom' ? '' : 'none';
        };
        dateFilterSelect.addEventListener('change', toggleCustomRange);
        toggleCustomRange();
    }

    // ------------------------------------------------------------------
    // Reports: live search (debounced AJAX, re-renders the results box)
    // ------------------------------------------------------------------
    const liveSearchInput = document.getElementById('cpf-search');
    const resultsBox = document.getElementById('cpf-orders-results');

    if (liveSearchInput && resultsBox &&
        typeof donationsCustomPaymentAdminStrings !== 'undefined' &&
        donationsCustomPaymentAdminStrings.ajaxUrl &&
        donationsCustomPaymentAdminStrings.liveSearchNonce) {

        let liveSearchTimer = null;
        let liveSearchController = null;

        const runLiveSearch = function() {
            const body = new FormData();
            body.append('action', 'donations_custom_payment_reports_search');
            body.append('nonce', donationsCustomPaymentAdminStrings.liveSearchNonce);
            body.append('search', liveSearchInput.value);

            if (dateFilterSelect) {
                body.append('date_filter', dateFilterSelect.value);
            }

            const dateFrom = document.getElementById('cpf-date-from');
            const dateTo = document.getElementById('cpf-date-to');

            if (dateFrom && dateFrom.value) {
                body.append('date_from', dateFrom.value);
            }
            if (dateTo && dateTo.value) {
                body.append('date_to', dateTo.value);
            }

            // Abort a still-running previous request
            if (liveSearchController) {
                liveSearchController.abort();
            }
            liveSearchController = new AbortController();

            resultsBox.classList.add('cpf-loading-results');

            fetch(donationsCustomPaymentAdminStrings.ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                body: body,
                signal: liveSearchController.signal
            })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data && data.success && data.data && typeof data.data.html === 'string') {
                        resultsBox.innerHTML = data.data.html;
                    }
                    resultsBox.classList.remove('cpf-loading-results');
                })
                .catch(function(err) {
                    // Aborted requests keep the loading state for the newer one
                    if (!err || err.name !== 'AbortError') {
                        resultsBox.classList.remove('cpf-loading-results');
                    }
                });
        };

        const scheduleLiveSearch = function() {
            clearTimeout(liveSearchTimer);
            liveSearchTimer = setTimeout(runLiveSearch, 350);
        };

        liveSearchInput.addEventListener('input', scheduleLiveSearch);

        // Changing the date filters also refreshes the results instantly
        if (dateFilterSelect) {
            dateFilterSelect.addEventListener('change', scheduleLiveSearch);
        }
        ['cpf-date-from', 'cpf-date-to'].forEach(function(id) {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('change', scheduleLiveSearch);
            }
        });
    }

    // Product image selection
    const selectImageBtn = document.getElementById('donations_custom_payment_select_image');
    const removeImageBtn = document.getElementById('donations_custom_payment_remove_image');
    const imagePreview = document.getElementById('donations_custom_payment_product_image_preview');
    const imageIdInput = document.getElementById('donations_custom_payment_product_image_id');
    
    if (selectImageBtn) {
        selectImageBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Check if wp.media exists
            if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
                console.error('WordPress Media Library is not available');
                return;
            }
            
            // Create media frame
            const frame = wp.media({
                title: 'Select Product Image',
                button: {
                    text: 'Select'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });
            
            frame.on('select', function() {
                const attachment = frame.state().get('selection').first().toJSON();
                
                // Validate attachment data
                if (!attachment || !attachment.id || !attachment.url) {
                    console.error('Invalid attachment data');
                    return;
                }
                
                // Sanitize URL and create image element safely
                const img = document.createElement('img');
                img.style.maxWidth = '100%';
                img.style.maxHeight = '100%';
                img.style.objectFit = 'cover';
                
                // Use thumbnail if available, otherwise use full URL
                if (attachment.sizes && attachment.sizes.thumbnail && attachment.sizes.thumbnail.url) {
                    img.src = attachment.sizes.thumbnail.url;
                } else {
                    img.src = attachment.url;
                }
                
                // Clear preview and add new image
                imagePreview.innerHTML = '';
                imagePreview.appendChild(img);
                
                // Update input with validated ID
                imageIdInput.value = parseInt(attachment.id, 10) || '';
                
                // Show remove button
                if (removeImageBtn) {
                    removeImageBtn.style.display = 'inline-block';
                }
            });
            
            frame.open();
        });
    }
    
    // Remove product image
    if (removeImageBtn) {
        removeImageBtn.addEventListener('click', function(e) {
            e.preventDefault();

            // Create safe "No Image" element (uses localized string when available)
            const noImageSpan = document.createElement('span');
            noImageSpan.className = 'cpf-image-placeholder';
            noImageSpan.textContent = (typeof donationsCustomPaymentAdminStrings !== 'undefined' && donationsCustomPaymentAdminStrings.noImage)
                ? donationsCustomPaymentAdminStrings.noImage
                : 'No Image';
            
            // Clear preview safely
            imagePreview.innerHTML = '';
            imagePreview.appendChild(noImageSpan);
            
            // Clear input
            if (imageIdInput) {
                imageIdInput.value = '';
            }
            
            // Hide remove button
            this.style.display = 'none';
        });
    }
    

});