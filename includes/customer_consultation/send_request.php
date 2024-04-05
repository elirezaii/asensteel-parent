<?php

add_action('wp_ajax_send_customer_consultation_request', 'send_customer_consultation_request');
add_action('wp_ajax_nopriv_send_customer_consultation_request', 'send_customer_consultation_request');

function send_customer_consultation_request() {
    $data = $_POST['data'];
    $status = true;
    $message = 'در خواست شما با موفقیت ثبت شد کارشناسان ما به زودی با شما تماس خواهند گرفت';

    $validation_result = array(
        'status' => $status,
        'message' => $message,
    );

    // Mobile validation
    $validation_result = apply_filters('custom_validate', $validation_result, $data);
    if (is_bool($validation_result['status'])) {
        $status = $validation_result['status'];
    }
    if ($validation_result['message']) {
        $message = $validation_result['message'];
    }

    if ($status) {
        $new_request = array(
            'post_title' => @esc_attr($data['mobile']),
            'post_status' => 'publish',
            'post_type' => 'consultation'
        );

        $request_id = wp_insert_post($new_request);

        if (!is_wp_error($request_id)) {
            // If successful
            do_action('successful_request_action', $request_id, $data);
        } else {
            // If an error occurred
            // Action related to an error in request insertion
        }
    }

    wp_send_json(
        [
            'status' => $status,
            'message' => $message,
        ],
        200
    );
}

// Mobile validation filter
function validate_mobile_filter($validation_result, $data) {
    $mobile = isset($data['mobile']) ? $data['mobile'] : null;
    if (!empty($mobile)) {
        if (!validatePhoneNumber($mobile)) {
            // Invalid mobile number
            $validation_result['status'] = false;
            $validation_result['message'] = 'فرمت شماره موبایل اشتباه است';
        }
    } else {
        $validation_result['status'] = false;
        $validation_result['message'] = 'شماره موبایل نمی تواند خالی باشد';
    }
    return $validation_result;
}
// Define a filter for mobile validation
add_filter('custom_validate', 'validate_mobile_filter', 10, 2);


function send_sms_to_customer($request_id, $data) {
    $mobile = $data['mobile'];
    $kavenegarApi = new KavenegarApi(API_KAVEH_NEGAR);
    $result = $kavenegarApi->VerifyLookup($mobile, '03138031000', null, null, 'CustomerRequest');
}
add_action('successful_request_action', 'send_sms_to_customer', 10, 2);


function send_sms_to_admin($request_id, $data) {
    $mobile = $data['mobile'];
    $kavenegarApi = new KavenegarApi(API_KAVEH_NEGAR);
    $result = $kavenegarApi->VerifyLookup('09136849865', $mobile, null, null, 'CustomerRequestSendToExpert');
}
add_action('successful_request_action', 'send_sms_to_admin', 10, 3);


function save_meta_consultation_request($request_id, $data) {
    update_post_meta($request_id, 'mobile', $data['mobile']);
}
add_action('successful_request_action', 'save_meta_consultation_request', 10, 4);




