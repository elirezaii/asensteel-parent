var $ = jQuery;
$(document).ready(function () {
    if ($('.product_pricing_main').length) {

        $('.change-price-link').each(function (index, element) {
            // element == this
            $(this).click(function (e) {
                e.preventDefault();
                let inputElem = $(this).parents('td').find('input');
                let inputValue = inputElem.val();
                let productID = $(this).data('product-id');
                let ajaxUrl = theme_data.ajax_url;

                let data = {
                    "action": 'update_single_product_price',
                    'product_id': productID,
                    'new_price': inputValue
                }

                jQuery.ajax(ajaxUrl, {
                    dataType: 'json', // type of response data
                    data,
                    method: "POST",
                    success: function (data, status, xhr) {   // success callback function
                        let result = data.data;
                        if (result) {
                            $.map(result, function (elementOrValue, indexOrKey) {
                                let price = elementOrValue.price;
                                let product_id = elementOrValue.product_id;
                                let input = $(`input[value='${product_id}']`)
                                let tr = input.parents("tr")
                                tr.find(".price.column-price").text(price)
                            });
                            $(".change_price.column-change_price input").val("")
                        }
                    },
                    error: function (jqXhr, textStatus, errorMessage) { // error callback 
                        console.log(jqXhr, textStatus, errorMessage);
                    }
                })
            });
        });


        $('.bulkactions .action').click(function (e) {
            e.preventDefault();
            let selected = $('#bulk-action-selector-top').val();
            if (selected == -1) {
                alert('لطفا یک مورد را انتخاب کنید')
            }
            switch (selected) {
                case 'change_price':
                    change_multi_price_product()
                    break;
                default:
                    break;
            }

        });
    }


    $(".SelectFilterProductPricing").select2();


    $(".form_import_xlsx .fileToUpload").change(function () {
        $(this).parents("form").submit();
    });
});

function change_multi_price_product() {
    let products = [];
    $.each($('.ahanup_product_pricing_cb'), function (index, elem) {
        if ($(elem).prop('checked')) {
            let productPrice = $(elem).parents('tr').find('td.change_price input').val();
            let productID = $(elem).val();
            products.push({
                "product_id": productID,
                "new_price": productPrice
            })
        }
    });

    let data = {
        "action": 'update_multi_product_price',
        products
    }

    jQuery.ajax(theme_data.ajax_url, {
        dataType: 'json', // type of response data
        data,
        method: "POST",
        success: function (data, status, xhr) {   // success callback function
            let result = data.data
            if (result) {
                $.map(result, function (elementOrValue, indexOrKey) {
                    let price = elementOrValue.price;
                    let product_id = elementOrValue.product_id;
                    let input = $(`input[value='${product_id}']`)
                    let tr = input.parents("tr")
                    tr.find(".price.column-price").text(price)
                });
            }
            $(".change_price.column-change_price input").val("")
        },
        error: function (jqXhr, textStatus, errorMessage) { // error callback 
            console.log(jqXhr, textStatus, errorMessage);
        }
    })

}


