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
require_once 'includes/sms/sms.php';
require_once 'includes/search-ajax/search.php';
require_once 'includes/customer_consultation/customer_consultation.php';
require_once 'includes/font-wp-admin/font-wp-admin.php';
require_once 'includes/taraabar/taraabar.php';
require_once 'includes/expert/expert.php';
require_once 'includes/best-price/best-price.php';
require_once 'includes/getway_mellat/BPM_PGW.php';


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
            $layouts = array('hero', 'list-product', 'banner', 'category-product', 'experts', 'media-center', 'honors', 'editor', 'best-price', 'company', 'send-request', 'steps', 'product-tab');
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
    wp_enqueue_script('jquery', THEME_URL . '/assets/js/jquery-3.2.1.min.js', array(), null, true);

    $my_account = $_SERVER['REQUEST_URI'];
    if (is_page_template('templates/template-contact.php') || preg_match('/my-account\/(address)/', $my_account, $matches)) {
        wp_enqueue_style('mapp-css', THEME_URL . "/assets/css/mapp.min.css");
        wp_enqueue_style('mapp-fa-css', THEME_URL . '/assets/css/style.css');
        wp_enqueue_script('mapp-env', THEME_URL . '/assets/js/mapp.env.js', array(), '', true);
        wp_enqueue_script('mapp', THEME_URL . '/assets/js/mapp.min.js', array('jquery'), '', true);
    }


    wp_enqueue_style('plyr', THEME_URL . "/assets/css/plyr.min.css");
    wp_enqueue_script('plyr', THEME_URL . '/assets/js/plyr.min.js', array(), null, true);

    wp_enqueue_style('ahan', THEME_URL . '/style.css');
    wp_enqueue_style('plugins', THEME_URL . "/assets/css/plugins.css");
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
                    <span class='text-[14px] text-[#618989] font-bold bg-white z-10 pl-4'>
                        محصولات
                    </span>
                </div>
                <ul class="list-product-search">
                    <?php while ($query_product->have_posts()) {
                        $query_product->the_post(); ?>
                        <li>
                            <a href="<?= get_the_permalink($page_id) . "?add_compare=" . get_the_ID() ?>" class='text-[14px] text-[#233564] font-bold py-[10px] border-b border-[#e5f1f1] flex items-center justify-between'>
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

function tickets_viewed_admin_count_menu() {
    if (class_exists('Hsupport_Admin')) {
        $tickets_count = Hsupport_Admin::count_unvisited_ticket();
        if ($tickets_count != 0) {
            global $menu;

            foreach ($menu as &$menu_item) {
                if (isset($menu_item[2]) && $menu_item[2] === 'hsupport_all') {
                    $menu_item[0] .= " <span class='awaiting-mod'>{$tickets_count}</span>";
                    break;
                }
            }
        }
    }
}
add_action('admin_menu', 'tickets_viewed_admin_count_menu');


function create_product_manager_role() {
    remove_role('product_manager');

    $capabilities = array(
        'read'                     => true,
        'edit_product'             => true,
        'edit_products'            => true,
        'edit_others_products'     => true,
        'edit_private_products'    => true,
        'edit_published_products'  => true,
        'publish_products'         => true,
        'delete_product'           => true,
        'delete_products'          => true,
        'delete_others_products'   => true,
        'delete_private_products'  => true,
        'delete_published_products' => true,
        'read_product'             => true,
        'read_private_products'    => true,
        'manage_product_terms'     => true,
        'edit_product_terms'       => true,
        'delete_product_terms'     => true,
        'assign_product_terms'     => true,
        'manage_categories'        => true,
        'delete_attributes'        => true,
        'edit_attributes'          => true,
        'edit_others_attributes'   => true,
        'publish_attributes'       => true,
        'read_private_attributes'  => true,
    );

    add_role('product_manager', 'مدیر محصول', $capabilities);
}

add_action('init', 'create_product_manager_role');





function custom_menu_item_image_fields($item_id, $item, $depth, $args, $id) {
    $image = get_post_meta($item_id, '_menu_item_image', true);
    ?>
    <p class="description description-wide">
        <label for="edit-menu-item-image-<?php echo $item_id; ?>">
            <?php _e('Image'); ?><br>
            <input type="hidden" id="edit-menu-item-image-<?php echo $item_id; ?>" class="widefat code edit-menu-item-custom" name="menu-item-image[<?php echo $item_id; ?>]" value="<?php echo esc_attr($image); ?>" />
            <button class="button button-secondary select-menu-item-image" data-item-id="<?php echo $item_id; ?>"><?php _e('Select Image'); ?></button>
            <span class="menu-item-image-preview"><?php if ($image) {
                                                        echo '<img src="' . esc_url($image) . '" style="max-width: 50px; max-height: 50px;" />';
                                                    } ?></span>
        </label>
    </p>
<?php
}
add_action('wp_nav_menu_item_custom_fields', 'custom_menu_item_image_fields', 10, 5);

function custom_menu_item_image_update($menu_id, $menu_item_db_id) {
    if (isset($_POST['menu-item-image'][$menu_item_db_id])) {
        $image_url = $_POST['menu-item-image'][$menu_item_db_id];
        update_post_meta($menu_item_db_id, '_menu_item_image', $image_url);
    } else {
        delete_post_meta($menu_item_db_id, '_menu_item_image');
    }
}
add_action('wp_update_nav_menu_item', 'custom_menu_item_image_update', 10, 2);


function custom_menu_item_image_script() {
?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('.select-menu-item-image').on('click', function(e) {
                e.preventDefault();
                var button = $(this);
                var itemId = button.data('item-id');
                var customUploader = wp.media({
                        title: 'Select Image',
                        button: {
                            text: 'Use this image'
                        },
                        multiple: false
                    })
                    .on('select', function() {
                        var attachment = customUploader.state().get('selection').first().toJSON();
                        $('#edit-menu-item-image-' + itemId).val(attachment.url);
                        button.next('.menu-item-image-preview').html('<img src="' + attachment.url + '" style="max-width: 50px; max-height: 50px;" />');
                    })
                    .open();
            });
        });
    </script>
