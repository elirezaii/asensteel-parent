<?php
add_action('wp_ajax_get_result_search_ajax', 'get_result_search_ajax');
add_action('wp_ajax_nopriv_get_result_search_ajax', 'get_result_search_ajax');

function get_result_search_ajax() {
    $status_code = 200;
    if (isset($_POST['search']) && !empty($_POST['search'])) {
        $search = $_POST['search'] ?? '';
        ob_start();
        get_template_part('template-parts/search/search', 'ajax', array(
            'search'    => $search,
        ));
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
