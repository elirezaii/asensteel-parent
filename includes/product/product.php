<?php
define('PRODUCTPRICING', 'product_pricing');

function get_product_taxonomies() {
    return array(
        'product_category' => [
            'title' => 'دسته بندی محصول',
            'type' => 'cb_taxonomy_select_meta_box',
        ],
        'product_producer' => [
            'title' => 'تولید کننده',
            'type' => 'cb_taxonomy_select_meta_box',
        ],
        'product_unit_sale' => [
            'title' => 'واحد',
            'type' => 'cb_taxonomy_select_meta_box',
        ],
    );
}

function create_product_post_type() {

    // Set UI labels for Custom Post Type
    $labels = array(
        'name' => "محصولات",
        'singular_name' => 'محصول',
        'menu_name' => 'محصولات',
        'parent_item_colon' => 'محصول والد',
        'all_items' => 'همه محصولات',
        'view_item' => 'مشاهده محصول',
        'add_new_item' => 'افزودن محصول',
        'add_new' => 'افزودن محصول',
        'edit_item' => 'ویرایش محصول',
        'update_item' => 'بروزرسانی محصول',
        'search_items' => 'جستجوی محصول',
        'not_found' => 'پیدا نشد',
        'not_found_in_trash' => 'در زباله دان پیدا نشد.'
    );

    // Set other options for Custom Post Type
    $args = array(
        'label' => 'محصولات',
        'description' => 'محصولات',
        'labels' => $labels,
        'supports' => array(
            'title',
            'editor',
            'excerpt',
            'author',
            'thumbnail',
            'comments',
            'custom-fields',
        ),
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'show_in_admin_bar' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-feedback',
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        // 'capability_type' => 'post',
        'show_in_rest' => true,
        'capability_type' => array('product', 'products'),
    );

    // Registering your Custom Post Type
    register_post_type('product', $args);
}

add_action('init', 'create_product_post_type', 0);


function register_product_taxonomy($taxonomy_slug, $taxonomy_label, $meta_box_cb = null, $show_in_menu) {
    $labels = [
        'singular_name' => $taxonomy_label,
        'all_items' => "همه $taxonomy_label",
        'edit_item' => "ویرایش $taxonomy_label",
        'view_item' => "نمایش $taxonomy_label",
        'update_item' => "بروزرسانی $taxonomy_label",
        'add_new_item' => "افزودن $taxonomy_label محصول",
        'new_item_name' => "نام $taxonomy_label محصول",
        'search_items' => "جستجو $taxonomy_label محصول",
        'parent_item' => "$taxonomy_label والد",
        'parent_item_colon' => "$taxonomy_label والد",
        'not_found' => "پیدا نشد",
    ];

    $args = [
        'label' => $taxonomy_label,
        'hierarchical' => true,
        'rewrite' => ['slug' => $taxonomy_slug],
        'show_admin_column' => true,
        'show_in_rest' => true,
        'meta_box_cb' => $meta_box_cb,
        'labels' => $labels,
        'show_in_menu' => $show_in_menu
    ];

    register_taxonomy($taxonomy_slug, 'product', $args);
    register_taxonomy_for_object_type($taxonomy_slug, 'product');
}
add_action('init', function () {
    foreach (get_product_taxonomies() as $taxonomy_name => $taxonomy_data) {
        register_product_taxonomy($taxonomy_name, $taxonomy_data['title'], $taxonomy_data['type'], true);
    }
});


class Custom_Walker_CategoryDropdown extends Walker_CategoryDropdown {
    function start_el(&$output, $category, $depth = 0, $args = array(), $id = 0) {
        $pad = str_repeat('— ', $depth * 1); // Adjust spaces based on depth
        $output .= "\t<option class=\"level-$depth\" value=\"$category->term_id\"";
        if ($category->term_id == $args['selected']) {
            $output .= ' selected="selected"';
        }
        $output .= '>';
        $output .= $pad . esc_html($category->name);
        $output .= "</option>\n";
    }
}


