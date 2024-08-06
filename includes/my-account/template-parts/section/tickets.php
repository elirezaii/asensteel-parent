<?php
$per_page = $_POST["per_page"] ?? 999;
$page = !empty($_POST["page"]) ? $_POST["page"] : 1;

$user_id = get_current_user_id();
$search = $_POST["search"];
$status =  $_GET["status"] !== null ?  $_GET["status"] : "100";
$search = $_POST["search"];
$get_user_administrator_id = get_user_administrator_id();
$page_first_result = ($page - 1) * $per_page;

$get_ticket = Hsupport_Admin::get_user_tickets_search($user_id, '', $status, $page_first_result, $per_page, $get_user_administrator_id);
$number_of_result = $get_ticket["count"];
$number_of_page = ceil($number_of_result / $per_page);

$fillter = [
    "100" => "همه",
    "2" => "پاسخ داده شده",
    "1" => "در حال بررسی",
    "0" => "بسته شده",
];
?>
<div class="drop-shadow-content-sidebar pt-12 pb-9 mb-9 tab:px-4 tab:py-7">
    <div class="flex items-center gap-10 border-b border-[#d5e6e6] mx-9 pb-10 a-md:flex-col a-md:gap-3 tab:pb-3 tab:m-0">
        <span class='text-[17px] text-[#6d8c8c] font-bold a-md:text-[14px]'>تیکت های پشتیبانی</span>
        <div class="select-vip panel-select">
            <div class="select-onclick hidden flex items-center justify-between text-[14px] px-5 py-5 border rounded-lg">
                <span class="text text-[14px] text-[#6c8c8c] font-bold">همه</span>
                <i class="icon-arrow-btn text-[7px] text-[#233564]"></i>
            </div>
            <?php if (isset($fillter) && !empty($fillter)) { ?>
                <ul class="tab-title-select panel-order flex items-center">
                    <?php foreach ($fillter as $key => $value) {
                    ?>
                        <li>
                            <a class='item item-css text-[14px] text-[#86a4a4] font-bold px-[10px] cursor-pointer <?= $status == $key ? "active" : '' ?>' href="<?= add_query_arg('status', $key, home_url() . "/my-account/tickets") ?>"><?= @$value ?></a>
                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>
        <a href="<?= home_url() . "/my-account/tickets/00" ?>" class='mr-auto text-[14px] text-[#233564] font-bold flex items-center gap-6 a-md:gap-3 a-md:text-[14px]'>
            ارسال تیکت
            <i class="icon-positive w-10 h-10 border border-[#e7f2f2] rounded-[9px] flex items-center justify-center text-[#233564] text-[9px]"></i>
        </a>
    </div>
    <?php if (isset($get_ticket["list"]) && !empty($get_ticket["list"])) { ?>
        <div class="px-10 tab:px-0">
            <table class="w-full table-order-panel product-list mb-8" style="width: 100%;">
                <thead>
                    <tr class='text-[14px] text-[#86a4a4] font-bold'>
                        <th class="py-7 whitespace-nowrap tab:py-6">
                            شماره تیکت
                        </th>
                        <th class="whitespace-nowrap">
                            عنوان
                        </th>
                        <th class="whitespace-nowrap">
                            دپارتمان
                        </th>
                        <th class="whitespace-nowrap">
                            وضعیت
                        </th>
                        <th class="whitespace-nowrap">
                            تاریخ ثبت
                        </th>
                        <th class="whitespace-nowrap">
                            عملیات
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($get_ticket["list"] as $key => $ticket) {
                    ?>
                        <tr class="border-b border-[#d5e6e6] text-[14px] text-[#233564] font-bold">
                            <td class='text-[15px] text-[#233564] font-bold py-[30px] tab:py-5'>
                                <?= @esc_attr($ticket->id) ?>
                            </td>
                            <td>
                                <a href="<?= home_url() . "/my-account/tickets/" . @$ticket->id ?>" class="text-[14px] text-[#233564] font-bold flex items-center flex-wrap list-cat-quick">
                                    <?= @esc_attr($ticket->title) ?>
                                </a>
                            </td>
                            <td>
                                <?= @esc_attr($ticket->section) ?>
                            </td>
                            <td class='status-ticket text-[14px] font-bold status_<?= @esc_attr($ticket->status) ?>'>
                                <?= @esc_attr(Hsupport_Admin::get_status_phrase($ticket->status)) ?>
                            </td>
                            <td class='text-[15px] text-[#233564] font-bold'>
                                <?= @esc_attr(get_persian_post_date("Y.m.d", $ticket->created_at)) ?>
                            </td>
                            <td>
                                <a href="<?= home_url() . "/my-account/tickets/" . @$ticket->id ?>" class='show text-[14px] text-[#233564] font-bold border border-[#ddecec] rounded-[12px] bg-white px-5 pb-1 pt-2 inline-flex'>
                                    مشاهده</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php
    } else { ?>
        <span class="text-[14px] text-[#f03147] font-bold text-center flex justify-center p-5 pt-7">هیچ تیکتی ثبت نشده است</span>
    <?php } ?>
</div>