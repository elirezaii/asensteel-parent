<?php
function register_orders_post_type() {
    $labels = array(
        'name' => __('سفارشات', 'text-domain'),
        'singular_name' => __('سفارشات', 'text-domain'),
        'add_new' => __('سفارش جدید', 'text-domain'),
        'add_new_item' => __('سفارش جدید', 'text-domain'),
        'edit_item' => __('Edit Order', 'text-domain'),
        'new_item' => __('New Order', 'text-domain'),
        'view_item' => __('View Order', 'text-domain'),
        'search_items' => __('Search Orders', 'text-domain'),
        'not_found' => __('No orders found', 'text-domain'),
        'not_found_in_trash' => __('No orders found in trash', 'text-domain'),
        'parent_item_colon' => __('Parent Order:', 'text-domain'),
        'menu_name' => __('سفارشات', 'text-domain'),
    );
    $args = array(
        'labels' => $labels,
        'description' => __('Orders', 'text-domain'),
        'public' => false,
        // set to true if you want orders to be visible on the front-end
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-cart',
        // change this to the desired icon
        'supports' => array('title'),
        'has_archive' => false,
        'rewrite' => false,
        'query_var' => false,
        'can_export' => true,
        'show_in_rest' => true,
        // set to true if you want to use the REST API to manage orders
        'rest_base' => 'shop_order', // change this to the desired REST API endpoint
    );
    register_post_type('shop_order', $args);
}
add_action('init', 'register_orders_post_type');


// Display order details after post content
function display_order_details_after_editor() {
    global $post;
    if ('shop_order' === $post->post_type) {
        // Display order details here
        include __DIR__ . '/template-parts/cards/table-order-details.php';
    }
}
add_action('edit_form_after_editor', 'display_order_details_after_editor');


function remove_add_new_shop_order() {
    remove_submenu_page('edit.php?post_type=shop_order', 'post-new.php?post_type=shop_order');
}
add_action('admin_menu', 'remove_add_new_shop_order');



function modify_shop_order_labels($labels) {
    // Set the 'add_new' and 'add_new_item' labels to an empty string to remove them
    $labels->add_new = '';
    $labels->add_new_item = '';

    return $labels;
}
add_filter('post_type_labels_shop_order', 'modify_shop_order_labels');

function add_custom_css_to_admin() {
    global $pagenow;

    // Check if we are on the post-new page for the shop_order post type
    echo '<style>
            /* Hide the text of the "سفارش جدید" button */
            .page-title-action[href="' . home_url() . '/wp-admin/post-new.php?post_type=shop_order"] {
                display : none !important;
            }
        </style>';
}
add_action('admin_enqueue_scripts', 'add_custom_css_to_admin');