/**
 * Display taxonomy selection as dropdown
 *
 * @param WP_Post $post
 * @param array $box
 */
function cb_taxonomy_select_meta_box($post, $box) {
    $defaults = array('taxonomy' => 'category_product');
    if (!isset($box['args']) || !is_array($box['args']))
        $args = array();
    else
        $args = $box['args'];

    extract(wp_parse_args($args, $defaults), EXTR_SKIP);

    $tax = get_taxonomy($taxonomy);
    $selected = wp_get_object_terms($post->ID, $taxonomy, array('fields' => 'ids'));
    $hierarchical = $tax->hierarchical;
    $selected_classes = implode(',', $selected);
?>
    <div id="taxonomy-<?php echo $taxonomy; ?>" class="selectdiv">
        <?php
        if (current_user_can($tax->cap->edit_terms)) :
            wp_dropdown_categories(
                array(
                    'taxonomy' => $taxonomy,
                    'class' => "widefat select2-panel js-example-basic-multiple selected_$selected_classes",
                    'hide_empty' => 0,
                    'name' => "tax_input[$taxonomy][]",
                    'orderby' => 'name',
                    'hierarchical' => 1,
                    'show_option_none' => 'هیچ کدام',
                    'multiple' => true,
                    'walker' => new Custom_Walker_CategoryDropdown(),
                )
            );
        endif;
        ?>
    </div>
<?php
    add_multi_select_js($args['taxonomy']);
}

function add_multi_select_js($taxonomy) {
?>
    <script>
        jQuery(document).ready(function($) {
            $('#taxonomy-<?php echo $taxonomy; ?> select').attr('multiple', 'multiple');
            let tax = '<?php echo $taxonomy; ?>';
            let args = {
                width: '100%',
                placeholder: 'یک گزینه را انتخاب کنید',
            };
            if (tax !== 'product_producer' && tax !== 'product_category') {
                args.maximumSelectionLength = 1;
            }

            $('#taxonomy-<?php echo $taxonomy; ?> select').select2(args);

            var select2PanelClasses = $("#taxonomy-<?php echo $taxonomy; ?> select").attr('class').split(' ');

            var selected_numbers = [];
            for (var i = 0; i < select2PanelClasses.length; i++) {
                var selectedClass = select2PanelClasses[i];
                if (selectedClass.indexOf('selected_') === 0) {
                    var numbers = selectedClass.replace('selected_', '').split(',');
                    selected_numbers = selected_numbers.concat(numbers);
                }
            }

            for (var j = 0; j < selected_numbers.length; j++) {
                $("#taxonomy-<?php echo $taxonomy; ?> select").val(selected_numbers).trigger('change');
            }
        });
    </script>
    <?php
}



//generate product query index
function query_product_generator_home($post_type, $per_page, $item, $best_selling = false) {
    $args = array(
        'post_type'      => $post_type,
        'posts_per_page' => $per_page,
        'order'          => 'DESC',
        'post_status'    => 'publish',
    );
    if ($item['type'] == 'selected') {
        $args['post__in'] = $item['selected'];
    }
    if ($item['type'] != 'selected') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => $item['type'],
                'field' => 'term_id',
                'terms' => $item[$item['type']],
            )
        );
    }
    if ($best_selling) {
        $args['meta_key'] = 'sales_number';
        $args['orderby'] = 'meta_value_num';
    }
    $query_post = new WP_Query($args);
    return $query_post;
}

function get_terms_except_product($post_id, $exclude_taxonomy = array()) {
    global $wpdb;

    if (empty($exclude_taxonomy)) {
        $exclude_taxonomy_condition = '1=1';
    } else {
        $placeholders = array_fill(0, count($exclude_taxonomy), '%s');
        $placeholders_str = implode(', ', $placeholders);
        $exclude_taxonomy_condition = $wpdb->prepare('tt.taxonomy NOT IN (' . $placeholders_str . ')', $exclude_taxonomy);
    }

    $query = $wpdb->prepare(
        "SELECT DISTINCT tt.term_taxonomy_id, tt.taxonomy, t.name
        FROM {$wpdb->prefix}term_taxonomy tt
        JOIN {$wpdb->prefix}term_relationships tr ON tt.term_taxonomy_id = tr.term_taxonomy_id
        JOIN {$wpdb->prefix}terms t ON tt.term_id = t.term_id
        WHERE tr.object_id = %d
          AND {$exclude_taxonomy_condition}
          ORDER BY t.name ASC",
        $post_id
    );

    $result = $wpdb->get_results($query, ARRAY_A);

    return $result;
}

