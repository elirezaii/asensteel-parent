<?php
$current_term = $args['current_term'];
$item_producer = $args['item_producer'];
$args_query = array(
    'post_type' => 'product',
    'nopaging' => true,
);
if ($current_term) {
    if ($current_term->taxonomy == 'product_category') {
        $args_query['tax_query'] = array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'product_producer',
                'terms' => $item_producer->producer_id,
                'field' => 'term_id',
            ),
            array(
                'taxonomy' => $current_term->taxonomy,
                'terms' => $current_term->term_id,
                'field' => 'term_id',
                'include_children' => false,
            )
        );
    } else {
        $args_query['tax_query'] = array(
            'relation' => 'AND',
            array(
                'taxonomy' => $current_term->taxonomy,
                'terms' => $current_term->term_id,
                'field' => 'term_id',
                'include_children' => false,
            )
        );
    }
} else {
    $args_query['s'] = $item_producer->producer_name;
}
$query_post = new WP_Query($args_query);
$post_first =  $query_post->posts[0]->ID;
$list_tax_head_table = get_terms_except_product($post_first, ['product_producer', 'product_category', 'product_unit_sale']);
$time_last_table = get_latest_products_in_category_from_pricing_table($item_producer->producer_taxonomy, $item_producer->producer_id, 1)[0]->created_at;
$pic_producer = get_field("pic_small", "term_" . $item_producer->producer_id);
if (empty($pic_producer)) {
    $pic_producer = get_field("pic_producer", "option");
}

$table_feature_archive = get_field("table_feature_archive", 'option') ?? [];
?>
<div class="flex items-center gap-7 pb-8 border-b border-[#ebf5f5] mx-8 py-9 a-md:mx-0 a-md:px-4 a-md:gap-4 a-md:py-5" data-count="<?= @esc_attr($query_post->found_posts) ?>">
    <?= @wp_get_attachment_image($pic_producer, 'full', false, ['class' => 'w-11 h-11 object-contain ']) ?>
    <h2 class='text-[20px] text-[#233564] font-bold grow'><?= @esc_attr($item_producer->producer_name) ?></h2>
    <?php if (isset($time_last_table) && !empty($time_last_table)) { ?>
        <div class="flex items-center gap-2 a-md:flex-col-reverse a-md:items-stretch a-md:gap-1">
            <span class='text-[14px] text-[#ffffff] font-bold bg-[#29cd8d] rounded-[4px] px-[5px] pt-[3px] pb-[1px] leading-[1] flex justify-center a-md:text-[14px]'>
                <?= get_persian_post_date('H : i', $time_last_table)  ?>
            </span>
            <span class='text-[14px] text-[#29cd8d] font-bold  a-md:text-[14px]'>
                <?= get_persian_post_date('d . m . Y', $time_last_table)  ?>
            </span>
        </div>
    <?php } ?>
    <div class="relative">
        <svg width="10" height="20" fill="#233564" class="cursor-pointer icon-open-access-box-table hidden a-md:flex">
            <use xlink:href="#dots-ic"></use>
        </svg>
        <div class="access-box-table pr-6 mr-2 a-md:border-0 a-md:absolute a-md:pr-0 a-md:mr-0">
            <?php $producer_id = (int) $item_producer->producer_id; ?>
            <span class='excel-export item text-[13px] text-[#819d9d] font-bold transition-3s hover:text-[#233564] px-2 cursor-pointer'>ذخیره
                اکسل</span>
            <span class='share-single-event item text-[13px] text-[#819d9d] font-bold transition-3s hover:text-[#233564] px-2 cursor-pointer' data-title="<?= @$item_producer->producer_name ?>" data-url="<?= get_term_link($producer_id) ?>" data-homeurl="<?php home_url() ?>">اشتراک</span>
            <span class='print-table item text-[13px] text-[#819d9d] font-bold transition-3s hover:text-[#233564] px-2 cursor-pointer'>چـــاپ</span>
        </div>
    </div>
