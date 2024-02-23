<?php
$post_status = $_GET['post_status'] ? sanitize_text_field($_GET['post_status']) : "all";
$get_list_order_status = get_list_order_status();
$page = get_page_number_from_url();
$args = array(
    'post_type' => 'shop_order',
    'meta_key' => 'user_id',
    'meta_value' => $user_id,
    'meta_compare' => '=',
    'posts_per_page' => 4,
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
<div class="bg-white rounded-xl mb-10 overflow-hidden shadow-[0px_2px_0px_0px_#DDE4ED7F]">
    <div class="flex items-center justify-between px-12 border-b border-[#e9edf3] flex-wrap md:flex-col md:gap-3 md:py-6">
        <div class="flex items-center gap-7 md:flex-col md:gap-3 md:w-full">
            <span class='text-[16px] text-[#6b798d] font-bold'>لیست سفارشات</span>
            <ul class="listActive flex items-center md:overflow-auto md:w-full">
                <li><a class='inline-flex text-[13px] text-[#6b798d] font-bold px-3 py-10 whitespace-nowrap md:py-3 <?= $post_status == 'all' ? "active" : '' ?>' href="<?= add_query_arg('post_status', 'all', home_url() . "/my-account/orders") ?>"><?= @$value['label'] ?>همه</a></li>
                <?php foreach ($get_list_order_status as $key => $value) {
                ?>
                    <li><a class='inline-flex text-[13px] text-[#6b798d] font-bold px-3 py-10 whitespace-nowrap md:py-3 <?= $post_status == $value['name'] ? "active" : '' ?>' href="<?= add_query_arg('post_status', $value['name'], home_url() . "/my-account/orders") ?>"><?= @$value['label'] ?></a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
    <?php if (0 && $query_orders->have_posts()) { ?>
        <table class="display nowrap tabel_panel" style="width:100%">
            <thead>
                <tr class="border-b border-[#e9edf3]">
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 pl-1 pr-12'>شماره سفارش</th>
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 px-1' data-priority="1">محصولات</th>
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 px-1'>تاریخ سفارش</th>
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 px-1'>وضعیت سفارش</th>
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 px-1'>قیمت کل</th>
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 px-1'></th>
                </tr>
            </thead>
            <tbody>
                <?php while ($query_orders->have_posts()) {
                    $query_orders->the_post();
                    $total_order = get_post_meta(get_the_ID(), 'total_order', true);
                    $list_cat = json_decode(get_post_meta(get_the_ID(), 'list_cat_order', true), true);
                ?>
                    <tr class="border-b border-[#e9edf3]">
                        <td class='text-[12px] text-[#47566b] font-bold py-7 pl-1 pr-12'><?= get_the_ID() ?></td>
                        <td class='text-[13px] text-[#47566b] font-bold py-7 px-1 relative'>
                            <a href="<?= home_url() . "/my-account/orders/" . get_the_ID() ?>" class="absolute top-0 left-0 bottom-0 right-0 w-full h-full z-20"></a>
                            <?php if (!empty($list_cat) && is_array($list_cat)) { ?>
                                <div class="ListNameProduct inline-flex">
                                    <?php foreach ($list_cat as $key => $value) {
                                    ?>
                                        <span class="item"><?= @$value['name'] ?></span>
                                    <?php } ?>
                                </div>
                            <?php } else { ?>
                                <span class="text-[#47566b] text-[13px]">سفارش شماره <?php the_ID() ?>#</span>
                            <?php } ?>
                        </td>
                        <td class='text-[13px] text-[#47566b] font-bold py-7 px-1'><?= get_the_date('d . m . Y') ?></td>
                        <td class='text-[13px] text-[#47566b] font-bold py-7 px-1'>
                            <div class="flex items-center gap-2">
                                <?= @$get_list_order_status[get_post_status()]['label'] ?>
                                <em class="w-[14px] h-[6px] rounded-lg flex items-color-status <?= @$get_list_order_status[get_post_status()]['color'] ?>"></em>
                            </div>
                        </td>
                        <td class='text-[13px] text-[#47566b] font-bold py-7 px-1'>
                            <div class="flex items-center gap-2">
                                <span class="text-[15px] text-[#47566b] font-bold"><?= @number_format($total_order) ?></span>
                                تومان
                            </div>
                        </td>
                        <td class='text-[13px] text-[#47566b] font-bold py-7 px-1'>
                            <a href="<?= home_url() . "/my-account/orders/" . get_the_ID() ?>" class="flex items-center gap-5">
                                مشاهده جزئیات
                                <i class="icon-eyes1 text-[17px] text-[#f03147]"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php
        wp_reset_query();
        wp_reset_postdata();
    } else { ?>
        <span class="text-[13px] text-[#f03147] font-bold text-center flex justify-center p-5 pt-7">هیچ سفارشی وجود ندارد</span>
    <?php } ?>
    <?= custom_pagination($query_orders, 'pagination-wrap-table', true) ?>
</div>