function get_post_by_slug($post_name) {
    global $wpdb;
    $post_title = $wpdb->get_var($wpdb->prepare("SELECT post_title FROM $wpdb->posts WHERE post_name = %s", $post_name));
    return $post_title;
}

add_action('admin_init', function () {
    global $wpdb;

    $table_name = $wpdb->prefix . PRODUCTPRICING;

    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
         id INT NOT NULL AUTO_INCREMENT,
         product_id INT,
         user_id INT,
         price DECIMAL(10,2),
         created_at timestamp DEFAULT CURRENT_TIMESTAMP,
         PRIMARY KEY (id),
         INDEX product_id_index (product_id),
         INDEX user_id_index (user_id)
      ) $charset_collate;";

        dbDelta($sql);
    }
});

function customRoundHalfUp($number) {
    $number = abs($number);
    $integerPart = floor($number);
    $decimalPart = $number - $integerPart;

    if ($decimalPart >= 0.5) {
        return $integerPart + 1;
    } elseif ($decimalPart > 0) {
        return $integerPart + 0.5;
    } else {
        return $integerPart;
    }
}


function insert_product_price($product_id, $user_id, $price) {
    global $wpdb;

    $table_name = $wpdb->prefix . PRODUCTPRICING;
    $now = current_time('mysql');
    $today = current_time('Y-m-d'); // Get current date
    $price = calculatePriceWithoutTax($price, 10);
    // Check if a record for the same product, user and date exists
    $existing_record = $wpdb->get_var($wpdb->prepare(
        "
        SELECT id 
        FROM $table_name
        WHERE product_id = %d
        AND user_id = %d
        AND DATE(created_at) = %s
        ",
        $product_id,
        $user_id,
        $today
    ));

    if ($existing_record) {
        // Update the existing record
        $query = $wpdb->prepare(
            "
            UPDATE $table_name
            SET price = %f, created_at = %s
            WHERE id = %d
            ",
            $price,
            $now,
            $existing_record
        );
    } else {
        // Insert a new record
        $query = $wpdb->prepare(
            "
            INSERT INTO $table_name (product_id, user_id, price, created_at)
            VALUES (%d, %d, %f, %s)
            ",
            $product_id,
            $user_id,
            $price,
            $now
        );
    }

    $wpdb->query($query);

    if ($wpdb->last_error) {
        return false;
    } else {
        return true;
    }
}


