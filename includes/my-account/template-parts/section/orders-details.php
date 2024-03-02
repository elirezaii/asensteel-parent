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
<div class="drop-shadow-content-sidebar py-12 mb-9 tab:py-7">
    <div class="flex items-center gap-5 pb-11 mb-8 border-b border-[#d5e6e6] mx-11 tab:mx-4 tab:mb-4 tab:pb-4">
        <span class='text-[17px] text-[#6d8c8c] font-bold'>جزئیات سفارش</span>
        <span class='text-[17px] text-[#6d8c8c] font-bold'><?= $order_id ?></span>
    </div>
    <div class="flex items-center flex-wrap gap-8 pb-9 mx-11 tab:mx-4 a-sxl:gap-4 ">
        <div class="flex flex-col gap-2">
            <span class='text-[13px] text-[#86a4a4] font-bold'>شماره سفارش</span>
            <span class='text-[15px] text-[#233564] font-bold'><?= $order_id ?></span>
        </div>
        <?php if (!empty($list_cat) && is_array($list_cat)) { ?>
            <div class="flex flex-col gap-2 ml-28 tab:ml-0">
                <span class='text-[13px] text-[#86a4a4] font-bold'>محصولات</span>
                <ul class="text-[14px] text-[#233564] font-bold flex items-center list-cat-quick">
                    <?php foreach ($list_cat as $key => $value) {
                    ?>
                        <li class="item"><?= @$value['name'] ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
        <div class="flex flex-col gap-2 ml-20 tab:ml-0">
            <span class='text-[13px] text-[#86a4a4] font-bold'>مبلغ</span>
            <span class='flex items-center gap-1'>
                <span class='text-[15px] text-[#233564] font-bold'><?= @number_format($total_order) ?></span>
                <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
            </span>
        </div>
        <div class="flex flex-col gap-2">
            <span class='text-[13px] text-[#86a4a4] font-bold'>تاریخ ثبت سفارش</span>
            <span class='text-[15px] text-[#233564] font-bold'><?= get_the_date('d . m . Y', $order_id) ?></span>
        </div>
        <div class="flex flex-col gap-2 mr-auto tab:mr-0">
            <span class='text-[13px] text-[#86a4a4] font-bold'>وضعیت</span>
            <span class='text-[14px] text-[#233564] font-bold'><?= @$get_list_order_status[get_post_status($order_id)]['label'] ?></span>
        </div>
    </div>
    <div class="step-by-step-cart grid grid-flow-col border-y border-[#d5e6e6] mb-16 a-sxl:mb-5 a-sxl:grid-cols-4 a-sxl:grid-flow-dense tab:grid-cols-3">
        <div class="item flex flex-col items-center justify-start gap-5 border-x border-[#d5e6e6]">
            <i class="icon-document text-[20px]"></i>
            <span class='text-[13px] font-bold text-center'>بررسی قیمت و
                موجــــودی کالا</span>
        </div>
        <div class="item active flex flex-col items-center justify-start gap-5 border-l border-[#d5e6e6]">
            <i class="icon-document text-[20px]"></i>
            <span class='text-[13px] font-bold text-center'>
                افـزودن بــه سبــــد خرید
                ثبت درخواست اسـتعلام
            </span>
        </div>
        <div class="item flex flex-col items-center justify-start gap-5 border-l border-[#d5e6e6]">
            <i class="icon-document text-[20px]"></i>
            <span class='text-[13px] font-bold text-center'>
                بررسی درخــواست
                توسط کارشناسان
            </span>
        </div>
        <div class="item flex flex-col items-center justify-start gap-5 border-l border-[#d5e6e6]">
            <i class="icon-document text-[20px]"></i>
            <span class='text-[13px] font-bold text-center'>
                صدور پیش
                فاکتــــــــــور
            </span>
        </div>
        <div class="item flex flex-col items-center justify-start gap-5 border-l border-[#d5e6e6]">
            <i class="icon-document text-[20px]"></i>
            <span class='text-[13px] font-bold text-center'>
                پرداخت آنلاین
                پیــش پرداخت
            </span>
        </div>
        <div class="item flex flex-col items-center justify-start gap-5 border-l border-[#d5e6e6]">
            <i class="icon-document text-[20px]"></i>
            <span class='text-[13px] font-bold text-center'>
                تایید سفارش
                و تســویه بـــار
            </span>
        </div>
        <div class="item flex flex-col items-center justify-start gap-5 border-l border-[#d5e6e6]">
            <i class="icon-document text-[20px]"></i>
            <span class='text-[13px] font-bold text-center'>
                بارگیری و حمل کالا
                (صـدور بــــارنــــامه)
            </span>
        </div>
        <div class="item flex flex-col items-center justify-start gap-5 border-l border-[#d5e6e6]">
            <i class="icon-document text-[20px]"></i>
            <span class='text-[13px] font-bold text-center'>
                دریــافت بــــار و
                تکمیل سفارش </span>
        </div>
    </div>
    <div class="flex items-center justify-between pl-28 lx:pl-10 a-md:flex-col a-md:pl-0">
        <table class="table-product-panel" style="width: 100%;">
            <thead class='text-[13px] text-[#86a4a4] font-bold'>
                <th class="py-3 px-12 whitespace-nowrap">لیست محصولات</th>
                <th class="px-12 whitespace-nowrap">مبلغ سفارش</th>
                <th class="px-12 whitespace-nowrap">مقدار سفارش</th>
            </thead>
            <tbody>
                <?php foreach ($order_items as $key => $item) {
                    $id = $item->ID;
                    $count = $item->count ?? 1;
                    $kg = $item->kg ?? 1;
                    $price = $item->price ?? 0;
                ?>
                    <tr>
                        <td class="px-12 py-2">
                            <span class='text-[14px] text-[#233564] font-bold'>
                                <?= @$item->post_title ?>
                            </span>
                        </td>
                        <td class="px-12">
                            <div class="flex items-center gap-1">
                                <span class='text-[15px] text-[#233564] font-bold'><?= @number_format(($item->count * $item->kg * $item->price)) ?></span>
                                <span class='text-[15px] text-[#233564] font-bold'>تومان</span>
                            </div>
                        </td>
                        <td class="px-12">
                            <div class="flex items-center gap-1">
                                <span class='text-[15px] text-[#233564] font-bold'><?= @number_format(($item->count * $item->kg)) ?></span>
                                <span class='text-[15px] text-[#233564] font-bold'>کیلوگرم</span>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <i class="icon-document text-[#f2f8f8] text-[135px] a-md:hidden"></i>
    </div>
</div>