<?php
function post_assets_enqueue() {
    if (is_singular('post')) {
        wp_enqueue_script('Print', THEME_URL . '/includes/post/assets/js/printThis.js', array('jquery'), null, true);
    }
}

add_action('wp_enqueue_scripts', 'post_assets_enqueue');
function humanTiming($time_main) {

    $time = current_time('timestamp') - $time_main; // to get the time since that moment
    $time = ($time < 1) ? 1 : $time;
    $tokens = array(
        31536000 => 'سال ',
        2592000 => 'ماه ',
        604800 => 'هفته ',
        86400 => 'روز ',
        3600 => 'ساعت ',
        60 => 'دقیقه ',
        1 => 'ثانیه ',
    );

    if ($time < 2592000) {

        foreach ($tokens as $unit => $text) {
            if ($time < $unit) {
                continue;
            }

            $numberOfUnits = floor($time / $unit);
            return $numberOfUnits . ' ' . $text . (($numberOfUnits > 1) ? '' : '') . 'پیش';
        }
    } else {
        return date_i18n('j F Y', $time_main);
    }
}

function reading_time($id) {
    $content = get_post_field('post_content', $id);
    $word_count = strip_tags($content);
    $word_count = count(preg_split('~[^\p{L}\p{N}\']+~u', $word_count));
    $readingtime = ceil($word_count / 200);
    return $readingtime;
}

function query_generator_home($post_type, $per_page, $tax, $item) {
    $args = array(
        'post_type'      => $post_type,
        'posts_per_page' => $per_page,
        'order'          => 'DESC',
        'post_status'    => 'publish',
    );
    if ($item['type'] == 'selected') {
        $args['post__in'] = $item['selected'];
    }
    if ($item['type'] == 'category') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => $tax,
                'field' => 'term_id',
                'terms' => $item['category'],
            )
        );
    }
    $query_post = new WP_Query($args);
    return $query_post;
}



add_filter('the_content', 'add_id_heading_content');
function add_id_heading_content($content) {
    global $post;
    if (is_single()) {
        // Add ID to heading
        $content = preg_replace_callback('/<h([1-3])[^>]*>(.*)<\/h([1-3])>/msU', function ($matches) {
            static $i = 1;
            $title = $matches[2];
            return '<h' . $matches[1] . ' id="section-' . $i++ . '">' . $title . '</h' . $matches[1] . '>';
        }, $content);
    }
    return $content;
}

add_filter('the_content', 'filter_scroll_heading_content');
function filter_scroll_heading_content($content) {
    global $post;
    if (is_single()) {
        // Make Help Box by headings
        $re = '/<h([1-3])[^>]*>(.*)<\/h([1-3])>/msU';
        preg_match_all($re, $content, $matches, PREG_SET_ORDER, 0);
        if (is_array($matches) && !empty($matches)) {
            $help_heading = '<div class="bg-[#f5f7f7] rounded-2xl px-8 py-7 mb-14 box-table-contents a-xl:mb-5 a-md:p-5"><div class="flex items-center justify-between cursor-pointer box-head"><span class="flex items-center gap-6 text-[14px] text-[#233564] font-bold"><i class="icon-menu text-[15px] text-[#233564]"></i>فهرست عناوین</span><i class="icon-arrow-btn text-[#233564] text-[6px] rounded-[10px] bg-[#ffffff] w-8 h-8 flex items-center justify-center cursor-pointer"></i></div><ul class="ListScrollContentTitle pt-5">';
            $help_heading_2 = '<div class="pr-11 absolute min-w-[300px] max-w-[300px] box-table-contents-sticky left-0 -translate-x-full a-xl:hidden  a-xl:p-0"><span class="flex items-center gap-4 mb-5 text-[14px] text-[#233564]"><i class="icon-menu text-[15px]"></i>فهرست عناوین</span><ul class="flex flex-col gap-3">';
            $i = 1;
            foreach ($matches as $heading) {
                $num = $i++;
                $help_heading .= "<li class=''>";
                $help_heading .= "<a href='#section-" . $num . "'  class='text-[15px] text-[#233564] font-bold'>";
                $help_heading .= "<span class='line-clamp-1'>";
                $help_heading .= $heading[2];
                $help_heading .= "</span>";
                $help_heading .= "</a>";
                $help_heading .= "</li>";

                $help_heading_2 .= "<li class=''>";
                $help_heading_2 .= "<a href='#section-" . $num . "'  class='text-[14px] text-[#233564] font-bold border border-[#e1efef] rounded-[9px] px-3 py-[10px] w-full flex'>";
                $help_heading_2 .= "<span class='line-clamp-1'>";
                $help_heading_2 .= $heading[2];
                $help_heading_2 .= "</span>";
                $help_heading_2 .= "</a>";
                $help_heading_2 .= "</li>";
            }
            $help_heading .= "</ul></div>";
            $help_heading_2 .= "</ul></div>";
        }
        add_action('single_help_post', function () use ($help_heading) {
            echo $help_heading;
        });
        add_action('single_help_post_2', function () use ($help_heading_2) {
            echo $help_heading_2;
        });
    }
    remove_filter('the_content', 'filter_scroll_heading_content');
    return $content;
}



