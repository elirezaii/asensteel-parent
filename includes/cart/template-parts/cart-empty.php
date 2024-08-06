<?php
$title_link_cart_empty = get_field("title_link_cart_empty", "option");
$link_cart_empty = get_field("link_cart_empty", "option");
?>
<div class="flex items-stretch border border-[#e7f2f2] rounded-[30px] drop-shadow-cart p-24 mb-4 a-xl:p-10 a-md:flex-col tab:p-7 tab:rounded-xl">
    <div class="grow flex items-center justify-center a-md:mb-6">
        <div class="relative w-max">
            <i class="icon-cart text-[227px] text-[#d1e6e6] tab:text-[180px]"></i>
            <span class="text-[30px] text-[#233564] font-bold absolute top-1/2 right-1/2 translate-x-1/2 whitespace-nowrap tab:text-[24px]">سبد
                خرید شما
                خالیست</span>
        </div>
    </div>
    <div class="min-w-[280px] max-w-[280px] a-md:max-w-full a-md:min-w-full">
        <div class="border-b-[3px] border-[#ddeaea] pb-12 mb-12 a-md:mb-5 a-md:pb-5">
            <?php if (isset($title_link_cart_empty) && !empty($title_link_cart_empty)) { ?>
                <span class="text-[14px] text-[#749595] font-bold flex mb-6 a-md:text-center a-md:justify-center">
                    <?= @esc_attr($title_link_cart_empty) ?>
                </span>
            <?php } ?>
            <?= generate_link($link_cart_empty, "text-[14px] text-[#233564] font-bold bg-[#f3f7f7] rounded-[9px] flex items-center gap-16 px-4 py-5 link-direct-cart w-max a-md:m-auto", "icon-arrrow-left text-[9px] font-bold") ?>
        </div>
        <p class="text-[14px] text-[#749595] font-bold mb-5">
            و یــا از طریق فرم زیر درخواســت دهید تـــــا مشـــاوریــــن مــا
            بــا شمــــا تماس بـــــــگیرند .
        </p>
        <form action="" class="quick-send-request relative">
            <div class="relative">
                <input name="displayname" type="text" class="text-[13px] text-[#9bc0b2] font-bold border border-[#cdebdf] rounded-[9px] px-5 py-4 w-full mb-2 focus:outline-none" placeholder="نام و نام خانوادگی">
                <span class="error text-[12px] text-red-500 absolute top-0 right-5 -translate-y-1/2 bg-white px-1 py-[2px] rounded-md hidden"></span>
            </div>
            <div class="relative">
                <input name="mobile" type="text" class="text-[13px] text-[#9bc0b2] font-bold border border-[#cdebdf] rounded-[9px] px-5 py-4 w-full mb-2 focus:outline-none" placeholder="شماره همراه">
                <span class="error text-[12px] text-red-500 absolute top-0 right-5 -translate-y-1/2 bg-white px-1 py-[2px] rounded-md hidden"></span>
            </div>
            <button type="submit" class="text-[17px] text-[#ffffff] font-bold bg-[#09c27b] rounded-[9px] px-7 py-3 mt-5 drop-shadow-button-cart">ثبت
                سفارش</button>
            <div class="flex items-center gap-3 send-request-success absolute -bottom-3 translate-y-full hidden rounded-xl px-2 py-2 bg-white">
                <i class="icon-tik text-[9px] text-[#1cc484] min-w-[28px] min-h-[28px] rounded-[14px] bg-[#e6f5ef] flex items-center justify-center"></i>
                <span class="text-[14px] text-[#47af88] font-bold">با موفقیت ثبت شد</span>
            </div>
        </form>
    </div>
</div>