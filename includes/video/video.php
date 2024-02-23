<?php

/* Creating create video post type
 */

function create_video_post_type() {

    // Set UI labels for Custom Post Type
    $labels = array(
        'name' => "ویدیو ها  ",
        'singular_name' => 'ویدیو',
        'menu_name' => 'ویدیو ها',
        'parent_item_colon' => 'سوال والد',
        'all_items' => 'همه ویدیو ها',
        'view_item' => 'مشاهده ویدیو',
        'add_new_item' => 'افزودن ویدیو',
        'add_new' => 'افزودن ویدیو',
        'edit_item' => 'ویرایش ویدیو',
        'update_item' => 'بروزرسانی ویدیو',
        'search_items' => 'جستجوی ویدیو',
        'not_found' => 'پیدا نشد',
        'not_found_in_trash' => 'در زباله دان پیدا نشد.'
    );

    // Set other options for Custom Post Type
    $args = array(
        'label' => 'ویدیو ها',
        'description' => 'ویدیو ها',
        'labels' => $labels,
        'supports' => array(
            'title',
            'author',
            'custom-fields',
            'thumbnail'
        ),
        'taxonomies' => array('faq_category'),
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
    register_post_type('video', $args);
}

add_action('init', 'create_video_post_type', 0);


// create faq category taxonomy
add_action('init', function () {
    register_taxonomy('video_category', [], [
        'label' => 'دسته بندی ویدیو ها',
        'hierarchical' => true,
        'rewrite' => ['slug' => 'video_category'],
        'show_admin_column' => true,
        'show_in_rest' => true,
        'labels' => [
            'singular_name' => 'دسته بندی ویدیو ها',
            'all_items' => 'همه دسته بندی ها',
            'edit_item' => 'ویرایش دسته بندی',
            'view_item' => 'نمایش دسته بندی',
            'update_item' => 'بروزرسانی دسته بندی',
            'add_new_item' => 'افزودن دسته بندی ویدیو ها',
            'new_item_name' => 'نام دسته بندی ویدیو ها',
            'search_items' => 'جستجو دسته بندی ویدیو ها',
            'parent_item' => 'دسته بندی والد',
            'parent_item_colon' => 'دسته بندی والد',
            'not_found' => 'پیدا نشد',
        ]
    ]);
    register_taxonomy_for_object_type('video_category', 'video');
});
