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
require_once 'includes/expert/expert.php';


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



add_action('wp_ajax_get_result_search_compare_ajax', 'get_result_search_compare_ajax');
add_action('wp_ajax_nopriv_get_result_search_compare_ajax', 'get_result_search_compare_ajax');

function get_result_search_compare_ajax() {
    $status_code = 200;
    $page_id = find_page_id('templates/template-compare.php');
    if (isset($_POST['search']) && !empty($_POST['search'])) {
        $search = $_POST['search'] ?? '';
        $args_product = [
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => 10,
            'order' => 'DESC',
            'orderby' => 'date',
            's' => sanitize_text_field($search),
        ];
        $query_product = new WP_Query($args_product);
        ob_start();
?>
        <?php if ($query_product->have_posts()) { ?>
            <div class="mb-8">
                <div class="title-special-content overflow-hidden flex items-center mb-4">
                    <span class='text-[13px] text-[#618989] font-bold bg-white z-10 pl-4'>
                        محصولات
                    </span>
                </div>
                <ul class="list-product-search">
                    <?php while ($query_product->have_posts()) {
                        $query_product->the_post(); ?>
                        <li>
                            <a href="<?= get_the_permalink($page_id) . "?add_compare=" . get_the_ID() ?>" class='text-[13px] text-[#233564] font-bold py-[10px] border-b border-[#e5f1f1] flex items-center justify-between'>
                                <span class="line-clamp-1"><?php the_title() ?></span>
                                <i class="icon-plus-box text-[17px] text-[#b8cece] transition-3s"></i>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        <?php
            wp_reset_postdata();
            wp_reset_query();
        }
        ?>
<?php
        $output_string =  ob_get_clean();
        if (empty($output_string)) {
            $output_string = ' <span class="text-[15px] text-red-600 text-center flex justify-center mb-4">هیچ نتیجه ای یافت نشد<span>';
        }
    } else {
        $status_code = 400;
    }

    wp_send_json([
        "html" => @$output_string,
    ], $status_code);
}


function remove_query_params_from_url($url, $params_to_remove) {
    // Parse the URL into components
    $url_parts = parse_url($url);

    // If there are no query parameters, return the original URL
    if (!isset($url_parts['query'])) {
        return $url;
    }

    // Parse the query string into an associative array
    parse_str($url_parts['query'], $query_params);

    // Remove the specified parameters from the query array
    foreach ($params_to_remove as $param) {
        unset($query_params[$param]);
    }

    // Rebuild the query string
    $new_query_string = http_build_query($query_params);

    // Rebuild the URL without the removed parameters
    $new_url = $url_parts['scheme'] . '://' . $url_parts['host'] . $url_parts['path'];
    if (!empty($new_query_string)) {
        $new_url .= '?' . $new_query_string;
    }

    return $new_url;
}



add_action('comment_post', 'add_meta_to_comment_submit', 10, 3);
function add_meta_to_comment_submit($comment_id, $approved, $commentdata) {
    $rating = 5;
    if (isset($_POST['rating']) && !empty($_POST['rating'])) {
        if (is_numeric($_POST['rating']) && ($_POST['rating'] <= 5 && $_POST['rating'] >= 1)) {
            $rating = $_POST['rating'];
        }
    }
    update_comment_meta($comment_id, 'rating', sanitize_text_field($rating));
}

function get_average_comment_post($id) {
    global $wpdb;
    $table_commentmeta = $wpdb->prefix . 'commentmeta';
    $table_comments = $wpdb->prefix . 'comments';
    $result = $wpdb->prepare("
		 SELECT COUNT(*) as count  , SUM($table_commentmeta.meta_value) / COUNT(*) as avg
         FROM $table_comments  
         INNER JOIN $table_commentmeta  
		 ON $table_comments.comment_ID = $table_commentmeta.comment_id
		 WHERE $table_comments.comment_post_ID = %d AND $table_commentmeta.meta_key = 'rating'; 
	", $id);
    $result = $wpdb->get_results($result)[0];
    return $result;
}

function round_special($number) {
    return round($number * 2) / 2;
}