<?php
}
add_action('admin_footer', 'custom_menu_item_image_script');



function custom_enqueue_media_uploader() {
    // Only enqueue on the admin pages where the menu is edited
    $screen = get_current_screen();
    if (strpos($screen->base, 'nav-menus') !== false) {
        wp_enqueue_media();
        wp_enqueue_script('custom-menu-item-image-script', get_template_directory_uri() . '/js/custom-menu-item-image.js', array('jquery'), null, true);
    }
}
add_action('admin_enqueue_scripts', 'custom_enqueue_media_uploader');



function custom_menu_item_image($title, $item, $args, $depth) {
    if ($args->theme_location == 'mobile_menu') {
        $image_url = get_post_meta($item->ID, '_menu_item_image', true);
        if (!empty($image_url)) {
            $title = '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($item->title) . '" class="menu-item-image" />' . $title;
        }
    }
    return $title;
}
add_filter('nav_menu_item_title', 'custom_menu_item_image', 10, 4);


function send_ticket_notification($ticket_id) {
    $admin_email = get_option('admin_email');
    $subject = 'تیکت جدید ثبت شد';
    $ticket_link = home_url() . '/my-account/tickets/' . $ticket_id;
    $message = 'تیکت جدیدی با شماره ' . $ticket_id . ' ثبت شد. لطفاً آن را بررسی کنید.<br>';
    $message .= 'لینک تیکت: <a href="' . $ticket_link . '">' . $ticket_link . '</a>';
    $headers = array('Content-Type: text/html; charset=UTF-8');

    wp_mail($admin_email, $subject, $message, $headers);
}
