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
<div class="drop-shadow-content-sidebar pt-12 pb-9 mb-9 tab:px-4 tab:py-7">
    <div class="flex items-center gap-10 border-b border-[#d5e6e6] mx-9 pb-10 a-md:flex-col a-md:gap-3 tab:pb-3 tab:m-0">
        <span class='text-[17px] text-[#6d8c8c] font-bold a-md:text-[14px]'>لیست سفارش ها</span>
        <div class="select-vip panel-select">
            <div class="select-onclick hidden flex items-center justify-between text-[13px] px-5 py-5 border rounded-lg">
                <span class="text text-[13px] text-[#6c8c8c] font-bold">همه</span>
                <i class="icon-arrow-btn text-[7px] text-[#233564]"></i>
            </div>
            <ul class="tab-title-select panel-order flex items-center">
                <li class="item text-[13px] text-[#86a4a4] font-bold px-[10px] cursor-pointer active">در
                    انتظار بررسی</li>
                <li class="item text-[13px] text-[#86a4a4] font-bold px-[10px] cursor-pointer">تایید شده
                </li>
                <li class="item text-[13px] text-[#86a4a4] font-bold px-[10px] cursor-pointer">تکمیل شده
                </li>
            </ul>
        </div>
    </div>
    <div class="px-10 tab:px-0">
        <table class="w-full table-order-panel product-list mb-8" style="width: 100%;">
            <thead>
                <tr class='text-[13px] text-[#86a4a4] font-bold'>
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
                <tr class="border-b border-[#d5e6e6]">
                    <td class='text-[15px] text-[#233564] font-bold py-[30px] tab:py-5'>
                        121287676
                    </td>
                    <td>
                        <ul class="text-[14px] text-[#233564] font-bold flex items-center flex-wrap list-cat-quick">
                            <li>تیرآهن</li>
                            <li>میلگرد آجدار</li>
                            <li>نبشی</li>
                        </ul>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <ins class='text-[15px] text-[#233564] font-bold no-underline'>56,625,320</ins>
                            <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                        </div>
                    </td>
                    <td class='text-[15px] text-[#233564] font-bold'>
                        30 . 12 . 1402
                    </td>
                    <td class='status-order text-[14px] font-bold'>
                        در حال بررسی
                    </td>
                    <td>
                        <a href="" class='show text-[14px] text-[#233564] font-bold border border-[#ddecec] rounded-[12px] bg-white px-5 pb-1 pt-2 inline-flex'>
                            مشاهده</a>
                    </td>
                </tr>
                <tr class="border-b border-[#d5e6e6]">
                    <td class='text-[15px] text-[#233564] font-bold py-[30px] tab:py-5'>
                        121287676
                    </td>
                    <td>
                        <ul class="text-[14px] text-[#233564] font-bold flex items-center flex-wrap list-cat-quick">
                            <li>تیرآهن</li>
                            <li>میلگرد آجدار</li>
                            <li>نبشی</li>
                        </ul>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <ins class='text-[15px] text-[#233564] font-bold no-underline'>56,625,320</ins>
                            <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                        </div>
                    </td>
                    <td class='text-[15px] text-[#233564] font-bold'>
                        30 . 12 . 1402
                    </td>
                    <td class='status-order text-[14px] font-bold'>
                        در حال بررسی
                    </td>
                    <td>
                        <a href="" class='show text-[14px] text-[#233564] font-bold border border-[#ddecec] rounded-[12px] bg-white px-5 pb-1 pt-2 inline-flex'>
                            مشاهده</a>
                    </td>
                </tr>
                <tr class="border-b border-[#d5e6e6]">
                    <td class='text-[15px] text-[#233564] font-bold py-[30px] tab:py-5'>
                        121287676
                    </td>
                    <td>
                        <ul class="text-[14px] text-[#233564] font-bold flex items-center flex-wrap list-cat-quick">
                            <li>تیرآهن</li>
                            <li>میلگرد آجدار</li>
                            <li>نبشی</li>
                        </ul>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <ins class='text-[15px] text-[#233564] font-bold no-underline'>56,625,320</ins>
                            <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                        </div>
                    </td>
                    <td class='text-[15px] text-[#233564] font-bold'>
                        30 . 12 . 1402
                    </td>
                    <td class='status-order text-[14px] font-bold'>
                        در حال بررسی
                    </td>
                    <td>
                        <a href="" class='show text-[14px] text-[#233564] font-bold border border-[#ddecec] rounded-[12px] bg-white px-5 pb-1 pt-2 inline-flex'>
                            مشاهده</a>
                    </td>
                </tr>
                <tr class="border-b border-[#d5e6e6]">
                    <td class='text-[15px] text-[#233564] font-bold py-[30px] tab:py-5'>
                        121287676
                    </td>
                    <td>
                        <ul class="text-[14px] text-[#233564] font-bold flex items-center flex-wrap list-cat-quick">
                            <li>تیرآهن</li>
                            <li>میلگرد آجدار</li>
                            <li>نبشی</li>
                        </ul>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <ins class='text-[15px] text-[#233564] font-bold no-underline'>56,625,320</ins>
                            <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                        </div>
                    </td>
                    <td class='text-[15px] text-[#233564] font-bold'>
                        30 . 12 . 1402
                    </td>
                    <td class='status-order text-[14px] font-bold'>
                        در حال بررسی
                    </td>
                    <td>
                        <a href="" class='show text-[14px] text-[#233564] font-bold border border-[#ddecec] rounded-[12px] bg-white px-5 pb-1 pt-2 inline-flex'>
                            مشاهده</a>
                    </td>
                </tr>
                <tr class="border-b border-[#d5e6e6]">
                    <td class='text-[15px] text-[#233564] font-bold py-[30px] tab:py-5'>
                        121287676
                    </td>
                    <td>
                        <ul class="text-[14px] text-[#233564] font-bold flex items-center flex-wrap list-cat-quick">
                            <li>تیرآهن</li>
                            <li>میلگرد آجدار</li>
                            <li>نبشی</li>
                        </ul>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <ins class='text-[15px] text-[#233564] font-bold no-underline'>56,625,320</ins>
                            <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                        </div>
                    </td>
                    <td class='text-[15px] text-[#233564] font-bold'>
                        30 . 12 . 1402
                    </td>
                    <td class='status-order text-[14px] font-bold'>
                        در حال بررسی
                    </td>
                    <td>
                        <a href="" class='show text-[14px] text-[#233564] font-bold border border-[#ddecec] rounded-[12px] bg-white px-5 pb-1 pt-2 inline-flex'>
                            مشاهده</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap-panel mx-9 tab:mx-0">
        <span aria-current="page" class="page-numbers current">1</span>
        <a class="page-numbers" href="#" data-wpel-link="internal">2</a>
        <a class="page-numbers" href="#" data-wpel-link="internal">3</a>
        <span class="page-numbers dots">…</span>
        <a class="page-numbers" href="#" data-wpel-link="internal">4</a>
        <a class="next page-numbers" href="#" data-wpel-link="internal"><i class="icon icon-arrrow-left"></i></a>
    </div>
</div>