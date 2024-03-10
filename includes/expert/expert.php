<?php
add_role('sale_expert', 'کارشناس فروش', array('read' => true, 'edit_posts' => true));

/* Creating create experts post type
 */

function create_experts_post_type() {

    // Set UI labels for Custom Post Type
    $labels = array(
        'name' => "کارشناسان",
        'singular_name' => 'کارشناسان',
        'menu_name' => 'کارشناسان',
        'parent_item_colon' => 'سوال والد',
        'all_items' => 'همه کارشناسان',
        'view_item' => 'مشاهده کارشناسان',
        'add_new_item' => 'افزودن کارشناسان',
        'add_new' => 'افزودن کارشناسان',
        'edit_item' => 'ویرایش کارشناسان',
        'update_item' => 'بروزرسانی کارشناسان',
        'search_items' => 'جستجوی کارشناسان',
        'not_found' => 'پیدا نشد',
        'not_found_in_trash' => 'در زباله دان پیدا نشد.'
    );

    // Set other options for Custom Post Type
    $args = array(
        'label' => 'کارشناسان',
        'description' => 'کارشناسان',
        'labels' => $labels,
        'supports' => array(
            'title',
            'custom-fields',
            'comments',
        ),
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'show_in_admin_bar' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-format-quote',
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true,
    );

    // Registering your Custom Post Type
    register_post_type('experts', $args);
}

add_action('init', 'create_experts_post_type', 0);
