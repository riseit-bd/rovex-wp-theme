jQuery(function ($) {
    'use strict';

    // Product Quick View
    $(document).on('click', '.quick-view-button', function (e) {
        e.preventDefault();
        var product_id = $(this).data('product_id');
        $.ajax({
            url: woocommerce_params.ajax_url,
            data: {
                action: 'rovex_quick_view',
                product_id: product_id,
                nonce: woocommerce_params.nonce
            },
            success: function (response) {
                $('#rovex-quick-view-content').html(response);
                $('#rovex-quick-view-modal').css('display', 'block');
            }
        });
    });

    // Close the modal
    $(document).on('click', '#rovex-quick-view-modal .close', function () {
        $('#rovex-quick-view-modal').css('display', 'none');
    });

    // AJAX Search
    var searchTimeout;
    $('.site-search .search-field').on('keyup', function () {
        var search_term = $(this).val();
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function () {
            $.ajax({
                url: woocommerce_params.ajax_url,
                data: {
                    action: 'rovex_ajax_search',
                    search_term: search_term,
                    nonce: woocommerce_params.nonce
                },
                success: function (response) {
                    $('.site-search .search-results').html(response);
                }
            });
        }, 500);
    });
});
