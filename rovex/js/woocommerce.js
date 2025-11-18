document.addEventListener('DOMContentLoaded', function() {
    // Product quick view
    document.querySelectorAll('.product .quick-view-button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const productId = this.dataset.productId;

            // Create a modal
            const modal = document.createElement('div');
            modal.classList.add('quick-view-modal');
            modal.innerHTML = '<div class="quick-view-modal-content"><div class="loader"></div></div>';
            document.body.appendChild(modal);

            // Create a new FormData object
            let formData = new FormData();
            formData.append('action', 'rovex_quick_view');
            formData.append('product_id', productId);

            // AJAX request to get the product data
            fetch(woocommerce_params.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(html => {
                // Populate the modal with the product data
                modal.querySelector('.quick-view-modal-content').innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
            });

            // Close the modal
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.remove();
                }
            });
        });
    });

    // AJAX product search
    const searchForm = document.querySelector('.site-search .search-form');
    const searchField = searchForm.querySelector('.search-field');
    const searchResults = document.querySelector('.site-search .search-results');

    searchField.addEventListener('keyup', function() {
        const searchTerm = this.value;

        if (searchTerm.length < 3) {
            searchResults.innerHTML = '';
            return;
        }

        let formData = new FormData();
        formData.append('action', 'rovex_ajax_search');
        formData.append('search_term', searchTerm);

        fetch(woocommerce_params.ajax_url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(html => {
            searchResults.innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });

    // AJAX product filters
    const shopSidebar = document.querySelector('.widget-area');

    if (shopSidebar) {
        shopSidebar.addEventListener('change', function(e) {
            const target = e.target;

            if (target.matches('.woocommerce-widget-layered-nav-dropdown') || target.matches('input[type="checkbox"]')) {
                e.preventDefault();
                ajax_filter_products();
            }
        });

        shopSidebar.addEventListener('slidestop', function(e, ui) {
            ajax_filter_products();
        });
    }

    function ajax_filter_products() {
        const form = document.querySelector('.woocommerce-ordering');
        const formData = new FormData(form);

        formData.append('action', 'rovex_ajax_filter');

        document.querySelectorAll('.widget-area input[type="checkbox"]:checked, .widget-area select').forEach(input => {
            formData.append(input.name, input.value);
        });

        fetch(woocommerce_params.ajax_url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(html => {
            document.querySelector('.products').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Variation swatches
    document.querySelectorAll('.variation-swatches .swatch').forEach(swatch => {
        swatch.addEventListener('click', function() {
            const value = this.dataset.value;
            const select = this.closest('.value').querySelector('select');

            select.value = value;
            select.dispatchEvent(new Event('change'));

            this.closest('.variation-swatches').querySelectorAll('.swatch').forEach(s => s.classList.remove('selected'));
            this.classList.add('selected');
        });
    });

    // Advanced cart drawer
    const cart = document.querySelector('.site-cart');
    const cartDrawer = cart.querySelector('.cart-drawer');
    const cartContents = cart.querySelector('.cart-contents');

    cartContents.addEventListener('click', function(e) {
        e.preventDefault();
        cartDrawer.classList.toggle('is-open');
    });

    document.addEventListener('click', function(e) {
        if (!cart.contains(e.target)) {
            cartDrawer.classList.remove('is-open');
        }
    });

    document.body.addEventListener('added_to_cart', function() {
        cartDrawer.classList.add('is-open');
    });
});
