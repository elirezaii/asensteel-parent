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
    wp_enqueue_style('styles', THEME_URL . "/assets/css/styles.css");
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

function validatePassword($input_str) {
    $regex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[0-9])(?=.{8,})/';

    return preg_match($regex, $input_str);
}

function get_list_calculate_weight() {
    return [
        'rebar' => [
            'title' => 'محاسبه وزن میلگرد',
            'formula' => '((((((a / 2)*(a / 2))*b)*3.14)*7.8)/1000)*c',
            'items' => [
                'product_diameter' => [
                    'next' => 'میلیمتر',
                    'name' => 'قطر (سایز)',
                    'placeholder' => '12',
                    'symbol' => 'a',
                ],
                'product_length' => [
                    'next' => 'متر',
                    'name' => 'طول (h)',
                    'placeholder' => '6',
                    'symbol' => 'b',
                ],
                'product_count' => [
                    'name' => 'تعداد',
                    'next' => '',
                    'placeholder' => '2',
                    'symbol' => 'c',
                ],
            ]
        ],
        'profile' => [
            'title' => 'محاسبه وزن پروفیل',
            'formula' => '((((((z+y)*2)*c)*b)*7.85)*d)/1000',
            'items' => [
                'product_clip_length' => [
                    'name' => ' طول مقطع ',
                    'next' => 'میلیمتر',
                    'placeholder' => '10',
                    'symbol' => 'z',
                ],
                'product_show_clip' => [
                    'name' => ' عرض مقطع ',
                    'next' => 'میلیمتر',
                    'placeholder' => '25',
                    'symbol' => 'y',
                ],
                'product_length' => [
                    'name' => ' طول شاخه ',
                    'next' => 'متر',
                    'placeholder' => '6',
                    'symbol' => 'b',
                ],
                'product_thickness' => [
                    'name' => 'ضخامت',
                    'next' => 'میلیمتر',
                    'placeholder' => '1.25',
                    'symbol' => 'c',
                ],
                'product_count' => [
                    'name' => 'تعداد',
                    'next' => '',
                    'placeholder' => '2',
                    'symbol' => 'd',
                ],
            ]
        ],
        'pipe' => [
            'title' => 'محاسبه وزن لوله',
            'formula' => '(a*b*(c / 6)*147*d)/1000',
            'items' => [
                'product_diameter' => [
                    'name' => 'قطر',
                    'next' => 'میلیمتر',
                    'placeholder' => '10',
                    'symbol' => 'a',
                ],
                'product_thickness' => [
                    'name' => 'ضخامت',
                    'next' => 'میلیمتر',
                    'placeholder' => '1',
                    'symbol' => 'b',
                ],
                'product_length' => [
                    'name' => 'طول (h)',
                    'next' => 'متر',
                    'placeholder' => '6',
                    'symbol' => 'c',
                ],
                'product_count' => [
                    'name' => 'تعداد',
                    'next' => '',
                    'placeholder' => '2',
                    'symbol' => 'd',
                ],
            ]
        ],
        'sheet' => [
            'title' => 'محاسبه وزن ورق',
            'formula' => '(a*b*c*7.85)*d',
            'items' => [
                'product_length' => [
                    'name' => 'طول ورق ',
                    'next' => 'متر',
                    'placeholder' => '2',
                    'symbol' => 'a',
                ],
                'product_thickness' => [
                    'name' => 'عرض ورق',
                    'next' => 'متر',
                    'placeholder' => '0.66',
                    'symbol' => 'b',
                ],
                'product_size' => [
                    'name' => 'ضخامت',
                    'next' => '',
                    'placeholder' => '0.3',
                    'symbol' => 'c',
                ],
                'product_count' => [
                    'name' => 'تعداد',
                    'next' => '',
                    'placeholder' => '2',
                    'symbol' => 'd',
                ],
            ]
        ],
        'corner' => [
            'title' => 'محاسبه وزن نبشی',
            'formula' => '((a*2*b*c*7.86)/1000)*d',
            'items' => [
                'product_length' => [
                    'name' => 'سایز',
                    'next' => 'میلیمتر',
                    'placeholder' => '50',
                    'symbol' => 'a',
                ],
                'product_thickness' => [
                    'name' => 'ضخامت',
                    'next' => 'میلیمتر',
                    'placeholder' => '5',
                    'symbol' => 'b',
                ],
                'product_size' => [
                    'name' => 'طول (h)',
                    'next' => 'متر',
                    'placeholder' => '6',
                    'symbol' => 'c',
                ],
                'product_count' => [
                    'name' => 'تعداد',
                    'next' => '',
                    'placeholder' => '2',
                    'symbol' => 'd',
                ],
            ]
        ],
        'girder' => [
            'title' => 'محاسبه وزن تیرآهن',
            'formula' => 'a*b',
            'items' => [
                'product_size' => [
                    'name' => 'سایز',
                    'placeholder' => '8',
                    'symbol' => 'a',
                ],
                'product_length' => [
                    'name' => 'طول (h)',
                    'next' => 'متر',
                    'placeholder' => '12',
                    'symbol' => 'b',
                ],
                'product_count' => [
                    'name' => 'تعداد',
                    'next' => '',
                    'placeholder' => '2',
                    'symbol' => 'c',
                ],
            ]
        ],
    ];
}