add_action('wp_ajax_set_post_like', 'set_post_like');
add_action('wp_ajax_nopriv_set_post_like', 'set_post_like');
function set_post_like() {
    $post_id = isset($_POST['post_id']) && !empty($_POST['post_id']) && is_numeric($_POST['post_id']) ? $_POST['post_id'] : null;
    if ($post_id) {
        $status = $_POST['status'] == 'like' ? 'like' : 'dislike';
        if (isset($_SERVER['REMOTE_ADDR'])) {
            $user_ip = sanitize_text_field($_SERVER['REMOTE_ADDR']);
        } else {
            return;
        }

        // Combine post ID & IP to form unique key
        $key = 'post_' . $status . '_like' . '_' . $user_ip . '_post_' . $post_id;

        // Get transient and store in variable
        $visited = get_transient($key);

        // Check if the Post ID/IP ($key) address is currently stored as a transient
        if (false === $visited) {
            // Store the unique key, Post ID & IP address for 12 hours if it does not exist
            set_transient($key, true, 60 * 60 * 24);

            // Now run post views function
            $count_key = 'post_' . $status;
            $count = get_post_meta($post_id, $count_key, true);

            if ($count === '') {
                // If the count doesn't exist, initialize it
                update_post_meta($post_id, $count_key, 1);
            } else {
                // Increment the count
                $count++;
                update_post_meta($post_id, $count_key, $count);
            }
            $message = 'رای شما با موفقیت ثبت شد ';
        } else {
            $message = 'رای شما ثبت شده است ';
        }
    }
    wp_send_json(
        array(
            'message' => @$message,
            'count' => count_post_like($post_id, $status)
        ),
        $post_id ?? 200
    );
}
function count_post_like($id = null, $status = 'like') {
    $id = $id ?? get_the_ID();
    $count_key = 'post_' . $status;
    $count = get_post_meta($id, $count_key, true);

    // Return zero if post_views is not set or is empty
    return $count !== '' ? $count : 0;
}

//ajax fav,like => post,comment,product 
$action_user_list_id_count = "action_user_list_id_count";

function func_user_list_id_count() {
    if (is_user_logged_in()) {
        $result = generate_list_item_user($_POST['id'], $_POST['type'], $type_click = 'fav');
        $msg = $result['msg'];
        $status = $result['status'];
    } else {
        $msg = "لطفا ابتدا وارد شوید";
    }

    wp_send_json([
        'success' => "true",
        "msg" => $msg,
        "status" => $status

    ], 200);
}
add_action("wp_ajax_{$action_user_list_id_count}", 'func_user_list_id_count');


