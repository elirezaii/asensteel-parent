<?php
define('LIST_PRODUCT_CART', 'list_product_cart');
$action_add_to_cart = 'add_to_cart_product';
add_action("wp_ajax_{$action_add_to_cart}", 'add_to_cart_product');
add_action("wp_ajax_nopriv_{$action_add_to_cart}", 'add_to_cart_product');
function add_to_cart_product() {
    $productID = $_POST['post_id'];
    $count = $_POST['count'] ?? 1;
    $place = $_POST['place'] ?? 'fix';
    $term_id = $_POST['term_id'] ?? '';

    $message = '';
    $success = true;

    if (empty($productID) && !is_numeric($productID)) {
        $success = false;
    }
    if (empty($count) && !is_numeric($count)) {
        $success = false;
    }

    if ($success) {
        $list_product = isset($_COOKIE[LIST_PRODUCT_CART]) && !empty($_COOKIE[LIST_PRODUCT_CART]) ? json_decode(stripslashes($_COOKIE[LIST_PRODUCT_CART]), true) : [];
        if (is_array($list_product)) {
            if (array_key_exists($productID, $list_product) && $count >= 1) {
                if ($place == 'fix') {
                    $list_product[$productID]['count'] = $count;
                } else {
                    $list_product[$productID]['count'] = $list_product[$productID]['count'] + $count;
                }
                $message = 'محصول مورد نظر با موفقیت آپدیت شد';
            } elseif ($count >= 1) {
                $list_product[$productID]['count'] = $count;
                $message = 'محصول مورد نظر با موفقیت به سبد خرید اضافه شد';
            } elseif ($count == 0 && isset($list_product[$productID])) {
                unset($list_product[$productID]);
                $message = 'محصول مورد نظر با موفقیت حذف شد';
            }
            if (isset($list_product[$productID]) && !empty($list_product[$productID]) && $term_id) {
                $list_product[$productID]['term_id'] = $term_id;
            }

            setcookie(LIST_PRODUCT_CART, json_encode($list_product), time() + 86400, '/');
            $count_list_product = count($list_product);
        } else {
            $message = 'مشکلی پیش امده است';
            $status_code = 400;
        }
    }

    wp_send_json(
        array(
            'message' => @$message,
            'count' => $count_list_product,
        ),
        $status_code ?? 200
    );
}

function print_message($args) {
    // Get the array of errors.
    ob_start();

    get_template_part('template-parts/card/card-message', null, ['errors' => @$args['errors'], 'success' => @$args['success']]);

    $output_string = ob_get_clean();

    return $output_string;
}

class OrderManager {
    private static $error = [];
    private static $success = '';
    public static $request_id = '';
    public static $total_cart = 0;
    public static $list_cat = [];
    private static $const_cookie_cart = 'list_product_cart';

    public static function processForm() {
        // Process the submitted form data when required conditions are met.
        if (is_user_logged_in() && isset($_POST["submit"]) && isset($_POST["token"]) && get_csrf_token() == $_POST["token"]) {
            // Get form input data.
            $full_name = $_COOKIE['name_user_cart'] ?? 'نام کاربر';

            // Validate form input data.
            self::validateFullName($full_name);

            // If there are no validation errors, create the FAQ post.
            if (empty(self::$error)) {
                $status = self::createOrder($full_name);
                if ($status) {
                    self::UnsetCookieCart();
                    regenerate_csrf_token();
                }
            }

            // Regenerate the CSRF token to enhance security.
        }
    }

    private static function validateFullName($full_name) {
        // Validate the full name input field.
        if (empty($full_name)) {
            self::$error[] = "نام نمی تواند خالی باشد ";
        } elseif (!(strlen($full_name) > 3 && strlen($full_name) < 500)) {
            self::$error[] = "متن باید کمتر از 500 کاراکتر باشد";
        }
    }

    private static function validateMobile($mobile) {
        // Validate the mobile number input field.
        if (empty($mobile)) {
            self::$error[] = "شماره موبایل نمی تواند خالی باشد ";
        } elseif (!validatePhoneNumber($mobile)) {
            self::$error[] = "فرمت شماره موبایل اشتباه است ";
        }
    }

