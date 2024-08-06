<?php
if (!class_exists("Hsupport_Admin")) {
    exit();
}
$ticket_id = extract_unique_param_id(null, 'tickets');
$user_id = get_current_user_id();
$has_setting_cap = current_user_can('manage_options');
$ticket_department = get_field("ticket_department", "option");
$errors = [];

if ($ticket_id != 00) {
    if ($has_setting_cap) {
        Hsupport_Admin::update_ticket_visit_database($ticket_id, 1);
    }

    $type = true;
    $ticket_main = Hsupport_Admin::get_ticket($ticket_id)[0];
    $ticket_answers = Hsupport_Admin::get_ticket_answers($ticket_id);

    if (!(($ticket_main->user_id == $user_id) ||  $has_setting_cap)) {
        echo print_msg("به این قسمت دسترسی ندارید");
        exit();
    }

    if (isset($_POST["send-ticket"]) && $ticket_main->status != 0) {
        $ticket_content = sanitize_text_field($_POST["ticket-content"]);
        if (($ticket_content !== null) && (!empty($ticket_content))) {
            if (strlen($ticket_content) < 1000) {
                if ($has_setting_cap) {
                    $status = 2;
                } else {
                    $status = 1;
                }
                $insert_ticket_database = Hsupport_Admin::insert_ticket_answer_database($ticket_id, $user_id, $ticket_content);
                Hsupport_Admin::update_ticket_status_database($ticket_id, $status);
                Hsupport_Admin::update_ticket_visit_database($ticket_id, 0);
                send_ticket_notification($ticket_id);
                wp_redirect(home_url() . "/my-account/tickets/" . @$ticket_id);
            } else {
                $errors[] = "تعداد کلمات توضیحات نمی تواند بیشتر 1000 کلمه باشد";
            }
        }
    }
    if ($has_setting_cap && isset($_POST["close-ticket"])) {
        Hsupport_Admin::update_ticket_status_database($ticket_id, 0);
        wp_redirect(home_url() . "/my-account/tickets/");
    }
} else {
    $type = false;
    if (isset($_POST["send-ticket"])) {
        $ticket_subject = sanitize_text_field($_POST["ticket-subject"]);
        $ticket_content = sanitize_text_field($_POST["ticket-content"]);
        $ticket_section = sanitize_text_field($_POST["ticket-section"]);
        if (isset($ticket_department) && !empty($ticket_department)) {
            if (!in_array($ticket_section, $ticket_department)) {
                $ticket_section = '';
            }
        } else {
            $ticket_section = '';
        }
        //check empty form
        if (!empty($ticket_subject) && !empty($ticket_content)) {
            if (strlen($ticket_subject) < 200 && strlen($ticket_content) < 1000) {
                if ($has_setting_cap) {
                    $status = 2;
                } else {
                    $status = 1;
                }
                $ticket_id = Hsupport_Admin::insert_ticket_database($ticket_subject, $user_id, $status, $ticket_section);
                $insert_ticket_database = Hsupport_Admin::insert_ticket_answer_database($ticket_id, $user_id, $ticket_content);
                send_ticket_notification($ticket_id);
                wp_redirect(home_url() . "/my-account/tickets/" . @$ticket_id);
            } else {
                $errors[] = "تعداد کلمات عنوان تیکت نمی تواند بیشتر از 200 کلمه و تعداد کلمات توضیحات نمی تواند بیشتر 1000 کلمه باشد";
            }
        } else {
            $errors[] = "فیلد ها نمی تواند خالی باشد";
        }
    }
}
if ($has_setting_cap && isset($_POST["close-ticket"])) {
    Hsupport_Admin::update_ticket_status_database($ticket_id, 0);
    wp_redirect(home_url() . "/my-account/tickets/" . @$ticket_id);
}
?>
<?php if (isset($errors) && !empty($errors)) { ?>
    <?php foreach ($errors as $key => $value) {
        print_msg($value);
    ?>
<?php }
} ?>
<div class="drop-shadow-content-sidebar py-12 mb-9 px-10 tab:px-4 tab:py-7">
    <?php if ($type) { ?>
        <div class="flex items-center flex-wrap gap-5 pb-11 mb-11 border-b border-[#d5e6e6] 2xl:gap-2 a-md:pb-4 a-md:mb-4">
            <span class="text-[17px] text-[#6d8c8c] font-bold 2xl:text-[16px]">تیکت</span>
            <span class="text-[16px] text-[#4e6b6b] font-bold 2xl:text-[15px]"><?= @esc_attr($ticket_main->id) ?></span>
            <span class="text-[15px] text-[#4e6b6b] font-bold 2xl:text-[14px]">
                <?= @esc_attr($ticket_main->title) ?>
            </span>
            <span class="text-[14px] text-[#4e6b6b] font-bold mr-auto 2xl:text-[14px] a-md:mr-0">
                <?= @esc_attr(Hsupport_Admin::get_status_phrase($ticket_main->status)) ?>
            </span>
            <span class="text-[14px] text-[#4e6b6b] font-bold 2xl:text-[14px]"><?= @esc_attr($ticket_main->section) ?></span>
            <div class="flex items-center gap-2">
                <span class="text-[13px] text-[#799696] font-bold">تاریخ ثبت</span>
                <span class="text-[15px] text-[#4e6b6b] font-bold 2xl:text-[14px]"><?= @esc_attr(get_persian_post_date("d . m . Y", $ticket_main->created_at)) ?></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[13px] text-[#799696] font-bold">آخرین بروزرسانی</span>
                <span class="text-[15px] text-[#4e6b6b] font-bold 2xl:text-[14px]"><?= @humanTiming(strtotime($ticket_main->updated_at)) ?></span>
            </div>
        </div>
    <?php } else { ?>
        <div class="pb-11 mb-11 border-b border-[#d5e6e6] a-md:mb-4 a-md:pb-4">
            <span class="text-[17px] text-[#6d8c8c] font-bold a-md:text-[14px]">ارسال تیکت جدید</span>
        </div>
    <?php } ?>
    <?php if (isset($ticket_main) && $ticket_main->status == 0) { ?>
        <div class="bg-[#fafaf2] rounded-2xl border border-[#f1f1e0] flex items-center justify-between px-8 py-6 mb-5 a-md:mb-3 a-md:px-4 tab:flex-col tab:py-3">
            <span class="text-[14px] text-[#806f58] font-bold a-md:text-[13px]">تیکت بسته شده
                است ، باید
                تیکت جدید ثبت کنید</span>
            <a href="<?= @home_url() . "/my-account/tickets/00" ?>" class="text-[14px] text-[#7f6b52] font-bold flex items-center gap-6 a-md:gap-2">
                ارسال تیکت جدید
                <i class="icon-edit text-[16px] text-[#927f66]"></i>
            </a>
        </div>
    <?php } ?>
    <?php if ($has_setting_cap) { ?>
        <form method="post" class="mb-10">
            <div class="bg-red-50 rounded-2xl border border-[#f1f1e0] flex items-center justify-center px-8 py-6 mb-5 a-md:mb-3 a-md:px-4 tab:flex-col tab:py-3">
                <button name="close-ticket" class="text-[14px] text-red-500 font-bold flex items-center gap-6 a-md:gap-2">
                    بستن تیکت
                    <i class="icon-edit text-[16px] text-red-500"></i>
                </button>
            </div>
        </form>
    <?php } ?>
    <?php if (!$ticket_main || isset($ticket_main) && $ticket_main->status != 0) { ?>
        <form method="post" class="mb-10">
            <div class="grid grid-cols-3 gap-x-5 gap-8 mb-8 a-md:mb-3 a-md:gap-2">
                <?php if (!$type) { ?>
                    <input name="ticket-subject" type="text" placeholder="عنوان تیکت" class='text-[14px] text-[#6c8c8c] font-bold border border-[#d6e5e5] px-5 py-5 rounded-2xl col-span-2 focus:outline-none tab:col-span-3'>
                    <?php if (isset($ticket_department) && !empty($ticket_department)) { ?>
                        <div class="col-span-1 tab:col-span-3">
                            <select name="ticket-section" class="select2">
                                <?php foreach ($ticket_department as $key => $value) { ?>
                                    <option value="<?= @$value ?>"><?= @$value ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    <?php } ?>
                <?php } ?>
                <textarea name="ticket-content" type="text" placeholder="لطفا پاسخ جدید خود را اینجا وارد نمایید ..." class='text-[14px] text-[#819e9e] font-bold border border-[#d6e5e5] px-5 py-9 rounded-2xl col-span-3 min-h-[250px] outline-none'></textarea>
            </div>
            <div class="flex justify-between items-start gap-4 md:flex-col md:gap-4 tab:flex-col">
                <!-- <div class="flex items-start gap-3 md:w-full">
                    <span class="copy-add-file-upload shadow-send-tickt border border-[#e7f2f2] text-[#233564] text-[14px] rounded-2xl bg-white flex cursor-pointer px-7 py-5">افزودن</span>
                    <div class="flex items-center flex-col gap-3  md:grow ListTicktFile ">
                        <label for="file-tickt-1" class="item-file shadow-send-tickt flex items-center justify-between gap-3 px-7 py-[21px] border border-[#e7f2f2] rounded-2xl bg-white min-w-[230px] cursor-pointer md:w-full md:min-w-0 tab:min-w-0">
                            <span class="text-[13px] text-[#233564] font-bold">فایل خود را انتخاب کنید</span>
                            <i class="icon-folder text-[#233564] text-[17px]"></i>
                            <input id="file-tickt-1" type="file" class="hidden" name="file-tickt[]">
                        </label>
                    </div>
                </div> -->
                <button name="send-ticket" type="submit" class="drop-shadow-submit-panel text-[16px] text-[#ffffff] font-bold bg-[#233564] rounded-[16px] px-10 py-[18px] tab:py-4">ارســـال</button>
            </div>
        </form>
    <?php } ?>
    <?php if ($type) { ?>
        <?php if ($ticket_answers) { ?>
            <ul>
                <?php foreach ($ticket_answers as $ticket) { ?>
                    <?php
                    $author_obj = get_user_by('id', $ticket->user_id);
                    if (user_can($ticket->user_id, 'manage_options')) {
                        $is_supporter = true;
                    } else {
                        $is_supporter = false;
                    }
                    ?>
                    <li>
                        <div class="item-ticket flex items-start gap-5 a-md:gap-2 <?= $ticket->supporter ? 'supporter' : '' ?>">
                            <?php if ($is_supporter) { ?>
                                <span class='text-[14px] text-[#4e6b6b] font-bold a-md:text-[14px]'>پاسخ کارشناس <?= @esc_attr($ticket->supporter_name) ?> به شما</span>
                            <?php } else { ?>
                                <div class="min-w-[44px] h-11 rounded-2xl bg-[#f7ead4] flex items-center justify-center a-md:min-w-[20px] a-md:h-5">
                                    <i class="icon-user text-white text-[17px] a-md:text-[14px]"></i>
                                </div>
                            <?php } ?>
                            <div>
                                <div class="bg-[#f8f9f9] rounded-[20px] px-7 py-8 text-[13px] text-[#6a7f7f] leading-[2.3] mb-2 max-w-[770px] a-md:leading-[2] a-md:px-3 a-md:py-4">
                                    <?= esc_attr($ticket->messages) ?>
                                </div>
                                <div class="flex items-center gap-5 box-attach">
                                    <span class="text-[14px] text-[#afb6b6] font-bold"><?= @esc_attr(get_persian_post_date("d . m . Y", $ticket->created_at)) ?></span>
                                    <!-- <a href="" class="text-[14px] text-[#233564] font-bold flex items-center gap-2 tab:text-[13px] tab:gap-1">
                                        <i class="icon-document text-[14px] text-[#f23248]"></i>
                                        دانلود فایل ضمیمه
                                    </a> -->
                                </div>
                            </div>
                        </div>
                    </li>
                <?php
                } ?>
            </ul>
    <?php }
    } ?>
</div>