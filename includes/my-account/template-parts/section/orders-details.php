<?php
$order_id = $wp_query->query_vars['my-account/orders'];
$post = get_post($order_id);
if ($post == null) {
    wp_redirect(home_url() . "/my-account/orders");
}
$user_id_order = get_post_meta($order_id, 'user_id', true);
if ($user_id != $user_id_order) {
    wp_redirect(home_url() . "/my-account/orders");
}
$total_order = get_post_meta($order_id, 'total_order', true);
$order_items = get_post_meta($order_id, 'list_product', true);
$order_items = json_decode($order_items);
$get_list_order_status = get_list_order_status();
$list_cat = json_decode(get_post_meta($order_id, 'list_cat_order', true), true);
?>
<div class="bg-white rounded-xl py-10 mb-10 shadow-[0px_2px_0px_0px_#DDE4ED7F] sm:py-5 ">
    <div class="px-12 pb-10 border-b border-[#e9edf3] sm:px-6 sm:pb-6">
        <span class='text-[16px] text-[#6b798d] font-bold'>جزئیات سفارش</span>
    </div>
    <div class="px-12 flex items-center gap-12 py-10 border-b border-[#e9edf3] flex-wrap sm:px-6 sm:gap-x-6 sm:gap-y-3 sm:py-5">
        <div class="flex flex-col gap-2">
            <span class='text-[13px] text-[#8e9cb1] font-bold'>شماره سفارش</span>
            <span class='text-[13px] text-[#47566b] font-bold'><?= $order_id ?></span>
        </div>
        <div class="flex flex-col gap-2 grow">
            <span class='text-[13px] text-[#8e9cb1] font-bold'>محصولات</span>
            <?php if (!empty($list_cat) && is_array($list_cat)) { ?>
                <div class="flex items-center ListNameProduct">
                    <?php foreach ($list_cat as $key => $value) {
                    ?>
                        <span class="item"><?= @$value['name'] ?></span>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <span class="text-[#47566b] text-[13px]">سفارش شماره <?php the_ID() ?>#</span>
            <?php } ?>

        </div>
        <div class="flex flex-col gap-2">
            <span class='text-[13px] text-[#8e9cb1] font-bold'>تاریخ سفارش</span>
            <span class='text-[13px] text-[#47566b] font-bold'><?= get_the_date('d . m . Y', $order_id) ?></span>
        </div>
        <div class="flex flex-col gap-2">
            <span class='text-[13px] text-[#8e9cb1] font-bold'>وضعیت سفارش</span>
            <span class='text-[13px] text-[#47566b] font-bold flex items-center gap-2'>
                <?= @$get_list_order_status[get_post_status($order_id)]['label'] ?>
                <span class="w-[14px] h-[6px] rounded-xl flex items-color-status <?= @$get_list_order_status[get_post_status($order_id)]['color'] ?>"></span>
            </span>
        </div>
        <div class="flex flex-col gap-2">
            <span class='text-[13px] text-[#8e9cb1] font-bold'>قیمت کل</span>
            <span class='text-[15px] text-[#47566b] font-bold flex items-center gap-2'>
                <?= @number_format($total_order) ?>
                <span class='text-[12px] text-[#47566b] font-bold'>تومان</span></span>
        </div>
    </div>
    <ul class="px-12 mb-10 border-b border-[#e9edf3] sm:px-6">
        <?php foreach ($order_items as $key => $item) {
            $id = $item->ID;
        ?>
            <li class="py-7 pl-3 border-b border-[#e9edf3] flex items-center last:border-none flex-wrap lg:gap-x-3 lg:gap-y-1 sm:py-4">
                <span class='text-[16px] text-[#323e50] font-bold grow'><?= @$item->post_title ?></span>
                <div class="flex items-center gap-10 pl-8 ml-8 border-l border-[#bbc6d5] lg:border-l-0">
                    <?php if (isset($item->unit_sale) && !empty($item->unit_sale)) { ?>
                        <span class='text-[13px] text-[#8e9cb1] font-bold'>قیمت هر <?= @$item->unit_sale ?></span>
                    <?php } ?>
                    <ins class='text-[16px] text-[#47566b] font-bold flex gap-2 items-center'>
                        <?= @number_format($item->price) ?>
                        <span class='text-[12px] text-[#47566b] font-bold'>تومان</span></ins>
                </div>
                <div class="flex items-center gap-10">
                    <span class='text-[13px] text-[#8e9cb1] font-bold'>سفارش این محصول</span>
                    <ins class='text-[16px] text-[#47566b] font-bold flex gap-2 items-center'>
                        <?= @$item->count ?>
                        <span class='text-[12px] text-[#47566b] font-bold'><?= @$item->unit_sale ?></span></ins>
                </div>
            </li>
        <?php } ?>
    </ul>
    <div class="px-12 flex items-center gap-5 sm:px-6 sm:justify-center">
        <!-- <span class='text-[13px] text-[#1a4a95] font-bold bg-[#f7f8fa] rounded-xl px-8 py-5 border border-[#e5e8f0] shadow-[0px_0px_1px_0px_#b6c1d640] text-center'>دریافت
            فاکتور</span>
        <span class='text-[14px] text-[#1a4a95] font-bold bg-[#ffffff] rounded-xl px-8 py-5 border border-[#e5e8f0] shadow-[0px_0px_1px_0px_#b6c1d640] text-center'>جزئیات
            پرداخت</span> -->
    </div>
</div>