function get_price_change_info($product_id, $row = null) {
    global $wpdb;
    if ($row) {
        $sql = "SELECT price, created_at FROM {$wpdb->prefix}product_pricing WHERE product_id = %d AND id < %d ORDER BY created_at DESC LIMIT 2";
        $results = $wpdb->get_results($wpdb->prepare($sql, $product_id, $row + 1));
    } else {
        $time_ago = strtotime('-8 days');
        $two_days_ago = date('Y-m-d H:i:s', $time_ago);
        $sql = "SELECT price, created_at FROM {$wpdb->prefix}product_pricing WHERE product_id = %d AND created_at > %s ORDER BY created_at DESC LIMIT 2";

        $results = $wpdb->get_results($wpdb->prepare($sql, $product_id, $two_days_ago));
    }

    $data =  (object) array(
        'latest_price' => 0,
        'latest_date' => '',
        'percentage_change' => 0,
        'price_difference' => "ثابت",
        'price_change' => 'no change',
    );

    if ($results) {
        $last_date = strtotime($results[0]->created_at);
        if (count($results) >= 2) {
            if ($last_date >= $time_ago) {
                // The latest price is in the first record, and the previous price is in the second record
                $latest_price = $results[0]->price;
                $previous_price = $results[1]->price;

                // Date of the latest price
                $latest_date = $results[0]->created_at;

                // Calculate the percentage change and price difference
                $price_difference = $latest_price - $previous_price;
                $percentage_change = ($previous_price != 0) ? (($latest_price - $previous_price) / $previous_price) * 100 : 0;

                // Determine if the price has increased or decreased
                $price_change = ($price_difference > 0) ? 'increase' : (($price_difference < 0) ? 'decrease' : 'no change');
            } else {
                $price_difference = 0;
                $price_change = 0;
                $percentage_change = 0;
            }

            // Return the information as an array
            $data =  (object) array(
                'latest_price' => $latest_price,
                'latest_date' => $latest_date ?? '',
                'percentage_change' => abs(customRoundHalfUp($percentage_change)),
                'price_difference' => $price_difference == 0 ? "ثابت" : number_format(abs($price_difference)),
                'price_change' => $price_change,
            );
        } else if (count($results) == 1) {
            if ($last_date >= $time_ago) {
                // If there's only one record in the database
                $latest_price = $results[0]->price;
                $latest_date = $results[0]->created_at;

                // Set the initial price change to 'no change'
                $price_change = 'no change';

                // Populate the values with the information from the single record
                $data = (object) array(
                    'latest_price' => $latest_price,
                    'latest_date' => $latest_date,
                    'percentage_change' => 0,
                    'price_difference' => "ثابت",
                    'price_change' => $price_change,
                );
            }
        }
    }
    return $data;
}

function get_latest_products_in_category_from_pricing_table($taxonomy = 'product_category', $category_id, $limit = 15) {
    global $wpdb;

    $product_pricing_table = $wpdb->prefix . PRODUCTPRICING;
    $posts_table = $wpdb->prefix . 'posts';

    $query = $wpdb->prepare(
        "SELECT p.product_id, p.created_at, pr.post_title
        FROM $product_pricing_table p
        INNER JOIN $wpdb->term_relationships tr ON p.product_id = tr.object_id
        INNER JOIN $wpdb->term_taxonomy tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
        INNER JOIN $posts_table pr ON p.product_id = pr.ID
        WHERE tt.taxonomy = %s
        AND tt.term_id = %d
        AND (p.product_id, p.created_at) IN (
            SELECT product_id, MAX(created_at) FROM $product_pricing_table
            GROUP BY product_id
        )
        ORDER BY p.created_at DESC
        LIMIT %d",
        $taxonomy,
        $category_id,
        $limit
    );

    $results = $wpdb->get_results($query);

    return $results;
}

function get_product_producer_category($term_id) {
    global $wpdb;

    $sql = $wpdb->prepare(
        "SELECT DISTINCT t2.term_id AS producer_id, t2.name AS producer_name , t2.term_order 	
        FROM {$wpdb->prefix}term_relationships AS tr
        INNER JOIN {$wpdb->prefix}term_taxonomy AS tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
        INNER JOIN {$wpdb->prefix}terms AS t1 ON tt.term_id = t1.term_id
        INNER JOIN {$wpdb->prefix}term_relationships AS tr2 ON tr.object_id = tr2.object_id
        INNER JOIN {$wpdb->prefix}term_taxonomy AS tt2 ON tr2.term_taxonomy_id = tt2.term_taxonomy_id
        INNER JOIN {$wpdb->prefix}terms AS t2 ON tt2.term_id = t2.term_id
        WHERE tt.taxonomy = 'product_category'
        AND tt2.taxonomy = 'product_producer'
        AND tt.term_id = %d
        ORDER BY t2.term_order",
        $term_id
    );

    $results = $wpdb->get_results($sql);

    return $results;
}

