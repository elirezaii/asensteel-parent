<?php
include __DIR__ . "/includes/address.php";
include __DIR__ . "/includes/price-notification.php";
function custom_rewrite_endpoint() {
    add_rewrite_endpoint('my-account', EP_ROOT);
    add_rewrite_endpoint('my-account/edit-account', EP_ROOT);
    add_rewrite_endpoint('my-account/wishlist', EP_ROOT);
    add_rewrite_endpoint('my-account/price-notification', EP_ROOT);


    //orders
    add_rewrite_endpoint('my-account/orders', EP_ROOT);
    add_rewrite_rule('^my-account/orders/(\d+)/?$', 'index.php?my-account/orders=$matches[1]', 'top');

    //address
    add_rewrite_endpoint('my-account/address', EP_ROOT);
    add_rewrite_rule('^my-account/address/([a-zA-Z0-9]+)/?', 'index.php?my-account/address=1&param=$matches[1]', 'top');

    //tickets
    add_rewrite_endpoint('my-account/tickets', EP_ROOT);
    add_rewrite_rule('^my-account/tickets/([0-9]+)/?', 'index.php?my-account/tickets=$matches[1]', 'top');
}
add_action('init', 'custom_rewrite_endpoint');

function custom_template_redirect() {
    global $wp_query;
    $my_account = $wp_query->query_vars['my-account'];
    $key = array_keys($wp_query->query)[0];
    if (strpos($key, 'my-account') !== false) {
        if (is_user_logged_in()) {
            include(__DIR__ . '/template-parts/my-account.php');
        } else {
            include(__DIR__ . '/template-parts/form-login.php');
            exit;
        }
    }
}
add_action('template_redirect', 'custom_template_redirect');

function get_url_myaccount($wp_query) {
    $my_account = $_SERVER['REQUEST_URI'];
    $path = __DIR__ . '/template-parts/section/';
    if (preg_match('/my-account\/(orders|tickets|address)/', $my_account, $matches)) {
        if (preg_match('/my-account\/' . $matches[1] . '\/page\/(\d+)/', $my_account, $page_matches)) {
            $url = $path . $matches[1] . '.php';
        } elseif (preg_match('/my-account\/' . $matches[1] . '\/(\d+)/', $my_account, $id_matches)) {
            $url = $path . $matches[1] . '-details.php';
        } else {
            $url = $path . $matches[1] . '.php';
        }
    } elseif (strpos($my_account, 'my-account/edit-account') !== false) {
        $url = $path . 'edit-account.php';
    } elseif (strpos($my_account, 'my-account/wishlist') !== false) {
        $url = $path . 'wishlist.php';
    } elseif (strpos($my_account, 'my-account/price-notification') !== false) {
        $url = $path . 'price-notification.php';
    } else {
        $url = $path . 'dashboard.php';
    }

    // Check if the URL is valid, if not, default to dashboard
    if (!file_exists($url)) {
        $url = $path . 'dashboard.php';
    }

    return $url;
}