</div>
<table class="table-product-archive product-list w-full" style="width: 100%;">
    <thead>
        <tr class="text-[13px] text-[#708e8e] text-center whitespace-nowrap">
            <th class="py-7 a-md:py-4">عنوان محصول</th>
            <?php foreach ($list_tax_head_table as $key => $value) {
                $taxonomy = $value['taxonomy'];
                $result = array_filter($table_feature_archive, function ($item) use ($taxonomy) {
                    return $item['attr'] === $taxonomy;
                });
            ?>
                <th class="tax-item <?= $result ? 'tab:hidden' : 'hidden tab:hidden' ?>"><span class="whitespace-nowrap ">
                        <?= get_post_by_slug($value['taxonomy']) ?>
                    </span></th>
            <?php } ?>
            <th class="tab:hidden" class="">تاریخ بروزرسانی</th>
            <th class="">
                <div class="flex items-center justify-center whitespace-nowrap">
                    قیمت
                    <span class="text-white font-bold bg-[#c2c9d3] rounded-2xl hidden tab:block tab:px-[3px] tab:rotate-[270deg] tab:text-[9px]">تومان</span>
                </div>
            </th>
            <th class="tab:hidden">میزان نوسان</th>
            <th class="">
                <span class="tab:hidden">خرید و چارت</span>
                <span class="hidden tab:flex tab:px-1">خرید</span>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php while ($query_post->have_posts()) {
            $query_post->the_post();
            $list_tax_content_table = get_terms_except_product(get_the_ID(), ['product_producer', 'product_category', 'product_unit_sale']);
            $get_price_change_info = get_price_change_info(get_the_ID());
            $list_unit_product = get_field("list_unit_product");
            $description_unit = get_field("description_unit");
            if (isset($list_unit_product) && !empty($list_unit_product)) {
                foreach ($list_unit_product as $key => $value) {
                    $list_unit_product[$key]["name"] = get_term($value['unit'])->name;
                }
            }
            $title_custom = get_field("title_custom", get_the_ID());
            if (empty($title_custom)) {
                $title_custom = get_the_title(get_the_ID());
            }
        ?>
            <tr class="text-[14px] text-[#233564] font-bold text-center row-product item-navasan <?= @$get_price_change_info->price_change ?>" data-id="<?php the_ID() ?>">
                <td class="py-[19px] text-right tab:py-3">
                    <span class="flex items-center gap-2 tab:gap-1">
                        <i class="icon-arrow-down-title-tr icon-arrow-btn w-6 h-6 flex items-center justify-center border rounded-full text-[6px] transition-s bg-white cursor-pointer"></i>
                        <a href="<?php the_permalink() ?>" class="title line-clamp-1 text-[14px] max-w-[200px] min-w-[200px] tab:text-[13px] tab:max-w-[140px] tab:min-w-[140px]">
                            <span class="line-clamp-1">
                                <?= title_generator($title_custom, 'text-[14px] text-[#fff] font-bold bg-[#f23248] rounded-md px-[6px] inline-block pt-[2px] pb-[1px] leading-[0.7]') ?>
                            </span>
                        </a>
                    </span>
                </td>
                <?php
                foreach ($list_tax_head_table as $key => $value) {
                    $found_key = array_search($value['taxonomy'], array_column($list_tax_content_table, 'taxonomy'));
                    $meta = '';
                    if ($value['status'] == 1) {
                        $meta = get_term_meta($list_tax_content_table[$found_key]['term_taxonomy_id'], 'tag_h1', true);
                    }
                    $taxonomy = $value['taxonomy'];
                    $result = array_filter($table_feature_archive, function ($item) use ($taxonomy) {
                        return $item['attr'] === $taxonomy;
                    });
                ?>
                    <td class="td_res <?= $result ? 'tab:hidden tab:text-[12px]' : 'hidden' ?>" data-title="<?= get_post_by_slug($value['taxonomy']) ?> : "><span class="line-clamp-1 whitespace-nowrap">
                            <?= $found_key !== false ? !empty($meta) ? $meta : $list_tax_content_table[$found_key]['name'] : '' ?>
                        </span>
                    </td>
                <?php } ?>
                <td class="tab:hidden" data-title="بروزرسانی : " data-order="<?= $get_price_change_info->latest_date ? strtotime($get_price_change_info->latest_date) : 0 ?>">
                    <div class="flex items-center justify-center gap-3 whitespace-nowrap">
                        <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                        <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('d . m . Y', $get_price_change_info->latest_date) : "" ?></span>
                    </div>
                </td>
                <td data-title="قیمت : " data-order="<?= @floor($get_price_change_info->latest_price) ?>">
                    <div class="flex items-center justify-center gap-1">
                        <?php if ($get_price_change_info->latest_price != 0) { ?>
                            <span class="text-[15px] text-[#1f4983] price tab:text-[14px]"><?= @number_format($get_price_change_info->latest_price) ?></span>
                            <span class="text-[12px] text-[#7f92ab] tab:hidden">تـــومـان</span>
                        <?php } else { ?>
                            <span class='text-[14px] text-[#7f92ab] whitespace-nowrap tab:text-[12px]'>تماس بگیرید</span>
                        <?php } ?>
                    </div>
                </td>
                <td class="tab:hidden" data-title="نوسان : " data-order="<?= $get_price_change_info->price_change == "decrease" ? '-' : '+' ?><?= @$get_price_change_info->percentage_change ?? 0 ?>">
                    <div class=" flex items-center justify-center gap-3 tab:gap-1">
                        <div class="flex items-center gap-[2px] color tab:hidden">
                            <i class="icon-arrow-top-s text-[6px]"></i>
                            <span class="text-[17px] tab:text-[14px]"><?= @$get_price_change_info->percentage_change ?></span>
                            <span class="text-[10px]">%</span>
                        </div>
                        <div class="flex items-center gap-1 price_difference color">
                            <span class="text-[16px] tab:text-[14px]"><?= @$get_price_change_info->price_difference ?></span>
                            <?php if ($get_price_change_info->price_difference != "ثابت") { ?>
                                <span class='text-[12px] tab:text-[10px]'>تـــومـان</span>
                            <?php } ?>
                        </div>
                    </div>
                </td>
                <td class="">
                    <div class="flex items-center justify-center gap-4 tab:gap-1">
                        <span data-price="<?= @(int)($get_price_change_info->latest_price) ?>" data-description="<?= @esc_attr($description_unit) ?>" data-units='<?= $list_unit_product ? json_encode($list_unit_product) : '' ?>' class='text-[13px] text-[#233564] font-bold flex items-center gap-2 cursor-pointer whitespace-nowrap openPoupupAddToCart'>
                            <span class="tab:hidden"> ثبت سفارش</span>
                            <i class="icon-cart1 text-[17px] text-[#0de692]"></i>
                        </span>
                        <i class="chart-icon icon-chart1 text-[17px] text-[#87a5a5] cursor-pointer transition-3s hover:text-[#f23248] tab:hidden"></i>
                    </div>
                </td>
            </tr>
        <?php }
        wp_reset_query();
        wp_reset_postdata(); ?>
    </tbody>
</table>