function getProductPricingDataInTimeRange($product_id, $interval, $limit = null) {
    global $wpdb;
    $table_name = $wpdb->prefix . PRODUCTPRICING;

    switch ($interval) {
        case "1w":
            $start_date = date('Y-m-d H:i:s', strtotime('-1 week'));
            break;
        case "1m":
            $start_date = date('Y-m-d H:i:s', strtotime('-1 month'));
            break;
        case "3m":
            $start_date = date('Y-m-d H:i:s', strtotime('-3 months'));
            break;
        case "6m":
            $start_date = date('Y-m-d H:i:s', strtotime('-6 months'));
            break;
        case "1y":
            $start_date = date('Y-m-d H:i:s', strtotime('-1 year'));
            break;
        default:
            $start_date = current_time('mysql');
            break;
    }

    $end_date = current_time('mysql');

    $query = $wpdb->prepare("
      SELECT created_at, price , id
      FROM $table_name
      WHERE product_id = %d AND created_at >= %s AND created_at <= %s
      ORDER BY created_at ASC
  ", $product_id, $start_date, $end_date);

    if ($limit !== null) {
        $query .= $wpdb->prepare("LIMIT %d", $limit);
    }

    $results = $wpdb->get_results($query);
    return $results;
}

function getLastProductPricingDataById($product_id, $limit = 10) {
    global $wpdb;
    $table_name = $wpdb->prefix . PRODUCTPRICING;

    $query = $wpdb->prepare("
      SELECT created_at, price , id , product_id 
      FROM $table_name
      WHERE product_id = %d
      ORDER BY created_at ASC
      LIMIT %d
  ", $product_id, $limit);

    $results = $wpdb->get_results($query);
    return $results;
}

function getLastProductPricingData($limit = 10) {
    global $wpdb;
    $table_name = $wpdb->prefix . PRODUCTPRICING;

    $query = $wpdb->prepare("
      SELECT created_at, price , id , product_id
      FROM $table_name
      ORDER BY created_at DESC
      LIMIT %d
  ", $limit);

    $results = $wpdb->get_results($query);
    return $results;
}

function get_count_product_updated() {
    global $wpdb;
    $table_name = $wpdb->prefix . PRODUCTPRICING;

    $current_date_time = date('Y-m-d H:i:s');
    $jalali_to_gregorian = jmktime(7, 0, 0, jdate('m', strtotime($current_date_time)), jdate('d', strtotime($current_date_time)), jdate('Y', strtotime($current_date_time)));
    $update_time = date('Y-m-d H:i:s', $jalali_to_gregorian);

    // Write the SQL query
    $sql = $wpdb->prepare("
            SELECT COUNT(*) as updated_count
            FROM $table_name
            WHERE created_at >= '%s'
        ", $update_time);

    // Execute the query and retrieve the results
    $result = $wpdb->get_row($sql);

    // The number of products updated since 8:00 AM
    $updated_product_count = $result->updated_count;
    return $updated_product_count;
}

add_action('wp_ajax_action_price_chart', 'function_action_price_chart');
add_action('wp_ajax_nopriv_action_price_chart', 'function_action_price_chart');

function function_action_price_chart() {
    $product_id = isset($_POST['product_id']) && !empty($_POST['product_id']) ? $_POST['product_id'] : null;
    if (!empty($product_id) && is_numeric($product_id)) {
        $interval = $_POST['interval'] ? sanitize_text_field($_POST['interval']) : null;
        if ($interval) {
            $results = getProductPricingDataInTimeRange($product_id, $interval, null);
        } else {
            $results = getLastProductPricingDataById($product_id, 10);
        }

        $previous_price = 0;
        $labels = [];
        $list_price = [];
        $list_details = [];
        foreach ($results as $key => $item) {
            // The latest price is in the first record, and the previous price is in the second record
            $latest_price = $item->price;

            // Calculate the percentage change and price difference
            $price_difference = $latest_price - $previous_price;
            $percentage_change = ($previous_price != 0) ? (($latest_price - $previous_price) / $previous_price) * 100 : 0;

            // Determine if the price has increased or decreased
            $price_change = ($price_difference > 0) ? 'increase' : (($price_difference < 0) ? 'decrease' : 'no change');

            $previous_price = $latest_price;


            $labels[] = $item->id;
            $list_price[] = abs($latest_price);

            $list_details[$item->id] = [
                'price' => number_format($latest_price),
                'date' => get_persian_post_date('d . m . Y', $item->created_at),
                'price_change' => $price_change,
                'percentage_change' => abs(customRoundHalfUp($percentage_change)),
                'price_difference' => number_format($price_difference)
            ];
        }
        $data = array(
            'labels' => $labels,
            'datasets' => array(
                'label' => get_the_title($product_id),
                "data" => $list_price
            ),
            'list_details' => $list_details,
        );
        $status = true;
        $status_code = 200;
        $message = "اطلاعات با موفقیت دریافت شد";
    } else {
        $status = false;
        $message = "شناسه محصولی ارسال نشده است";
        $data = null;
        $status_code = 400;
    }

    wp_send_json(
        array(
            'status' => $status,
            'message' => $message,
            'data' => $data
        ),
        $status_code
    );
}

add_action('wp_ajax_load_data_table_archive', 'load_data_table_archive');
add_action('wp_ajax_nopriv_load_data_table_archive', 'load_data_table_archive');

function load_data_table_archive() {
    $status_code = 200;
    $data = $_POST['data'];
    $producerid = isset($data['producerid']) && !empty($data['producerid']) && is_numeric($data['producerid']) ? $data['producerid'] : null;
    $categoryid = isset($data['categoryid']) && !empty($data['categoryid']) && is_numeric($data['categoryid']) ? $data['categoryid'] : null;
    if ($producerid && $categoryid) {
        $producername = isset($data['producername']) && !empty($data['producername']) ? $data['producername'] : null;
        ob_start();
        get_template_part('template-parts/cards/card', 'table', array(
            'current_term'     => (object)[
                'term_id' => $categoryid,
                'taxonomy' => 'product_category'
            ],
            'item_producer'    =>   (object)[
                'producer_id' => $producerid,
                'producer_name' => $producername
            ]
        ));
        $output_string =  ob_get_clean();
    } else {
    }
    wp_send_json(
        array(
            'html' => $output_string
        ),
        $status_code
    );
}

function get_list_updated_date_range($date_range = '', $per_page = 10, $paged = 1) {
    global $wpdb;
    $table_name = $wpdb->prefix . PRODUCTPRICING;

    // Initialize start_date and end_date variables
    $start_date = '';
    $end_date = '';

    if (!empty($date_range)) {
        $current_date_time = date('Y-m-d H:i:s');

        switch ($date_range) {
            case 'today':
                $jalali_to_gregorian = jmktime(7, 0, 0, jdate('m', strtotime($current_date_time)), jdate('d', strtotime($current_date_time)), jdate('Y', strtotime($current_date_time)));
                $jalali_to_gregorian_end = jmktime(24, 0, 0, jdate('m', strtotime($current_date_time)), jdate('d', strtotime($current_date_time)), jdate('Y', strtotime($current_date_time)));
                $start_date = date('Y-m-d H:i:s', $jalali_to_gregorian);
                $end_date = date('Y-m-d H:i:s', $jalali_to_gregorian_end);
                break;

            case 'yesterday':
                $yesterday_start_date = date('Y-m-d', strtotime('-1 day', strtotime($current_date_time)));
                $jalali_to_gregorian = jmktime(7, 0, 0, jdate('m', strtotime($yesterday_start_date)), jdate('d', strtotime($yesterday_start_date)), jdate('Y', strtotime($current_date_time)));
                $jalali_to_gregorian_end = jmktime(24, 0, 0, jdate('m', strtotime($yesterday_start_date)), jdate('d', strtotime($yesterday_start_date)), jdate('Y', strtotime($current_date_time)));
                $start_date = date('Y-m-d H:i:s', $jalali_to_gregorian);
                $end_date = date('Y-m-d H:i:s', $jalali_to_gregorian_end);
                break;

            case 'before_yesterday':
                $before_yesterday_start_date = date('Y-m-d', strtotime('-2 days', strtotime($current_date_time)));
                $jalali_to_gregorian = jmktime(7, 0, 0, jdate('m', strtotime($before_yesterday_start_date)), jdate('d', strtotime($before_yesterday_start_date)), jdate('Y', strtotime($current_date_time)));
                $jalali_to_gregorian_end = jmktime(24, 0, 0, jdate('m', strtotime($before_yesterday_start_date)), jdate('d', strtotime($before_yesterday_start_date)), jdate('Y', strtotime($current_date_time)));
                $start_date = date('Y-m-d H:i:s', $jalali_to_gregorian);
                $end_date = date('Y-m-d H:i:s', $jalali_to_gregorian_end);
                break;

            default:
                // Handle other cases or provide a default date range
                break;
        }
    }

    // Initialize the WHERE clause
    $where_clause = '';

    // If start_date and end_date are set, add them to the WHERE clause
    if (!empty($start_date) && !empty($end_date)) {
        $where_clause = $wpdb->prepare("WHERE created_at >= '%s' AND created_at <= '%s'", $start_date, $end_date);
    }

    // Calculate OFFSET
    $offset = ($paged - 1) * $per_page;

    // Write the SQL query with LIMIT and OFFSET
    $sql = $wpdb->prepare("
        SELECT created_at, price, id, product_id
        FROM $table_name
        $where_clause
        ORDER BY created_at DESC 
        LIMIT %d OFFSET %d
    ",  $per_page, $offset);

    // Execute the query and retrieve the results
    $result = $wpdb->get_results($sql);

    return $result;
}


function get_latest_updates_for_product_ids($product_ids) {
    global $wpdb;
    $table_name = $wpdb->prefix . PRODUCTPRICING;
    $product_ids_string = implode(',', $product_ids);
    $query = "SELECT product_id, MAX(created_at) as last_updated 
              FROM $table_name 
              WHERE product_id IN ($product_ids_string) 
              GROUP BY product_id 
              ORDER BY last_updated DESC";

    $results = $wpdb->get_results($query);

    $latest_ids = array();

    if ($results) {
        foreach ($results as $result) {
            $latest_ids[] = $result->product_id;
        }
    }

    return $latest_ids;
}

function ahan_get_page_permalink($page) {
    $page = get_field("page_" . $page, 'option');
    return $page ?? '#';
}

function get_info_shop_page($term_id, $meta_term = '', $meta_option = '') {
    $parent = get_field("category_parent", "term_" . $term_id);
    $list = get_field($meta_term, "term_" . $term_id);
    if (empty($list) && !empty($parent)) {
        $list = get_field($meta_term, "term_" . $parent);
        if (empty($list)) {
            $list = get_field($meta_option, "option");
        }
    } else if (empty($list) && empty($parent)) {
        $list = get_field($meta_option, "option");
    }
    return $list;
}


$action_show_more_lahzei = "action_show_more_lahzei";
function func_show_more_lahzei() {
    $page = $_POST["page"];
    $prev_time =  date('Y.m.d', strtotime($_POST["time"]));
    $get_list_updated_today = get_list_updated_date_range('', 20, $page + 1);
    ob_start();
    foreach ($get_list_updated_today as $key => $item) { ?>
<?php
        include THEME_PATH . "/template-parts/cards/card-lahzei.php";
    }
    $output_string =  ob_get_clean();
    wp_send_json([
        "html" => $output_string,
    ], 200);
}

add_action("wp_ajax_{$action_show_more_lahzei}", 'func_show_more_lahzei');
add_action("wp_ajax_nopriv_{$action_show_more_lahzei}", 'func_show_more_lahzei');



function calculatePriceWithoutTax($priceWithTax, $taxRate) {
    // taxRate should be given as a percentage, e.g., 9 for 9%
    $taxMultiplier = 1 + ($taxRate / 100);
    $priceWithoutTax = $priceWithTax / $taxMultiplier;
    return $priceWithoutTax;
}
