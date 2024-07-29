<?php
/* Creating create attribute post type
*/

function create_attribute_post_type() {

    // Set UI labels for Custom Post Type
    $labels = array(
        'name' => "ویژگی ها",
        'singular_name' => 'ویژگی',
        'menu_name' => 'ویژگی ها',
        'parent_item_colon' => 'ویژگی والد',
        'all_items' => 'همه ویژگی ها',
        'view_item' => 'مشاهده ویژگی',
        'add_new_item' => 'افزودن ویژگی',
        'add_new' => 'افزودن ویژگی',
        'edit_item' => 'ویرایش ویژگی',
        'update_item' => 'بروزرسانی ویژگی',
        'search_items' => 'جستجوی ویژگی',
        'not_found' => 'پیدا نشد',
        'not_found_in_trash' => 'در زباله دان پیدا نشد.'
    );

    // Set other options for Custom Post Type
    $args = array(
        'label' => 'ویژگی ها',
        'description' => 'ویژگی ها',
        'labels' => $labels,
        'supports' => array(
            'title',
            'custom-fields',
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
        // 'capability_type' => 'post',
        'show_in_rest' => true,
        'capability_type' => array('attribute', 'attributes'),
    );

    // Registering your Custom Post Type
    register_post_type('attribute', $args);
}

add_action('init', 'create_attribute_post_type', 0);


function change_link($permalink, $post) {
    if ($post->post_type == 'attribute') {
        $taxonomy_slug = get_post_field('post_name', $post);
        $site_url = home_url();
        $permalink = $site_url . '/wp-admin/edit-tags.php?taxonomy=' . $taxonomy_slug . '&post_type=product';
    }
    return $permalink;
}
add_filter('post_type_link', 'change_link', 10, 2);



add_action('init', function () {
    $args = array(
        'post_type'      => 'attribute',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'nopaging'    => true,
    );
    $query_post = new WP_Query($args);
    while ($query_post->have_posts()) {
        $query_post->the_post();
        $taxonomy_slug = get_post_field('post_name', get_the_ID());
        register_product_taxonomy($taxonomy_slug,  get_the_title(), null, false);
    }
    wp_reset_query();
    wp_reset_postdata();
});




function get_list_attribute() {
    $List = [];
    $args = array(
        'post_type'      => 'attribute',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'nopaging'    => true,
    );
    $query_post = new WP_Query($args);
    while ($query_post->have_posts()) {
        $query_post->the_post();
        $taxonomy_slug = get_post_field('post_name', get_the_ID());
        $List[$taxonomy_slug] = get_the_title();
    }
    $List['product_category'] = ' دسته بندی محصول ';
    $List['product_producer'] = ' تولید کننده';
    wp_reset_query();
    wp_reset_postdata();

    return $List;
}