function generate_list_item_user($post_id, $type = 'post', $type_click = 'fav') {
    $current_user_id = get_current_user_id();
    $list_id_user = [];
    $has_count = true;

    if (isset($post_id)) {
        $id_item = intval($post_id);
        if ($type == "comment") {
            $func_update = "update_comment_meta";
            $func_get = "get_comment_meta";
            $type = 'comment';
        } elseif ($type == "post") {
            $func_update = "update_post_meta";
            $func_get = "get_post_meta";
            $type = get_post_type($id_item);
        }

        if ($type_click == 'save') {
            $name_meta = 'wp_list_save_';
        } else {
            $name_meta = 'wp_list_fav_';
        }

        $is_meta_key_user = metadata_exists("user", $current_user_id, $name_meta . $type);
        $count_item = $func_get($id_item, "wp_count_" . $type, true);
        if ($is_meta_key_user) {
            $list_id_user = get_user_meta($current_user_id, $name_meta . $type, true);
            $list_id_user = json_decode($list_id_user);
            if (in_array($id_item, $list_id_user)) {
                $index_post_unset = array_search($id_item, $list_id_user);
                unset($list_id_user[$index_post_unset]);
                update_user_meta($current_user_id, $name_meta . $type, json_encode(array_values($list_id_user)));
                if ($has_count) {
                    $func_update($id_item, "wp_count_" . $type, $count_item - 1);
                }
                $msg = "با موفقیت حذف شد";
                $status = "remove";
            } else {
                array_push($list_id_user, $id_item);
                update_user_meta($current_user_id, $name_meta . $type, json_encode($list_id_user));
                if ($has_count) {
                    $func_update($id_item, "wp_count_" . $type, $count_item + 1);
                }
                $msg = " با موفقیت اضافه شد";
                $status = "add";
            }
        } else {
            array_push($list_id_user, $id_item);
            update_user_meta($current_user_id, $name_meta . $type, json_encode($list_id_user));
            if ($has_count) {
                $func_update($id_item, "wp_count_" . $type, $count_item + 1);
            }

            $msg = " با موفقیت اضافه شد";
            $status = "add";
        }
        $count_item = $func_get($id_item, "wp_count_" . $type, true);
    } else {
        $msg = "مشکلی در سایت رخ داده است";
    }

    return [
        'msg' => $msg,
        'status' => $status
    ];
}


function has_in_list_fl($id, $type) {
    if (is_user_logged_in()) {
        $list_user = get_user_meta(get_current_user_id(), "wp_list_fav_" . $type, true);
        $list_user = json_decode($list_user);
        if (!empty($list_user) && is_array($list_user)) {
            if (in_array($id, $list_user)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    } else {
        return false;
    }
}

function setPostViews($postID) {
    // Validate and sanitize postID
    if (!is_numeric($postID)) {
        return;
    }

    // Validate IP address
    if (isset($_SERVER['REMOTE_ADDR'])) {
        $user_ip = sanitize_text_field($_SERVER['REMOTE_ADDR']);
    } else {
        return;
    }

    // Combine post ID & IP to form unique key
    $key = 'post_views_' . $user_ip . '_post_' . $postID;

    // Get transient and store in variable
    $visited = get_transient($key);

    // Check if the Post ID/IP ($key) address is currently stored as a transient
    if (false === $visited) {
        // Store the unique key, Post ID & IP address for 12 hours if it does not exist
        set_transient($key, true, 60 * 60 * 12);

        // Now run post views function
        $count_key = 'views';
        $count = get_post_meta($postID, $count_key, true);

        if ($count === '') {
            // If the count doesn't exist, initialize it
            update_post_meta($postID, $count_key, 1);
        } else {
            // Increment the count
            $count++;
            update_post_meta($postID, $count_key, $count);
        }
    }
}

function custom_single_post_view_count() {
    if (is_single()) {
        $post_id = get_the_ID();
        setPostViews($post_id);
    }
}
add_action('wp', 'custom_single_post_view_count');

function count_post_views($post_id = null) {
    $post_id = $post_id ?? get_the_ID();
    $count_key = 'views';
    $post_views = get_post_meta($post_id, $count_key, true);

    // Return zero if post_views is not set or is empty
    return $post_views !== '' ? $post_views : 0;
}
