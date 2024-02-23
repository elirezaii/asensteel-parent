<?php
$pic = get_sub_field("pic");
?>
<section class="section-base section-send-request">
    <div class="rounded-[22px] bg-[#f6fafa] px-12 py-10 relative ml:px-6">
        <form action="" class="flex items-stretch gap-5 lx:flex lx:flex-col lx:mb-20 ml:mb-0">
            <input type="text" class='min-w-[232px] text-[12px] text-[#839f9f] font-bold border border-[#d5e6e6] bg-white rounded-[10px] focus:outline-none placeholder:text-[#839F9F] py-4 px-6' placeholder="نام و نام خانوادگی">
            <input type="text" class='min-w-[232px] text-[12px] text-[#839f9f] font-bold border border-[#d5e6e6] bg-white rounded-[10px] focus:outline-none placeholder:text-[#839F9F] py-4 px-6' placeholder="شماره همراه">
            <button class='text-[13px] text-[#ffffff] font-bold rounded-[10px] bg-[#2bcd8f] px-7 py-4'>ثبت
                درخواست
                تماس</button>
        </form>
        <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'absolute bottom-0 left-10 max-w-[300px] lx:left-0 ml:hidden']) ?>
    </div>
</section>