//send request Pop-up 
$action_quick_price_inquiry = "action_quick_price_inquiry";
function func_quick_price_inquiry() {
    $mobile = sanitize_text_field($_POST['mobile']);
    $email = sanitize_text_field($_POST['email']);
    $displayname = sanitize_text_field($_POST['displayname']);
    $description = sanitize_text_field($_POST['description']);
    $receive_notifications_inquiry = sanitize_text_field($_POST['receive_notifications_inquiry']);
    $result = [
        "success" => true,
    ];


    if (isset($mobile) && !empty($mobile)) {
        if (!validatePhoneNumber($mobile)) {
            // Invalid mobile number
            $result = [
                "success" => false,
                "message" => "فرمت شماره موبایل اشتباه است",
            ];
        }
    } else {
        $result = [
            "success" => false,
            "message" => " شماره موبایل نمی تواند خالی باشد",
        ];
    }

    if (isset($_POST['displayname']) && !empty($_POST['displayname'])) {
        $len = mb_strlen($displayname, 'utf-8');
        if (!($len > 2 && $len < 400)) {
            $result = [
                "success" => false,
                "message" => 'نام نمایشی شما باید بیشتر از 2 کاراکتر و کمتر از 400 کاراکتر باشد',
            ];
        }
    } else {
        $result = [
            "success" => false,
            "message" => 'نام نمایشی نمی تواند خالی باشد',
        ];
    }

    if ($result['success']) {
        $key = "transient_send_request_inquiry_" . get_user_ip();
        $get_transient = get_transient($key);
        if (false === $get_transient) {
            set_transient($key, true, 60 * 1);

            $new_request = array(
                'post_title' => @esc_attr($mobile),
                'post_status' => 'publish',
                'post_type' => 'consultation'
            );
            $request_id = wp_insert_post($new_request);
            update_post_meta($request_id, 'mobile', $mobile);
            update_post_meta($request_id, 'displayname', $displayname);
            update_post_meta($request_id, 'description', $description);

            if (!empty($description)) {
                $len = mb_strlen($description, 'utf-8');
                if (($len > 4 && $len < 100)) {
                    update_post_meta($request_id, 'description', $description);
                }
            }
            if (!empty($receive_notifications_inquiry)) {
                $len = mb_strlen($receive_notifications_inquiry, 'utf-8');
                if (($len > 4 && $len < 100)) {
                    update_post_meta($request_id, 'receive_notifications_inquiry', $receive_notifications_inquiry);
                }
            }
            if (is_email($email)) {
                update_post_meta($request_id, 'email', $email);
            }

            send_email_request_record($request_id);

            //start files
            if ($_FILES['file_attachment']) {
                $list_file = [$_FILES['file_attachment']];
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

                foreach ($list_file as $key => $item) {
                    $file_format = $item['type'];
                    $file_size = $item["size"];;
                    if (($file_size < $size_support) && in_array($file_format, $allowedExts)) {

                        $filenamepart = explode('.', $item['name']);
                        $newfilename = $filenamepart[0] . uniqid() . '.' . end($filenamepart);
                        $newaddresspath = $year_month_dir . $newfilename;

                        move_uploaded_file($item['tmp_name'], "$newaddresspath");

                        //save data insert post
                        $final_url = extractPathAfterKeyword($newaddresspath, "wp-content");
                        update_post_meta($request_id, 'address_file', $final_url);
                    }
                }
            }

            $result = [
                '$request_id', $request_id,
                "success" => true,
                "message" => "درخواست شما با موفقیت ثبت شد کارشناسان ما به در اسرع وقت با شما تماس خواهند گرفت",
            ];
        } else {
            $result = [
                "success" => false,
                "message" => "شما قبلاً درخواست ثبت کرده اید. لطفاً " . get_remaining_time($key) . " ثانیه دیگر تا ثبت درخواست بعدی منتظر بمانید.",
            ];
        }
    }


    wp_send_json($result, 200);
}
add_action("wp_ajax_{$action_quick_price_inquiry}", 'func_quick_price_inquiry');
add_action("wp_ajax_nopriv_{$action_quick_price_inquiry}", 'func_quick_price_inquiry');




//show link file in edit post consultation
add_action('edit_form_after_title', 'display_custom_meta_as_link');
function display_custom_meta_as_link() {
    global $post;

    // Check if the current post type is 'consultation'
    if ($post->post_type === 'consultation') {
        // Replace 'meta_key' with your actual meta key
        $address_file = get_field('address_file', $post->ID);
        // If meta value is found, display it as a link
        if (!empty($address_file)) {
            $address_file = home_url() . "/" . $address_file;
            $file_info = pathinfo($address_file);
            $file_extension = $file_info['extension'];
            $filename = basename($address_file);
?>
            <div id="postimagediv" class="postbox ">
                <div class="postbox-header">
                    <h2 class="hndle ui-sortable-handle">فایل ضمیمه شده</h2>
                </div>
                <div class="inside">
                    <p class="hide-if-no-js"><a href="<?= @esc_url($address_file) ?>" download=""><?= @esc_attr($filename) ?></a></p>
                    <p class="hide-if-no-js">فرمت فایل : <?= @esc_attr($file_extension) ?></a></p>
                </div>
            </div>
<?php
        }
    }
}
