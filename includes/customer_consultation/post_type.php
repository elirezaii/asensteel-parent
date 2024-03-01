<?php
/* Creating create consultation post type
 */

function create_consultation_post_type() {

    // Set UI labels for Custom Post Type
    $labels = array(
        'name' => "درخواست مشاوره ",
        'singular_name' => 'درخواست مشاوره',
        'menu_name' => 'درخواست مشاوره ها',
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