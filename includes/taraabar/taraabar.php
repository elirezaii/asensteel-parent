<?php
global $wpdb;
$table_name = $wpdb->prefix . "cities_taraabar";
$sql = "SHOW TABLES LIKE '$table_name'";
$table_exists = $wpdb->get_var($sql);
if (!($table_exists == $table_name)) {
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
    id INT AUTO_INCREMENT PRIMARY KEY,
    originId INT NOT NULL,
    name VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL
);";
    $wpdb->query($sql);


    $json_data = file_get_contents(__DIR__ . "/wp_cities_taraabar.json");
    $data_array = json_decode($json_data, true);
    foreach ($data_array as $key => $value) {
        $wpdb->insert(
            $table_name,
            array(
                'originId' => $value['originId'],
                'name' => $value['name']
            )
        );
    }
}


function search_cities_by_name($search_query, $per_page = 20, $page = 1) {
    global $wpdb;

    $table_name = $wpdb->prefix . "cities_taraabar";

    $offset = ($page - 1) * $per_page;

    $sql = $wpdb->prepare("SELECT * FROM $table_name WHERE name LIKE %s LIMIT %d OFFSET %d", '%' . $wpdb->esc_like($search_query) . '%', $per_page, $offset);

    $results = $wpdb->get_results($sql);

    return $results;
}





add_action('wp_ajax_get_result_search_taraabar_ajax', 'get_result_search_taraabar_ajax');
add_action('wp_ajax_nopriv_get_result_search_taraabar_ajax', 'get_result_search_taraabar_ajax');

function get_result_search_taraabar_ajax() {
    $status_code = 200;
    if (isset($_POST['search']) && !empty($_POST['search'])) {
        $search = $_POST['search'] ? sanitize_text_field($_POST['search']) : '';
        $search_results = search_cities_by_name($search);
    } else {
        $status_code = 400;
    }

    wp_send_json([
        "data" => @$search_results,
    ], $status_code);
}

add_action('wp_ajax_send_request_taraabar', 'send_request_taraabar');
add_action('wp_ajax_nopriv_send_request_taraabar', 'send_request_taraabar');

function send_request_taraabar() {
    $url = 'http://search.taraabar.net/pricing/calculate';
    $data = array(
        'originId' => $_POST['originId'],
        'destinationId' => $_POST['destinationId'],
        'taraabarLoaderTypeIds' => $_POST['taraabarLoaderTypeIds'],
        'g-recaptcha-response' => $_POST['recaptcha']
    );
    // var_dump($data);

    $response = wp_remote_post($url, array(
        'method' => 'POST',
        'headers' => array(
            'Content-Type' => 'application/x-www-form-urlencoded'
        ),
        'body' => $data
    ));

    if (is_wp_error($response)) {
        $error_message = $response->get_error_message();
        $data_res['price'] = 0;
    } else {
        $data_res['price'] = json_decode(wp_remote_retrieve_body($response))->price;
    }

    wp_send_json($data_res, 200);
}
