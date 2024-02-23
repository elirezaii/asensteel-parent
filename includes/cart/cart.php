<?php
include __DIR__ . "/add-to-cart.php";
include __DIR__ . "/order.php";
include __DIR__ . "/status-order.php";

function cart_rewrite_endpoint() {
    add_rewrite_endpoint('cart', EP_ROOT);
}
add_action('init', 'cart_rewrite_endpoint');

function cart_template_redirect() {
    global $wp_query;
    if (isset($wp_query->query_vars['cart'])) {
        include(THEME_PATH . '/includes/cart/template-parts/cart.php');
    }
}
add_action('template_redirect', 'cart_template_redirect');
