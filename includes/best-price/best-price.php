<?php
add_action('wp_ajax_get_result_search_best_price', 'get_result_search_best_price');
add_action('wp_ajax_nopriv_get_result_search_best_price', 'get_result_search_best_price');

function get_result_search_best_price() {
    $status_code = 200;
    if (isset($_POST['search']) && !empty($_POST['search'])) {
        $search = $_POST['search'] ?? '';
        ob_start();
        $args_product = [
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => 10,
            'order' => 'DESC',
            'orderby' => 'date',
            's' => sanitize_text_field($search),
        ];
        $query_product = new WP_Query($args_product);
?>
        <?php if ($query_product->have_posts()) {
            $page_id = find_page_id('templates/template-best-price.php');
        ?>
            <ul class="absolute w-full mt-5 list-add-to-best-price flex flex-col gap-2 max-h-[200px] overflow-y-scroll pl-5 bg-white z-50">
                <?php while ($query_product->have_posts()) {
                    $query_product->the_post();
                ?>
                    <li>
                        <a href="<?= add_query_arg('add', get_the_ID(), get_the_permalink($page_id)) ?>" class="bg-white border border-[#e5e8f0] text-[14px] text-[#717f94] font-bold px-5 py-3 rounded-[15px] flex items-center justify-between">
                            <?= the_title() ?>
                            <span class="opacity-0 text-[14px] text-[#f03147] transition-s">
                                انتخاب
                            </span>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        <?php
            wp_reset_query();
            wp_reset_postdata();
        } else {
        ?>
            <span class="text-[14px] text-[#e82537] font-bold p-4 flex justify-center">هیچ نتیجه ای یافت نشد</span>
        <?php } ?>
<?php
        $output_string =  ob_get_clean();
        if (empty($output_string)) {
            $output_string = ' <span class="text-[15px] text-[#1f4983] text-center flex justify-center">هیچ نتیجه ای یافت نشد<span>';
        }
    } else {
        $status_code = 400;
    }

    wp_send_json([
        "html" => @$output_string,
    ], $status_code);
}
function get_list_best_price($product_id) {
    $product_category = get_first_taxonomy_term($product_id, 'product_category');
    $parameters_best_price = get_field("parameters_best_price", 'term_' . $product_category->term_id);
    if ($product_category) {
        $args = array(
            'post_type' => 'product',
            'tax_query' => array(
                'relation' => 'AND'
            ),
            'posts_per_page' => 100
        );
        if (!empty($parameters_best_price)) {
            $args['tax_query'][] = array(
                'taxonomy' => 'product_category',
                'field' => 'term_id',
                'terms' => $product_category->term_id,
            );
            foreach ($parameters_best_price as $key => $value) {
                $product_term = get_first_taxonomy_term($product_id, $value->post_name);
                $args['tax_query'][] = array(
                    'taxonomy' => $value->post_name,
                    'field' => 'term_id',
                    'terms' => $product_term->term_id,
                );
            }
            $query = new WP_Query($args);
        }

        if (isset($query) &&  $query->have_posts()) {
            $list_product = [];
            while ($query->have_posts()) {
                $query->the_post();
                $get_price_change_info = get_price_change_info(get_the_ID());
                $price = $get_price_change_info->latest_price;
                if ($price != 0) {
                    $list_product[] = [
                        'id' => get_the_ID(),
                        'title' => get_the_title(),
                        'price' => $price,
                    ];
                }
            }
            usort($list_product, function ($a, $b) {
                if ($a['price'] == $b['price']) {
                    return 0;
                }
                return ($a['price'] < $b['price']) ? -1 : 1;
            });
            return $list_product;
        }
    }
}




function get_list_best_price_cat($product_id, $tax = 'product_category', $per_page = 8) {
    $product_tax = get_first_taxonomy_term($product_id, $tax);
    $product_category = get_first_taxonomy_term($product_id, 'product_category');
    $parameters_best_price = get_field("parameters_best_price", 'term_' . $product_category->term_id);
    if ($product_category) {
        $args = array(
            'post_type' => 'product',
            'tax_query' => array(
                'relation' => 'AND'
            ),
            'posts_per_page' => $per_page
        );
        if (!empty($parameters_best_price)) {
            $args['tax_query'][] = array(
                'taxonomy' => $tax,
                'field' => 'term_id',
                'terms' => $product_tax->term_id,
            );
            foreach ($parameters_best_price as $key => $value) {
                $product_term = get_first_taxonomy_term($product_id, $value->post_name);
                $args['tax_query'][] = array(
                    'taxonomy' => $value->post_name,
                    'field' => 'term_id',
                    'terms' => $product_term->term_id,
                );
            }
            $query = new WP_Query($args);
            return $query;
        }
    }
}
