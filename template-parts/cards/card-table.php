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
$list_tax_head_table = get_terms_except_product($post_first, ['product_producer', 'product_category']);

?>
<div class="rounded-xl mb-9 shadow-[0px_2px_0px_0px_#DDE4ED80]">
    <div class="bg-[#ffffff] rounded-[15px_15px_0px_0px] flex items-center gap-7 px-7 py-9 border-b border-[#e9edf3] md:flex-wrap">
        <span class='text-[17px] text-[#f03147] font-bold'> <?= @$item_producer->producer_name ?></span>
        <div class="flex items-center gap-4 grow">
            <span class='text-[13px] text-[#99a5b6] font-bold'>آخرین بروزرسانی :</span>
            <span class='text-[13px] text-[#99a5b6] font-bold'>30 . 12 . 1402</span>
            <span class='text-[13px] text-[#7a8594] font-bold'>30 : 20</span>
        </div>
        <div class="flex items-stretch gap-2 h-[28px]">
            <span class="flex items-center justify-center rounded-lg w-[28px] bg-[#fff4db] text-[14px] text-[#b39d6a] cursor-pointer print-table"><i class="icon-print"></i></span>
            <?php $producer_id = (int)$item_producer->producer_id; ?>
            <span class="flex items-center justify-center rounded-lg w-[28px]  bg-[#e2f0ff] text-[14px] text-co-blue font-bold cursor-pointer share-single-event" data-title="<?= @$item_producer->producer_name ?>" data-url="<?= get_term_link($producer_id) ?>" data-homeurl="<?= home_url() ?>"><i class="icon-share"></i></span>
            <!-- <span class="flex items-center justify-center rounded-lg w-[28px] bg-[#e2f3eb] text-[14px] text-[#17995d] font-bold">x</span> -->
        </div>
    </div>
    <table class="TableProduct rounded-[0px_0px_15px_15px] TableProductHome table-product-archive display w-full bg-[#ffffff]">
        <thead class="">
            <tr class="border-b border-[#e9edf3] font-bold text-[13px] text-co-gray2 text-center">
                <th class="py-7 text-right">
                    <span class="whitespace-nowrap">عنــوان محصول</span>
                </th>
                <?php foreach ($list_tax_head_table as $key => $value) { ?>
                    <th>
                        <span class="whitespace-nowrap"><?= get_post_by_slug($value['taxonomy']) ?></span>
                    </th>
                <?php } ?>
                <th>
                    <span class="whitespace-nowrap">
                        تــاریـخ بــروزرســانی
                    </span>
                </th>
                <th class="pric-col">
                    <div class="flex items-center whitespace-nowrap">
                        قیمت
                        <span class="text-[13px] text-white font-bold bg-[#c2c9d3] rounded-2xl px-1 py-1 mr-1">تومان</span>
                    </div>
                </th>
                <th>نــوسان</th>
                <th>خـــــرید</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($query_post->have_posts()) {
                $query_post->the_post();
                $list_tax_content_table = get_terms_except_product(get_the_ID(), ['product_producer', 'product_category']);
                $get_price_change_info = get_price_change_info(get_the_ID()); ?>
                <tr class="border-b border-[#e9edf3] last:border-none font-bold text-[13px] text-co-gray2 py-5 text-center row-product <?= @$get_price_change_info->price_change ?>" data-id="<?php the_ID() ?>">
                    <td class="font-bold text-[13px] text-co-gray2 py-5 text-right title td-title">
                        <a href="<?php the_permalink() ?>" class="max-w-[170px] min-w-[170px] title line-clamp-1 tab:max-w-[100px] tab:min-w-[100px]"><?php the_title(); ?></ش>
                    </td>
                    <?php foreach ($list_tax_head_table as $key => $value) {
                        $found_key = array_search($value['taxonomy'], array_column($list_tax_content_table, 'taxonomy'));
                    ?>
                        <td><span class="line-clamp-1 whitespace-nowrap "><?= $found_key !== false ? $list_tax_content_table[$found_key]['name'] : '' ?></span></td>
                    <?php } ?>
                    <td>
                        <div class="flex items-center gap-2 date">
                            <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                            <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('Y/m/d', $get_price_change_info->latest_date) : "" ?></span>
                        </div>
                    </td>
                    <td class="font-bold text-[20px] text-co-blue text-center latest_price" data-order="<?= @floor($get_price_change_info->latest_price) ?>"><ins class="price"><?= @number_format($get_price_change_info->latest_price) ?></ins></td>
                    <td data-order="<?= $get_price_change_info->price_change == "decrease" ? '-' : '+' ?><?= @$get_price_change_info->percentage_change ?? 0 ?>" class="font-bold text-[20px] text-co-blue text-center percentage_change">
                        <div class="flex items-center justify-center">
                            <span class="min-w-[30px] text-center percentage_change_ins"><?= @$get_price_change_info->percentage_change ?></span>
                            <i class="icon-status w-[18px] h-[14px]  text-[9px] text-white p-1 rounded-2xl inline-flex items-center justify-center mx-1"></i>
                        </div>
                    </td>
                    <td class="AddtoCart cursor-pointer"><i class="icon-cart1 text-[16px] text-co-blue"></i></td>
                </tr>
            <?php }
            wp_reset_query();
            wp_reset_postdata();
            ?>
        </tbody>
    </table>
</div>