    private static function validateMessage($message) {
        // Validate the message input field.
        if (empty($message)) {
            self::$error[] = "توضیحات الزامی است ";
        } elseif (!(strlen($message) > 10 && strlen($message) < 500)) {
            self::$error[] = "متن باید کمتر از 500 کاراکتر باشد ";
        }
    }

    public static function CheckProductsCookie($update_count = false) {
        $product_ids = self::GetListProductCart();
        global $wpdb;
        $table_name_posts = $wpdb->prefix . 'posts';
        $table_name_postmeta = $wpdb->prefix . 'postmeta';

        $placeholders = implode(', ', array_fill(0, count($product_ids), '%d'));

        $query = $wpdb->prepare(
            "SELECT DISTINCT p.ID, p.post_title
        FROM $table_name_posts p
        LEFT JOIN $table_name_postmeta pm ON p.ID = pm.post_id
        WHERE p.post_type = %s AND p.ID IN ($placeholders)",
            'product',
            ...$product_ids
        );

        $results = $wpdb->get_results($query);
        $results_final = [];
        $list_cat = [];
        self::$total_cart = 0;
        if (!empty($results)) {
            foreach ($results as $key => $value) {
                $product_cat = get_first_taxonomy_term($value->ID, 'product_category');
                $product_unit_sale = get_first_taxonomy_term($value->ID, 'product_unit_sale');
                $product_category = get_first_taxonomy_term($value->ID, 'product_category');
                $get_price_change_info = get_price_change_info($value->ID);
                $get_info_product_item = OrderManager::GetInfoProductCartItem($value->ID);
                if (isset($get_info_product_item['term_id']) && !empty($get_info_product_item['term_id'])) {
                    $term_unit = get_term($get_info_product_item['term_id']);
                    $list_unit_product = get_field("list_unit_product", $value->ID);
                    $found_key = array_search($get_info_product_item['term_id'], array_column($list_unit_product, 'unit'));
                    $kg = $list_unit_product[$found_key]['kg'];
                }
                $unit_one = get_field("unit_one", "term_" . $term_unit->term_id);

                $results_final[$value->ID] = [
                    'ID' => $value->ID,
                    'post_title' => @$value->post_title,
                    'unit_sale' => @$product_unit_sale->name,
                    'latest_date' => @$get_price_change_info->latest_date,
                    'price' => @$get_price_change_info->latest_price,
                    'count' => self::GetCountProductCartItem($value->ID),
                    'name_unit' => $term_unit->name,
                    'unit_one' => $unit_one,
                    'kg' => $kg,
                    'category' => [
                        'name' => $product_category->name,
                        'term_id' => $product_category->term_id
                    ],
                ];
                if (array_key_exists($product_cat->term_id, $list_cat) != true) {
                    $list_cat[$product_cat->term_id] = [
                        'term_id' => $product_cat->term_id,
                        'name' => $product_cat->name,
                    ];
                }
                if ($unit_one == true) {
                    $item_total = self::GetCountProductCartItem($value->ID) * floor($get_price_change_info->latest_price);
                } else {
                    $item_total = self::GetCountProductCartItem($value->ID) * floor($get_price_change_info->latest_price) * $kg;
                }
                self::$total_cart += $item_total;

                if ($update_count) {
                    $sales_number = get_post_meta($value->ID, 'sales_number', true);
                    $sales_number = $sales_number ? $sales_number + 1 : 1;
                    update_post_meta($value->ID, 'sales_number', $sales_number);
                }
            }
            self::$list_cat = $list_cat;
        }
        return $results_final;
    }

