<?php
add_action('wp_ajax_get_result_search_ajax_panel', 'get_result_search_ajax_panel');

function get_result_search_ajax_panel() {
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
        <?php if ($query_product->have_posts()) { ?>
            <div class="rounded-[15px] border border-[#e7f2f2] px-4 py-9 tab:py-4 opened tab:px-2">
                <ul class="list-product-price-notification overflow-y-scroll max-h-[170px] grid grid-cols-2 gap-x-3 gap-y-4 lx:grid-cols-1 tab:overflow-auto">
                    <?php while ($query_product->have_posts()) {
                        $query_product->the_post();
                        $list_tax_content_table = get_terms_except_product(get_the_ID(), ['product_producer', 'product_category', 'product_unit_sale']);
                    ?>
                        <li class='relative text-[13px] text-[#233564] font-bold bg-[#eaf3f3] rounded-[23px] flex items-center gap-7 py-[9px] pr-5 pl-2 tab:gap-2 tab:text-[13px] tab:rounded-xl tab:px-2'>
                            <a class="absolute top-0 bottom-0 left-0 right-0 w-full h-full" href="<?= add_query_arg('add', get_the_ID(), home_url() . "/my-account/price-notification/") ?>"></a>
                            <div class="flex items-center gap-7 tab:flex-col tab:items-start tab:gap-2 grow">
                                <span class="hover:text-[#e82537] transition-s whitespace-nowrap">
                                    <?php the_title() ?>
                                </span>
                                <?php if (isset($list_tax_content_table) && !empty($list_tax_content_table)) {
                                    $i = 1; ?>
                                    <ul class="flex items-center gap-1">
                                        <?php foreach ($list_tax_content_table as $key => $value) {
                                            if ($i == 6) {
                                                break;
                                            }
                                        ?>
                                            <li class="bg-[#fff] rounded-full text-[11px] px-2 py-1 tab:px-[4px] tab:py-[2px] whitespace-nowrap tab:rounded-[3px]">
                                                <?= @esc_attr($value['name']) ?></li>
                                        <?php $i++;
                                        } ?>
                                    </ul>
                                <?php } ?>
                            </div>
                            <i class="icon-positive min-w-[28px] h-7 bg-[#0cc574] flex items-center justify-center rounded-[14px] border border-[#13b16c] text-[11px] text-white mr-auto tab:min-w-[20px] tab:h-5"></i>
                        </li>
                    <?php } ?>
                </ul>
            </div>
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
