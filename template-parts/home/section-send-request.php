<?php
$pic = get_sub_field("pic");
?>
<section class="section-base section-send-request">
    <div class="rounded-[22px] bg-[#f6fafa] px-12 py-10 relative ml:px-6">
        <form action="" class="quick-send-request flex items-stretch gap-5 lx:flex lx:flex-col lx:mb-20 ml:mb-0 relative lx:gap-4">
            <span class="relative">
                <input name="displayname" type="text" class='min-w-[232px] text-[13px] text-[#839f9f] font-bold border border-[#d5e6e6] bg-white rounded-[10px] focus:outline-none placeholder:text-[#839F9F] py-4 px-6 lx:w-full' placeholder="نام و نام خانوادگی">
                <span class="error text-[12px] text-red-500 absolute top-0 right-6 -translate-y-1/2 bg-white px-1 py-[2px] rounded-md hidden"></span>
            </span>
            <span class="relative">
                <input name="mobile" type="text" class='min-w-[232px] text-[13px] text-[#839f9f] font-bold border border-[#d5e6e6] bg-white rounded-[10px] focus:outline-none placeholder:text-[#839F9F] py-4 px-6 lx:w-full' placeholder="شماره همراه">
                <span class="error text-[12px] text-red-500 absolute top-0 right-6 -translate-y-1/2 bg-white px-1 py-[2px] rounded-md hidden"></span>
            </span>
            <button type="submit" class='text-[14px] text-[#ffffff] font-bold rounded-[10px] bg-[#2bcd8f] px-7 py-4'>ثبت
                درخواست
                تماس</button>
            <div class="flex items-center gap-3 send-request-success absolute right-0 -bottom-2 translate-y-full hidden">
                <i class="icon-tik text-[6px] text-[#1cc484] w-4 h-4 rounded-[14px] bg-[#e6f5ef] flex items-center justify-center"></i>
                <span class='text-[12px] text-[#47af88] font-bold'>با موفقیت ثبت شد</span>
            </div>
        </form>
        <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'absolute bottom-0 left-10 max-w-[300px] lx:left-0 ml:hidden']) ?>
    </div>
</section>