    private static function createOrder($full_name) {
        $new_request = array(
            'post_title' => @esc_attr($full_name),
            'post_status' => 'af-awaiting-call',
            'post_type' => 'shop_order'
        );

        $request_id = wp_insert_post($new_request);

        if (!is_wp_error($request_id)) {
            $name_user_cart = $_COOKIE['name_user_cart'] ? sanitize_text_field($_COOKIE['name_user_cart']) : wp_get_current_user()->display_name;
            // Save the full name and mobile number as post meta.
            update_post_meta(esc_attr($request_id), 'full_name', sanitize_text_field($full_name));
            update_post_meta(esc_attr($request_id), 'order_status', 'pending');
            update_post_meta(esc_attr($request_id), 'list_product', json_encode(self::CheckProductsCookie(true), JSON_UNESCAPED_UNICODE));
            update_post_meta(esc_attr($request_id), 'user_id', get_current_user_id());
            update_post_meta(esc_attr($request_id), 'name_user', $name_user_cart);
            update_post_meta(esc_attr($request_id), 'phone_user', get_user_meta(get_current_user_id(), USER_PHONE_NUMBER, true));
            update_post_meta(esc_attr($request_id), 'total_order', self::$total_cart);
            update_post_meta(esc_attr($request_id), 'list_cat_order', json_encode(self::$list_cat, JSON_UNESCAPED_UNICODE));

            $get_address_User = get_user_meta(get_current_user_id(), 'list_address', true);
            $address_user = json_decode($get_address_User, JSON_UNESCAPED_UNICODE);
            $active_address = get_user_meta(get_current_user_id(), 'active_address', true);
            if (isset($address_user[$active_address]) && !empty($address_user[$active_address])) {
                update_post_meta(esc_attr($request_id), 'active_address', json_encode($address_user[$active_address], JSON_UNESCAPED_UNICODE));
            }

            $new_post_data = array(
                'ID' => $request_id,
                'post_title' => "#" . $request_id,
            );
            wp_update_post($new_post_data);

            self::$success = "درخواست شما ثبت شد کارشناسان ما به زودی با شما تماس خواهند گرفت";
            self::$request_id = $request_id;
            return $request_id;
        } else {
            self::$error[] = "مشکلی در ثبت وجود دارد";
            return false;
        }
    }

    public static function getErrors() {
        // Get the array of errors.
        return self::$error;
    }

    public static function getSuccessMessage() {
        // Get the success message.
        return self::$success;
    }

    public static function PrintMessage() {
        echo print_message(['errors' => self::$error, 'success' => self::$success]);
    }

    public static function UnsetCookieCart() {
        setcookie(LIST_PRODUCT_CART, '', -1, '/');
        setcookie('name_user_cart', '', -1, '/');
    }

    public static function GetListProductCart() {
        $list_product = isset($_COOKIE[LIST_PRODUCT_CART]) && !empty($_COOKIE[LIST_PRODUCT_CART]) ? json_decode(stripslashes($_COOKIE[LIST_PRODUCT_CART]), true) : [];
        if (is_array($list_product) && !empty($list_product)) {
            $list_product = array_keys($list_product);
        }
        return $list_product;
    }

    public static function GetCountProductCartItem($id) {
        $list_product = isset($_COOKIE[LIST_PRODUCT_CART]) && !empty($_COOKIE[LIST_PRODUCT_CART]) ? json_decode(stripslashes($_COOKIE[LIST_PRODUCT_CART]), true) : [];
        if (is_array($list_product) && !empty($list_product)) {
            $count = $list_product[$id]['count'];
        }
        return $count;
    }

    public static function GetInfoProductCartItem($id) {
        $list_product = isset($_COOKIE[LIST_PRODUCT_CART]) && !empty($_COOKIE[LIST_PRODUCT_CART]) ? json_decode(stripslashes($_COOKIE[LIST_PRODUCT_CART]), true) : [];
        if (is_array($list_product) && !empty($list_product)) {
            $count = $list_product[$id];
        }
        return $count;
    }

    public static function GetCountProductCart() {
        $list_product = isset($_COOKIE[LIST_PRODUCT_CART]) && !empty($_COOKIE[LIST_PRODUCT_CART]) ? json_decode(stripslashes($_COOKIE[LIST_PRODUCT_CART]), true) : [];
        if (isset($list_product) && !empty($list_product)) {
            $count_list_product = count($list_product);
        } else {
            $count_list_product = 0;
        }
        return $count_list_product;
    }
}

$list_product = isset($_COOKIE[LIST_PRODUCT_CART]) && !empty($_COOKIE[LIST_PRODUCT_CART]) ? json_decode(stripslashes($_COOKIE[LIST_PRODUCT_CART]), true) : [];
