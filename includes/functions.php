<?php

function validatePhoneNumber($input_str) {
    $regex = '/^((\+98|0)9\d{9})$/m';

    return preg_match($regex, $input_str);
}

function title_generator($title, $class = '') {
    if (!empty($title)) {
        $pattern = '/\'(.*?)\'/';
        $result = preg_replace_callback($pattern, function ($matches) use ($class) {
            return '<span class="' . $class . '" >' . str_replace("'", "", $matches[0]) . '</span>';
        }, $title);
    } else {
        $result = null;
    }


    return $result;
}

function generate_link($link, $class = '', $icon = '') {
    if (!empty($link["url"]) || !empty($link["title"])) {
        echo '<a href="' . @$link["url"] . '" class="' . @$class . '" target="' . @$link["target"] . '" title="' . @$link["title"] . '">';
        echo $link["title"];
        if ($icon) {
            echo '<i class="' . $icon . '"></i>';
        }
        echo '</a>';
    }
}

function generate_map_link($lat_lang) {
    if (isset($lat_lang) && !empty($lat_lang)) {
        $location = explode(",", $lat_lang);
        $lat = $location[0];
        $lng = $location[1];
        return "https://www.google.com/maps/dir/?api=1&amp;destination=$lat,$lng";
    } else {
        return "#";
    }
}

function printMsg($msg = "هیچ نتیجه ای یافت نشد") {
    echo '<div class="woocommerce-message">';
    echo $msg;
    echo '</div>';
}

function get_csrf_token() {
    if (!isset($_SESSION['CSRF_TOKENS'])) {
        $_SESSION['CSRF_TOKENS'] = md5(uniqid(mt_rand(), true));
        $token = $_SESSION['CSRF_TOKENS'];
    } else {
        $token = $_SESSION['CSRF_TOKENS'];
    }
    return $token;
}

function regenerate_csrf_token() {
    $_SESSION['CSRF_TOKENS'] = md5(uniqid(mt_rand(), true));
    return $_SESSION['CSRF_TOKENS'];
}

function csrf_field() {
    return '<input type="hidden" name="token" value="' . $_SESSION['CSRF_TOKENS'] . '">';
}

if (!isset($_SESSION['CSRF_TOKENS'])) {
    $_SESSION['CSRF_TOKENS'] = md5(uniqid(mt_rand(), true));
}

if (!function_exists('find_page_id')) {
    function find_page_id($redirect_slug) {
        $template_page_property_comparison_array = get_pages(
            array(
                'meta_key' => '_wp_page_template',
                'meta_value' => $redirect_slug
            )
        );
        if ($template_page_property_comparison_array) {
            return $template_page_property_comparison_array[0]->ID;
        } else {
            return 0;
        }
    }
}

if (!function_exists('custom_pagination')) {
    function custom_pagination($query = null, $class = "pagination-wrap", $current_page = null) {
        $args = array(
            'type' => '',
            'prev_text' => '<i class="icon icon icon-arrrow-right"></i>',
            'next_text' => '<i class="icon icon icon-arrrow-right"></i>',
        );
        if ($query != '') $args['total'] = $query->max_num_pages;
        if ($current_page == true) {
            $args['current'] = get_page_number_from_url();
        }
        echo '<div class="' . $class . '">';
        echo paginate_links($args);
        echo '</div>';
    }
}

if (!function_exists('get_first_taxonomy_term')) {
    function get_first_taxonomy_term($post_id, $taxonomy) {
        $terms = wp_get_post_terms($post_id, $taxonomy);
        if (!empty($terms) && !is_wp_error($terms)) {
            return $terms[0];
        }
        return null;
    }
}

function custom_display_breadcrumb() {
    if (function_exists('yoast_breadcrumb')) {
        yoast_breadcrumb('<p id="breadcrumbs">', '</p>');
    } else if (function_exists('rank_math_the_breadcrumbs') && !is_home()) {
        rank_math_the_breadcrumbs();
    }
}

function get_menu_items_by_registered_slug($menu_slug) {

    $menu_items = array();
    if (($locations = get_nav_menu_locations()) && isset($locations[$menu_slug])) {
        $menu = get_term($locations[$menu_slug]);
        $menu_items = wp_get_nav_menu_items($menu->term_id);
    }

    return $menu_items;
}


function get_page_number_from_url($url = null) {
    $url = $url == null ? $_SERVER['REQUEST_URI'] : $url;
    preg_match('/\/page\/(\d+)(?:\/\?([^\/]+))?/', $url, $matches);
    $page_number = isset($matches[1]) ? intval($matches[1]) : null;
    return $page_number ?? 1;
}


function print_msg($msg, $type = 'error') {
    if (!empty($msg)) {
        if ($type == 'error') {
            echo '<p
    class="p-3 mb-3  bg-white text-gray-600 font-medium text-[13px]  border-solid border-t-2 border-red-500  list-none w-auto break-words shadow-[0px_0px_1px_1px_#e9ebed] rounded-lg">
    ' . $msg . '</p>';
        } else {
            echo '<p
        class="p-3 mb-3  bg-white text-gray-600 font-medium text-[13px]  border-solid border-t-2 border-green-500  list-none w-auto break-words shadow-[0px_0px_1px_1px_#e9ebed] rounded-lg">
        ' . $msg . '</p>';
        }
    }
}


function generateColors($startColor, $endColor, $numColors) {
    $startRGB = sscanf($startColor, "#%02x%02x%02x");
    $endRGB = sscanf($endColor, "#%02x%02x%02x");

    $colors = array();

    for ($i = 0; $i < $numColors; $i++) {
        $newColor = "#";
        for ($j = 0; $j < 3; $j++) {
            $colorComponent = round($startRGB[$j] + ($endRGB[$j] - $startRGB[$j]) * ($i / ($numColors - 1)));
            $newColor .= str_pad(dechex($colorComponent), 2, "0", STR_PAD_LEFT);
        }
        $colors[] = $newColor;
    }

    return $colors;
}
