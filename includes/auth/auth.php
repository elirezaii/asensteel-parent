<?php
define('VERIFICATION_CODE', 'verification_code');
define('MOBILE_SEND_CODE', 'mobile_send_code_login');
define('VERIFICATION_CODE_TIME', 'verification_code_time');
define('USER_PHONE_NUMBER', 'user_phone_number');


//function
function get_user_ip() {
    if (isset($_SERVER['REMOTE_ADDR'])) {
        $user_ip = sanitize_text_field($_SERVER['REMOTE_ADDR']);
        return $user_ip;
    } else {
        return;
    }
}


function send_code_mobile($mobile) {
    // if (API_KAVEH_NEGAR === null) {
    //     return [
    //         "success" => false,
    //         "msg" => "API_KAVEH_NEGAR خالی است ",
    //     ];
    // }
    $key = "transient_login_" . $mobile;
    $get_transient = get_transient($key);
    if (false === $get_transient) {
        $code = rand(1000, 9999);
        $result = send_sms_rastaksms(["$mobile"],  7,  ['code' => "$code"]);
        if ($result) {
            $_SESSION[VERIFICATION_CODE] = $code;
            $_SESSION[MOBILE_SEND_CODE] = $mobile;
            set_transient($key, true, 60 * 2);

            return [
                "success" => true,
                "msg" => "کد تایید برای شما ارسال شد ",
            ];
        } else {
            return [
                "success" => false,
                "msg" => "مشکلی در ارسال کد تایید برای شما به وجود آمده است. لطفا بعدا تلاش فرمائید ",
            ];
        }
    } else {
        return [
            "success" => false,
            "msg" => "شما قبلاً کد تایید درخواست کرده‌اید. لطفاً " . get_remaining_time($key) . " ثانیه دیگر منتظر بمانید.",
        ];
    }
}

function login_user_by_code($code) {
    $mobile = $_SESSION[MOBILE_SEND_CODE];
    $result = [
        "success" => true,
    ];
    if (empty($mobile)) {
        $result = [
            "success" => false,
            "msg" => "شماره موبایل وارد نشده است",
        ];
    }
    $key = "transient_login_" . $_SESSION[MOBILE_SEND_CODE];
    $get_transient = get_transient($key);
    if (false === $get_transient) {
        $result = [
            "success" => false,
            "msg" => "کد تایید منقضی شده است. لطفاً دوباره اقدام کنید",
        ];
    }

    if (intval($code) !== $_SESSION[VERIFICATION_CODE]) {
        $result = [
            "success" => false,
            "msg" => "کد وارد شده اشتباه است",
        ];
    }

    if ($result['success'] == true) {
        $user_name = "user_" . $mobile;
        $args = array(
            'meta_key'     => USER_PHONE_NUMBER,
            'meta_value'   => $mobile,
            'meta_compare' => '=',
        );
        $user_query = new WP_User_Query($args);
        if (isset($user_query->get_results()[0]->data->ID)) {
            $user_id = $user_query->get_results()[0]->data->ID;
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);

            $result = [
                "success" => true,
                "msg" => "خوش آمدید",
                "type" => "login",
            ];
        } else {
            $user_id = wp_insert_user([
                'user_login' => apply_filters('pre_user_login', $user_name),
                'user_pass' => apply_filters('pre_user_pass', wp_generate_password()),
                'first_name' => apply_filters('pre_user_first_name', "نام "),
                'last_name' => apply_filters('pre_user_last_name', "نام خانوادگی"),
                'display_name' => apply_filters('pre_user_display_name', "نام نمایشی شما"),
            ]);
            if (is_wp_error($user_id)) {
                $result = [
                    "success" => false,
                    "msg" => "مشکلی در ثبت نام وجود دارد",
                ];
            } else {
                update_user_meta($user_id, USER_PHONE_NUMBER, $mobile);
                wp_set_current_user($user_id);
                wp_set_auth_cookie($user_id);
                $result = [
                    "success" => true,
                    "msg" => "خوش آمدید",
                    "type" => "register",
                ];
            }
        }
    }
    return $result;
}

function login_user_by_password($password) {
    $mobile = $_SESSION[MOBILE_SEND_CODE];
    $result = [
        "success" => true,
    ];
    if (empty($mobile)) {
        $result = [
            "success" => false,
            "msg" => "شماره موبایل وارد نشده است",
        ];
    }
    if ($result['success'] == true) {
        $user_name = "user_" . $mobile;
        $args = array(
            'meta_key'     => USER_PHONE_NUMBER,
            'meta_value'   => $mobile,
            'meta_compare' => '=',
        );
        $user_query = new WP_User_Query($args);
        if (isset($user_query->get_results()[0]->data->ID)) {
            $user = $user_query->get_results()[0]->data;
        }
    }

    if (!isset($user) && empty($user)) {
        $result = [
            "success" => false,
            "msg" => "کاربری با این مشخصات در سیستم یافت نشد ",
        ];
    }
    if ($result['success'] == true) {
        $user = wp_authenticate_username_password(null, $user->user_login, $password);
        if (is_wp_error($user)) {
            $result =  [
                "success" => false,
                "msg" => "شماره موبایل یا رمز عبور اشتباه است ",
            ];
        } else {
            $login_resault = wp_signon([
                'user_login' => $user->user_login,
                'user_password' => $password,
                'remember' => false,
            ]);
            if (is_wp_error($login_resault)) {
                $result =  [
                    'success' => false,
                    'msg' => 'در حال حاضر امکان ورود به سایت وجود ندارد',
                ];
            } else {
                $result =  [
                    'success' => true,
                    'msg' => 'عملیات ورود با موفقیت انجام شد',
                ];
            }
        }
    }
    return $result;
}


