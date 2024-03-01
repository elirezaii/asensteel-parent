<?php
$title_link_cart_empty = get_field("title_link_cart_empty", "option");
$link_cart_empty = get_field("link_cart_empty", "option");
?>
<div class="flex items-stretch border border-[#e7f2f2] rounded-[30px] drop-shadow-cart p-24 mb-4 a-xl:p-10 a-md:flex-col tab:p-7">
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
            <?= generate_link($link_cart_empty, "text-[13px] text-[#233564] font-bold bg-[#f3f7f7] rounded-[9px] flex items-center gap-16 px-4 py-5 link-direct-cart w-max a-md:m-auto", "icon-arrrow-left text-[9px] font-bold") ?>
        </div>
        <p class="text-[14px] text-[#749595] font-bold mb-5">
            و یــا از طریق فرم زیر درخواســت دهید تـــــا مشـــاوریــــن مــا
            بــا شمــــا تماس بـــــــگیرند .
        </p>
        <form action="">
            <input type="text" class="text-[12px] text-[#9bc0b2] font-bold border border-[#cdebdf] rounded-[9px] px-5 py-4 w-full mb-2 focus:outline-none" placeholder="نام و نام خانوادگی">
            <input type="text" class="text-[12px] text-[#9bc0b2] font-bold border border-[#cdebdf] rounded-[9px] px-5 py-4 w-full mb-2 focus:outline-none" placeholder="شماره همراه">
            <button class="text-[17px] text-[#ffffff] font-bold bg-[#09c27b] rounded-[9px] px-7 py-3 mt-5 drop-shadow-button-cart">ثبت
                سفارش</button>
        </form>
    </div>
</div>