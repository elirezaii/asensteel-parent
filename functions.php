<?php
session_start();
@ini_set('upload_max_size', '64M');
@ini_set('post_max_size', '64M');
@ini_set('max_execution_time', '300');

define('THEME_URL', get_template_directory_uri());
define('THEME_PATH', get_template_directory());
define('DISPLAY_NAME', wp_get_current_user()->display_name);

require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/jdf.php';
require_once 'includes/af-request/request-contact.php';
require_once 'includes/post/post.php';
require_once 'includes/comment/comment.php';
require_once 'includes/product/product.php';
require_once 'includes/product/product-pricing-view/product-pricing-view.php';
require_once 'includes/expert/expert.php';
require_once 'includes/faq/faq.php';
require_once 'includes/video/video.php';
require_once 'includes/podcast/podcast.php';
require_once 'includes/attribute/attribute.php';
require_once 'includes/rating/rating.php';
require_once 'includes/my-account/my-account.php';
require_once 'includes/cart/cart.php';
require_once 'includes/auth/auth.php';
require_once 'includes/sms/kaveh_negar_api.php';
require_once 'includes/search-ajax/search.php';
require_once 'includes/customer_consultation/customer_consultation.php';
require_once 'includes/font-wp-admin/font-wp-admin.php';
require_once 'includes/taraabar/taraabar.php';


if (!function_exists('ahan_layouts_page_builder')) {
    function ahan_layouts_page_builder($exclude = array(), $layouts_get = []) {
        global $wp_query;
        $post_id = null;
        if ($wp_query->is_archive()) {
            $term = get_queried_object();
            if (isset($term->taxonomy)) {
                $post_id = $term->taxonomy . '_' . $term->term_id;
            }
        }
        if (isset($layouts_get) && !empty($layouts_get)) {
            $layouts = $layouts_get;
        } else {
            $layouts = array('hero', 'list-product', 'banner', 'category-product', 'experts', 'media-center', 'honors', 'editor', 'best-price', 'company', 'send-request', 'steps');
        }
        if ($exclude != null) {
            $layouts = array_diff($layouts, $exclude);
        }
        if (have_rows('home_layouts', $post_id)) :
            while (have_rows('home_layouts', $post_id)) :
                the_row();
                foreach ($layouts as $layout) {
                    if ($layout == get_row_layout()) {
                        get_template_part('template-parts/home/section', $layout);
                    }
                }
            endwhile;
        endif;
    }
}

function ivahid_scripts() {

    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', THEME_URL . '/assets/js/jquery-2.2.4.min.js', array(), null, true);

    wp_enqueue_style('leaflet', THEME_URL . "/assets/css/leaflet.css");
    wp_enqueue_script('leaflet', THEME_URL . '/assets/js/leaflet.js', array(), null, true);

    wp_enqueue_style('plyr', THEME_URL . "/assets/css/plyr.min.css");
    wp_enqueue_script('plyr', THEME_URL . '/assets/js/plyr.min.js', array(), null, true);



    wp_enqueue_style('ahan', THEME_URL . '/style.css');
    wp_enqueue_style('plugins', THEME_URL . "/assets/css/plugins.css");
    // wp_enqueue_style('styles', THEME_URL . "/assets/css/styles.css");
    wp_enqueue_style('tailwind', THEME_URL . "/assets/css/tailwind.css");
    wp_enqueue_style('style-custom', THEME_URL . "/assets/css/style-custom.css");

    wp_enqueue_script('plugins', THEME_URL . '/assets/js/plugins.js', array(), null, true);
    wp_enqueue_script('main', THEME_URL . '/assets/js/main.js', array(), null, true);


    $data = array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'theme' => THEME_URL
    );
    wp_localize_script('main', 'theme_data', $data);
}
add_action('wp_enqueue_scripts', 'ivahid_scripts', 999);


function map_user_administrator_id($item) {
    return ($item->ID);
}
function get_user_administrator_id() {
    $get_user_administrator_id = get_users(
        [
            'role' => 'Administrator'
        ]
    );
    $list_admin_user_id = array_map("map_user_administrator_id", $get_user_administrator_id);
    return $list_admin_user_id;
}