//ajax
$send_code_mobile = "send_code_mobile";
$verification_code = "verification_code";
$verification_pass = "verification_pass";
$send_code_again = "send_code_again";
$record_mobile_login = "record_mobile_login";

function record_mobile_login($mobile) {
    if (!isset($mobile) && empty($mobile)) {
        $result =  [
            "success" => false,
            "msg" => "شماره موبایل نمی تواند خالی باشد",
        ];
    } else {
        if (!validatePhoneNumber($mobile)) {
            $result =  [
                "success" => false,
                "msg" => "فرمت شماره موبایل اشتباه است",
            ];
        } else {
            $_SESSION[MOBILE_SEND_CODE] = $mobile;
            $result =  [
                "success" => true,
                "msg" => "شماره همراه ثبت شد",
            ];
        }
    }

    return $result;
}

function record_mobile_login_action() {
    $mobile = sanitize_text_field($_POST['data']['mobile']);
    $result = record_mobile_login($mobile);

    wp_send_json($result, 200);
}
add_action("wp_ajax_nopriv_{$record_mobile_login}", 'record_mobile_login_action');


function send_code_mobile_action() {
    $result =  [
        "success" => true,
        "msg" => "کد تایید با موفقیت ارسال شد",
    ];
    $result = record_mobile_login($_POST['data']['mobile']);
    if ($result['success']) {
        $mobile = $_SESSION[MOBILE_SEND_CODE];
        if (!empty($mobile)) {
            $result = send_code_mobile($mobile);
        }
    }


    wp_send_json($result, 200);
}
add_action("wp_ajax_nopriv_{$send_code_mobile}", 'send_code_mobile_action');


function verification_code_action() {
    $code = $_POST['data']['code'] ?? null;
    $result = [
        'success' => true
    ];
    if (!empty($_SESSION[MOBILE_SEND_CODE]) && !empty($code)) {
        $result = login_user_by_code($code);
    }
    wp_send_json($result, 200);
}
add_action("wp_ajax_nopriv_{$verification_code}", 'verification_code_action');

function verification_pass() {
    $password = $_POST['data']['password'] ?? null;
    if (!empty($password)) {
        $result = login_user_by_password($password);
    } else {
        $result = [
            'success' => false,
            'msg' => 'پسورد خالی است',
        ];
    }
    wp_send_json($result, 200);
}
add_action("wp_ajax_nopriv_{$verification_pass}", 'verification_pass');


function send_code_again() {
    $mobile = $_SESSION[MOBILE_SEND_CODE];
    $key = "transient_login_" . $mobile;
    $get_transient = get_transient($key);
    if (false === $get_transient) {
        $result = send_code_mobile($mobile);
    } else {
        $result = [
            "success" => false,
            "msg" => "شما قبلاً کد تایید درخواست کرده‌اید. لطفاً " . get_remaining_time($key) . " ثانیه دیگر منتظر بمانید.",
        ];
    }
    wp_send_json($result, 200);
}
add_action("wp_ajax_nopriv_{$send_code_again}", 'send_code_again');



//filter & action
// function restrict_wp_admin() {
//     if (is_admin() && is_user_logged_in() && !current_user_can('administrator') && !(defined('DOING_AJAX') && DOING_AJAX)) {
//         $user = wp_get_current_user();
//         if (in_array('subscriber', (array) $user->roles)) {
//             wp_redirect(home_url() . "/my-account");
//             exit;
//         }
//     }
// }
// add_action('init', 'restrict_wp_admin');


add_filter('show_admin_bar', 'hide_admin_bar_for_subscribers');

function hide_admin_bar_for_subscribers($show) {
    if (is_user_logged_in()) {
        $user = wp_get_current_user();
        if (in_array('subscriber', $user->roles)) {
            return false;
        }
    }

    return $show;
}

function get_remaining_time($key) {
    $value = get_transient($key);
    if (!$value) {
        return false;
    }
    $expiration = get_option('_transient_timeout_' . $key);
    $current_time = time();
    $remaining_time = $expiration - $current_time;

    return $remaining_time;
}

add_action('init', 'action_save_password_register');

function action_save_password_register() {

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
}
