<?php
/* Creating create consultation post type
 */

function create_consultation_post_type() {

    // Set UI labels for Custom Post Type
    $labels = array(
        'name' =>  "درخواست مشاوره ",
        'singular_name' => 'درخواست مشاوره',
        'menu_name' => ' مشاوره ها',
        'parent_item_colon' => 'سوال والد',
        'all_items' => 'همه درخواست مشاوره ها',
        'view_item' => 'مشاهده درخواست مشاوره',
        'add_new_item' => 'افزودن درخواست مشاوره',
        'add_new' => 'افزودن درخواست مشاوره',
        'edit_item' => 'ویرایش درخواست مشاوره',
        'update_item' => 'بروزرسانی درخواست مشاوره',
        'search_items' => 'جستجوی درخواست مشاوره',
        'not_found' => 'پیدا نشد',
        'not_found_in_trash' => 'در زباله دان پیدا نشد.'
    );

    // Set other options for Custom Post Type
    $args = array(
        'label' => 'درخواست مشاوره ها',
        'description' => 'درخواست مشاوره ها',
        'labels' => $labels,
        'supports' => array(
            'title',
            'author',
            'custom-fields',
        ),
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'show_in_admin_bar' => true,
        'menu_position' => 5,
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => false,
    );

    // Registering your Custom Post Type
    register_post_type('consultation', $args);
}
add_action('init', 'create_consultation_post_type', 0);



function add_custom_class_to_unseen_orders($classes, $class, $post_id) {
    if (get_post_type($post_id) == 'consultation') {
        if (get_post_meta($post_id, 'viewed-admin', true)) {
            $classes[] = 'unview';
        }
    }
    return $classes;
}
add_filter('post_class', 'add_custom_class_to_unseen_orders', 10, 3);



function mark_order_as_seen() {
    if (is_admin() && isset($_GET['post']) && isset($_GET['action']) && $_GET['action'] == 'edit') {
        $post_id = intval($_GET['post']);
        if (get_post_type($post_id) == 'consultation') {
            if (get_post_meta($post_id, 'viewed-admin', true)) {
                delete_post_meta($post_id, 'viewed-admin');
            }
        }
    }
}
add_action('admin_init', 'mark_order_as_seen');


function add_meta_to_consultation($post_id) {
    if (get_post_type($post_id) == 'consultation' && !wp_is_post_autosave($post_id) && !wp_is_post_revision($post_id)) {
        update_post_meta($post_id, 'viewed-admin', true);
        send_email_request_record($post_id);
    }
}
add_action('save_post', 'add_meta_to_consultation');


function consultation_viewed_admin_count_menu() {
    global $wpdb;

    $count = $wpdb->get_var("
        SELECT COUNT(*)
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = 'consultation'
        AND pm.meta_key = 'viewed-admin'
    ");
    if ($count != 0) {
        global $menu;
        foreach ($menu as &$menu_item) {
            if (isset($menu_item[5]) && $menu_item[5] === 'menu-posts-consultation') {
                $menu_item[0] .= " <span class='awaiting-mod'>{$count}</span>";
                break;
            }
        }
    }
}
add_action('admin_menu', 'consultation_viewed_admin_count_menu');
