<?php
add_action('wp_ajax_update_single_product_price', 'update_single_product_price');

function update_single_product_price() {

    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : null;
    $price = isset($_POST['new_price']) ? $_POST['new_price'] : null;
    $data = [];

    if ($product_id and $price) {
        $result = insert_product_price($product_id, get_current_user_id(), $price);
        if ($result) {
            $status = true;
            $message = "قیمت محصول با موفقیت ثبت شد.";
            $data[] = [
                "price" => number_format($price),
                "product_id" => $product_id
            ];
        } else {
            $status = false;
            $message = "خطایی در بروزرسانی قیمت کالا رخ داد ";
            $data = null;
        }
    } else {
        $status = false;
        $message = "کد محصول و قیمت معتبر نیست";
        $data = null;
    }

    wp_send_json(
        array(
            'status' => $status,
            'message' => $message,
            'data' => $data
        ),
        200
    );
}

add_action('wp_ajax_update_multi_product_price', 'update_multi_product_price');

function update_multi_product_price() {

    $products = isset($_POST['products']) ? $_POST['products'] : [];
    $data = [];
    if ($products) {
        foreach ($products as $key => $value) {
            $product_id = $value['product_id'];
            $price = $value['new_price'];
            if (intval($price)) {
                $result = insert_product_price($product_id, get_current_user_id(), $price);
                if ($result) {
                    $data[] = [
                        "price" => number_format($price),
                        "product_id" => $product_id
                    ];
                }
            }
        }
    } else {
        $status = false;
        $message = "محصولی ارسال نشده است";
        $data = null;
    }

    wp_send_json(
        array(
            'status' => $status,
            'message' => $message,
            'data' => $data
        ),
        200
    );
}
