<?php
$receive_notifications_inquiry = get_field("receive_notifications_inquiry", 'option')
?>
<div class="box-poupup">
    <div class="flex items-center gap-5 pt-4 pb-7 close-box cursor-pointer a-md:pb-5">
        <i class='icon-close-box1 text-[20px] text-[#f23248]'></i>
        <span class='text-[17px] text-[#233564] font-bold'>فرم ثبت درخواست سریع</span>
    </div>
    <form action="" class="quick_price_inquiry">
        <div class="flex items-stretch gap-6 mb-8 a-md:mb-4 a-md:flex-col">
            <div class="min-w-[362px] flex flex-col gap-4 a-md:min-w-full a-md:gap-2">
                <input name="displayname" type="text" placeholder="نام و نام خانوادگی" class="drop-shadow-send-request-input text-[14px] text-[#839f9f] font-bold border border-[#d6e7e7] px-[24px] py-[21px] rounded-[10px] focus:outline-none w-full a-md:py-3 a-md:px-4">
                <input name="mobile" type="text" placeholder="شماره تماس" class="drop-shadow-send-request-input text-[14px] text-[#839f9f] font-bold border border-[#d6e7e7] px-[24px] py-[21px] rounded-[10px] focus:outline-none w-full a-md:py-3 a-md:px-4">
                <input name="email" type="text" placeholder="ایمیل" class="drop-shadow-send-request-input text-[14px] text-[#839f9f] font-bold border border-[#d6e7e7] px-[24px] py-[21px] rounded-[10px] focus:outline-none w-full a-md:py-3 a-md:px-4">
                <textarea name="description" placeholder="درخواست خود را وارد کنید ..." class="drop-shadow-send-request-input text-[14px] text-[#839f9f] font-bold border border-[#d6e7e7] px-[24px] py-[27px] rounded-[10px] focus:outline-none w-full min-h-[140px] a-md:min-h-[120px] a-md:py-3 a-md:px-4"></textarea>
            </div>
            <div class="flex flex-col grow">
                <div class="flex items-center justify-between mb-5 a-md:mb-2">
                    <span class='text-[13px] text-[#233564] font-bold'>فایل لیست درخواست</span>
                    <i class="icon-document text-[15px] text-[#233564]"></i>
                </div>
                <div class="relative bg-[#f4f9f9] border border-[#f4f9f9] rounded-[10px] grow px-10 py-3 flex flex-col items-center justify-center gap-3 cursor-pointer overflow-hidden a-md:gap-1">
                    <input name="file_attachment" id="file_attachment" type="file" data-size="1048576" class="absolute left-0 right-0 bottom-0 top-0 opacity-0 cursor-pointer" accept=".jpg, .jpeg, .png, .gif, .pdf, .doc, .docx, .txt, .xls, .xlsx, .csv">
                    <svg width="45" height="36" class="mb-5 a-md:mb-0">
                        <use xlink:href="#upload-ic"></use>
                    </svg>
                    <span class="error-size text-[14px] text-red-500 font-bold hidden">حجم فایل مد نظر بیشتر از 5 مگابایت است</span>
                    <div class="des-upload-file flex flex-col items-center justify-center gap-3 a-md:gap-1 text-[14px] text-[#7d9b9b] font-bold">
                        <span class=''>فایل بکشید و اینجا رها کنید</span>
                        <span class=''>و یـــا فایــل<span class="text-[#233564] mx-1">انتخاب</span> را کنـــید</span>
                    </div>
                    <img src="<?= THEME_URL ?>/assets/img/file-type-uplad.jpg" alt="" class="max-h-[25px] object-contain mix-blend-darken mt-5 a-md:mt-0">
                </div>
            </div>
        </div>
        <?php if (isset($receive_notifications_inquiry) && !empty($receive_notifications_inquiry)) { ?>
            <div class="py-4 mb-6 border-y border-[#e7f0f0] flex items-center gap-6 a-md:mb-3 a-md:py-2 a-md:gap-4 a-md:flex-wrap">
                <span class='text-[14px] text-[#6c8c8c] font-bold'>دریافت اعلانات از طریق :</span>
                <?php foreach ($receive_notifications_inquiry as $key => $value) { ?>
                    <div class="">
                        <input type="checkbox" id="producer_<?= @esc_attr($value) ?>" name="receive_notifications_inquiry" class="hidden" value="<?= @esc_attr($value) ?>">
                        <label for="producer_<?= @esc_attr($value) ?>" class="item-special-fillter line-clamp-1 flex items-center" rel="nofollow">
                            <span class="line-clamp-1 text-[14px] text-[#435c5c]"><?= @esc_attr($value) ?></span>
                        </label>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="flex items-center gap-11 2xl:flex-col-reverse 2xl:gap-2">
            <button class='drop-shadow-send-request-button text-[15px] text-[#ffffff] font-bold rounded-[10px] bg-[#0ac17b] px-10 py-5 a-md:w-full a-md:py-3'>
                ارسال درخواست
            </button>
            <div class="flex items-center gap-3 send-request-success hidden">
                <i class="icon-tik text-[8px] text-[#1cc484] w-7 h-7 rounded-[14px] bg-[#e6f5ef] flex items-center justify-center"></i>
                <span class='text-[14px] text-[#47af88] font-bold'>درخواست شما با موفقیت ارسال شد</span>
            </div>
        </div>

    </form>
</div>