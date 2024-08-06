<?php
$post_status = $_GET['post_status'] ? sanitize_text_field($_GET['post_status']) : "all";
$get_list_order_status = get_list_order_status();
$page = get_page_number_from_url();
$args = array(
    'post_type' => 'shop_order',
    'meta_key' => 'user_id',
    'meta_value' => $user_id,
    'meta_compare' => '=',
    'posts_per_page' => 6,
    'paged' => $page ? $page : 1
);
if ($post_status == 'all') {
    $args['post_status'] = array_keys($get_list_order_status);
} elseif (array_search($post_status, array_column($get_list_order_status, 'name')) !== false) {
    $args['post_status'] = $post_status;
} else {
    $args['post_status'] = array_keys($get_list_order_status);
}
$query_orders = new WP_Query($args);

?>
<div class="drop-shadow-content-sidebar pt-12 pb-9 mb-9 tab:px-4 tab:py-7">
    <div class="flex items-center gap-10 border-b border-[#d5e6e6] mx-9 pb-10 a-md:flex-col a-md:gap-3 tab:pb-3 tab:m-0">
        <span class='text-[17px] text-[#6d8c8c] font-bold a-md:text-[14px]'>لیست سفارش ها</span>
        <div class="select-vip panel-select">
            <div class="select-onclick hidden flex items-center justify-between text-[14px] px-5 py-5 border rounded-lg">
                <span class="text text-[14px] text-[#6c8c8c] font-bold">همه</span>
                <i class="icon-arrow-btn text-[7px] text-[#233564]"></i>
            </div>
            <?php if (isset($get_list_order_status) && !empty($get_list_order_status)) { ?>
                <ul class="tab-title-select panel-order flex items-center">
                    <li><a class='item item-css text-[14px] text-[#86a4a4] font-bold px-[10px] cursor-pointer <?= $post_status == 'all' ? "active" : '' ?>' href="<?= add_query_arg('post_status', 'all', home_url() . "/my-account/orders") ?>"><?= @$value['label'] ?>همه</a></li>
                    <?php foreach ($get_list_order_status as $key => $value) {
                    ?>
                        <li><a class='item item-css text-[14px] text-[#86a4a4] font-bold px-[10px] cursor-pointer <?= $post_status == $value['name'] ? "active" : '' ?>' href="<?= add_query_arg('post_status', $value['name'], home_url() . "/my-account/orders") ?>"><?= @$value['label'] ?></a></li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>
    </div>
    <?php if ($query_orders->have_posts()) { ?>
        <div class="px-10 tab:px-0">
            <table class="w-full table-order-panel product-list mb-8" style="width: 100%;">
                <thead>
                    <tr class='text-[14px] text-[#86a4a4] font-bold'>
                        <th class="py-7 whitespace-nowrap tab:py-6">
                            شماره سفارش
                        </th>
                        <th class="whitespace-nowrap">
                            محصولات
                        </th>
                        <th class="whitespace-nowrap">
                            مبلغ
                        </th>
                        <th class="whitespace-nowrap">
                            تاریخ ثبت سفارش
                        </th>
                        <th class="whitespace-nowrap">
                            وضعیت
                        </th>
                        <th class="whitespace-nowrap">
                            عملیات
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($query_orders->have_posts()) {
                        $query_orders->the_post();
                        $total_order = get_post_meta(get_the_ID(), 'total_order', true);
                        $list_cat = json_decode(get_post_meta(get_the_ID(), 'list_cat_order', true), true);
                    ?>
                        <tr class="border-b border-[#d5e6e6]">
                            <td class='text-[15px] text-[#233564] font-bold py-[30px] tab:py-5'>
                                <?php the_ID() ?>
                            </td>
                            <td>
                                <?php if (!empty($list_cat) && is_array($list_cat)) { ?>
                                    <ul class="text-[14px] text-[#233564] font-bold flex items-center flex-wrap list-cat-quick">
                                        <?php foreach ($list_cat as $key => $value) {
                                        ?>
                                            <li class="item"><?= @$value['name'] ?></li>
                                        <?php } ?>
                                    </ul>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <ins class='text-[15px] text-[#233564] font-bold no-underline'><?= @number_format($total_order) ?></ins>
                                    <span class='text-[13px] text-[#233564] font-bold'>تومان</span>
                                </div>
                            </td>
                            <td class='text-[15px] text-[#233564] font-bold'>
                                <?= get_the_date('d . m . Y') ?>
                            </td>
                            <td class='status-order text-[14px] font-bold'>
                                <?= @$get_list_order_status[get_post_status()]['label'] ?>
                            </td>
                            <td>
                                <a href="<?= home_url() . "/my-account/orders/" . get_the_ID() ?>" class='show text-[14px] text-[#233564] font-bold border border-[#ddecec] rounded-[12px] bg-white px-5 pb-1 pt-2 inline-flex'>
                                    مشاهده</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php
        wp_reset_query();
        wp_reset_postdata();
    } else { ?>
        <span class="text-[14px] text-[#f03147] font-bold text-center flex justify-center p-5 pt-7">هیچ سفارشی وجود ندارد</span>
    <?php } ?>
    <?= custom_pagination($query_orders, 'pagination-wrap-panel mx-9 tab:mx-0', true) ?>
</div>