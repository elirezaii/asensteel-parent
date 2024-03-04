<?php
//After setup theme
add_action('after_setup_theme', 'ft_theme_setup');
function ft_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('widgets');
    add_theme_support('post-thumbnails');
}

//Create Themeoption for general setting
add_action('acf/init', 'ft_theme_op_init', 99);
function ft_theme_op_init() {
    if (function_exists('acf_add_options_page')) {
        $option_page = acf_add_options_page(
            array(
                'page_title' => __('تنظیمات عمومی پوسته'),
                'menu_title' => __('تنظیمات پوسته'),
                'menu_slug' => 'theme-general-settings',
                'capability' => 'edit_posts',
                'redirect' => false
            )
        );
    }
}

if (!function_exists('ahanup_register_nav_menu')) {

    function ahanup_register_nav_menu() {
        register_nav_menus(array(
            'mobile_menu' => __('Menu Mobile', 'text_domain'),
        ));
    }
    add_action('after_setup_theme', 'ahanup_register_nav_menu', 0);
}

//add icon item menu
function custom_menu_item_output($item_output, $item, $depth, $args) {
    if (in_array('menu-item-has-children', $item->classes) && $args->theme_location == 'mobile_menu') {
        $item_output .= '<span class="childer"></span>';
    }
    if (in_array('menu-item-has-children', $item->classes) && $args->theme_location == 'sidebar_shop_menu') {
        // $item_output .= '<span class="CatIcon"><i class="icon-arrow-left-3"></i></span>';
    }
    return $item_output;
}
add_filter('walker_nav_menu_start_el', 'custom_menu_item_output', 10, 4);


add_filter('rank_math/frontend/breadcrumb/settings', function ($settings) {
    $settings = array(
        'separator'      => '<i class="icon-arrrow-left"></i>',
    );
    return $settings;
});

/**
 * Filter to change breadcrumb strings.
 *
 * @param  array $settings Breadcrumb Strings.
 * @return array $strings.
 */
add_filter('rank_math/frontend/breadcrumb/strings', function ($strings) {
    if (get_post_type() == 'product') {
        $strings = array(
            'prefix' => '<i class="icon-home home-breadcrumb-icon"></i>',
        );
    }
    return $strings;
});