if (is_user_logged_in()) {
    if (isset($_POST['password']) && !empty($_POST['password'])) {
        $password = $_POST['password'];
        $user_id = get_current_user_id();

        if (isset($_POST['displayname']) && !empty($_POST['displayname'])) {
            $data = $_POST['displayname'];
            $len = mb_strlen($data, 'utf-8');
            if ($len > 2 && $len < 200) {
                wp_update_user(array('ID' => $user_id, 'display_name' => $data));
                wp_update_user(array('ID' => $user_id, 'display_name' => $data));
                $success[] = ' نام نمایشی بروزرسانی شد ';
            } else {
                $errors[] = 'نام نمایشی شما باید بیشتر از 4 کاراکتر و کمتر از 100 کاراکتر باشد';
            }
        }

        if (checkPasswordStrength($password)) {
            wp_set_password($password, $user_id);
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);
            header("Refresh:0");
        }
    }
}

function checkPasswordStrength($password) {
    $lengthRegex = '/^.{8,100}$/';
    $numberRegex = '/\d/';
    $specialCharRegex = '/[!@#$%^&*()_+\-=\[\]{};\'":\\\\|,.<>\/?]/';
    $lowercaseRegex = '/[a-z]/';
    $uppercaseRegex = '/[A-Z]/';

    $strength = 0;
    $classList = array();

    if (preg_match($lengthRegex, $password)) {
        $strength++;
        $classList[] = "lengthRegex";
    }
    if (preg_match($numberRegex, $password)) {
        $strength++;
        $classList[] = "numberRegex";
    }
    if (preg_match($lowercaseRegex, $password)) {
        $strength++;
        $classList[] = "lowercaseRegex";
    }
    if (preg_match($uppercaseRegex, $password)) {
        $strength++;
        $classList[] = "uppercaseRegex";
    }

    return $strength == 4;
}


$action_quick_price_inquiry = "action_quick_price_inquiry";
//ajax pic_upload_panel
function func_quick_price_inquiry() {


    $mobile = sanitize_text_field($_POST['mobile']);
    if (isset($mobile) && !empty($mobile)) {
        if (!validatePhoneNumber($mobile)) {
            // Invalid mobile number
            $validation_result['status'] = false;
            $validation_result[]['message'] = 'فرمت شماره موبایل اشتباه است';
        }
    } else {
        $validation_result['status'] = false;
        $validation_result[]['message'] = 'شماره موبایل نمی تواند خالی باشد';
    }

    $displayname = sanitize_text_field($_POST['displayname']);
    if (isset($_POST['displayname']) && !empty($_POST['displayname'])) {
        $len = mb_strlen($displayname, 'utf-8');
        if (!($len > 4 && $len < 100)) {
            $validation_result['status'] = false;
            $validation_result[]['message'] = 'نام نمایشی شما باید بیشتر از 4 کاراکتر و کمتر از 100 کاراکتر باشد';
        }
    } else {
        $validation_result['status'] = false;
        $validation_result[]['message'] = 'نام نمایشی نمی تواند خالی باشد';
    }

    if ($validation_result['status']) {

        if ($_FILES) {
            //support formats
            $allowedExts = [
                "image/png",
                "image/jpeg",
                "image/JPG",
                "image/gif",
                "application/pdf",
                "application/msword",
                "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "text/plain",
                "application/vnd.ms-excel",
                "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                "text/csv"
            ];

            $size_support = 1000000;

            $upload_dir = wp_upload_dir();
            $pathDir = "quick_price_inquiry/";
            $filepath = $upload_dir['basedir'] . '/' . $pathDir;
            $fileurl = $upload_dir['baseurl'] . '/' . $pathDir;

            if (!file_exists($filepath)) {
                wp_mkdir_p($filepath);
            }

            // Getting the current year and month
            $current_year = date("Y");
            $current_month = date("m");

            // Creating the directory path based on the current year and month
            $year_month_dir = $filepath . $current_year . '/' . $current_month . '/';

            // Creating the directory based on the current year and month if it doesn't exist
            if (!file_exists($year_month_dir)) {
                wp_mkdir_p($year_month_dir);
            }

            foreach ($_FILES as $key => $item) {
                $file_format = $item['type'];
                $file_size = $item["size"];;
                if (($file_size < $size_support) && in_array($file_format, $allowedExts)) {

                    $filenamepart = explode('.', $item['name']);
                    $newfilename = $filenamepart[0] . uniqid() . '.' . end($filenamepart);
                    $newaddresspath = $year_month_dir . $newfilename;

                    move_uploaded_file($item['tmp_name'], "$newaddresspath");
                }
            }
        }
    }


    wp_send_json([
        'success' => "true",
        "_POST" => $_POST,
        "_FILES" => $_FILES,

    ], 200);
}

add_action("wp_ajax_{$action_quick_price_inquiry}", 'func_quick_price_inquiry');
