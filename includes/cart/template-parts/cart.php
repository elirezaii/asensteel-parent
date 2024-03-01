<?php
OrderManager::processForm();
$errors = OrderManager::getErrors();
$successMessage = OrderManager::getSuccessMessage();
$request_id = OrderManager::$request_id;
if (!empty($successMessage)) {
    OrderManager::UnsetCookieCart();
}

$get_list_product_cart = OrderManager::GetListProductCart();
$get_count_product_cart = OrderManager::GetCountProductCart();

$args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'nopaging' => true,
    'post__in' => empty($get_list_product_cart) ? [0] : $get_list_product_cart
);
$query_cart = new WP_Query($args);
$logo_cart = get_field("logo_cart", "option")
?>
<?php get_template_part('template-parts/headers/header-head'); ?>
<div class="bg-[#f6fafb]">
    <div class="container 2xl m-auto pt-9 pb-32 a-md:pb-24">
        <div class="bg-white rounded-[22px] px-5 py-5 grid grid-cols-12 shadow-box-header-cart">
            <a href="<?= home_url() ?>" class="flex items-center px-4 py-2 col-span-5 ml:col-span-3">
                <i class="icon-arrow-right text-[17px] text-[#233564]"></i>
                <span class="text-[15px] text-[#233564] font-bold pr-6 mr-6 border-r border-[#deebee] ml:hidden">بازگشت
                    به
                    محصولات و ادامه خرید</span>
            </a>
            <a href="<?= home_url() ?>" class="m-auto col-span-2 ml:col-span-6">
                <?= @wp_get_attachment_image($logo_cart, "full", false, ['class' => 'max-h-8']) ?>
            </a>
        </div>
    </div>
</div>
<main class="container 2xl m-auto pb-12 -mt-20">
    <?php if ($query_cart->have_posts()) { ?>
        <div class="flex items-start gap-9 ml:flex-col">
            <div class="grow">
                <ul class="list-items-cart flex flex-col gap-5">
                    <li class="flex items-center rounded-2xl border border-[#e7f2f2] p-8 drop-shadow-cart item-navasan a-sxl:flex-wrap tab:py-4">
                        <img src="../assets/img/pic-cart.jpg" alt="" class="w-20 h-20 object-contain ml-14 tab:m-auto tab:mb-3">
                        <div class="tab:w-full">
                            <span class="text-[21px] text-[#233564] font-black flex mb-5 tab:text-[18px] tab:mb-3">میلگرد
                                آجدار
                                شاخه 12 متری
                                فولاد
                                هیربد
                                یزد</span>
                            <ul class="flex items-stretch gap-14 tab:flex-col tab:gap-2">
                                <li class="flex flex-col justify-between gap-1 tab:flex-row">
                                    <span class="text-[12px] text-[#a9bfbf] font-bold">آخرین نوسان قیمت</span>
                                    <div class="flex items-center justify-center gap-3">
                                        <div class="flex items-center gap-[2px] color">
                                            <i class="icon-arrow-top-s text-[6px]"></i>
                                            <span class="text-[17px]">25</span>
                                            <span class="text-[10px]">%</span>
                                        </div>
                                        <div class="flex items-center gap-1 price_difference color">
                                            <span class="text-[17px]">530</span>
                                            <span class="text-[11px]">تـــومـان</span>
                                        </div>
                                    </div>
                                </li>
                                <li class="flex flex-col justify-between gap-1 tab:flex-row">
                                    <span class="text-[12px] text-[#a9bfbf] font-bold">آخرین بروزرسانی قیمت</span>
                                    <div class="text-[14px] text-[#457272] font-bold flex items-center gap-4">
                                        <span>12:34</span>
                                        <span>30 . 12 . 1402</span>
                                    </div>
                                </li>
                                <li class="flex flex-col justify-between gap-1 tab:flex-row">
                                    <span class="text-[12px] text-[#a9bfbf] font-bold">قیمت خرید کنونی</span>
                                    <div class="flex items-center gap-1">
                                        <span class="text-[22px] text-[#233564] font-bold leading-[1]">85,530</span>
                                        <span class="text-[12px] text-[#457272] font-bold">تومان</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="mr-auto mt-auto a-sxl:m-auto a-sxl:mt-5 tab:w-full">
                            <div class="flex items-stretch gap-1">
                                <span class="drop-shadow-cart border border-[#e7f2f2] rounded-[9px] min-w-[40px] h-10 flex items-center justify-center cursor-pointer text-[#8bb9b9] transition-3s hover:bg-[#f6fafb] hover:text-[#233564]"><i class="icon-positive text-[9px]"></i></span>
                                <input type="text" class="drop-shadow-cart text-[20px] text-[#233564] font-bold border border-[#e7f2f2] rounded-[9px] text-center max-w-[110px] focus:outline-none tab:grow tab:max-w-[unset] tab:w-full" value="1">
                                <span class="drop-shadow-cart border border-[#e7f2f2] rounded-[9px] min-w-[40px] h-10 flex items-center justify-center cursor-pointer text-[#8bb9b9] transition-3s hover:bg-[#f6fafb] hover:text-[#233564]"><i class="icon-negative text-[2px]"></i></span>
                                <span class="drop-shadow-cart border border-[#e7f2f2] rounded-[9px] min-w-[40px] h-10 flex items-center justify-center cursor-pointer transition-3s hover:bg-[#f6fafb] mr-2"><i class="icon-delete text-[16px] text-[#e20c0c]"></i></span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="min-w-[331px] max-w-[331px] top-4 sticky ml:min-w-full ml:max-w-full">
                <div class="rounded-[30px] pb-10 px-7 mb-4 bg-[#09c27b] pt-[100px] flex flex-col items-center gap-4">
                    <i class="icon-tik text-[41px] text-[#ffffff] font-bold mb-5"></i>
                    <span class="text-[23px] text-[#ffffff] font-black">سفارش شما با موفقیت ثبت شد</span>
                    <span class="text-[13px] text-[#fff] font-bold opacity-80 mb-4 leading-[2]">پس از استعلام دقیق
                        پیش
                        فاکتور در
                        حساب
                        کاربری
                        شما ارسال
                        خواهد شد</span>
                    <a href="" class="text-[12px] text-[#233564] font-bold bg-white rounded-[9px] flex items-center gap-7 px-4 py-3 link-direct-cart">
                        مشاهده پنل کاربری
                        <i class="icon-arrrow-left text-[9px] font-bold"></i>
                    </a>
                </div>
                <div class="rounded-[30px] px-7 py-9 mb-4 border border-[#e7f2f2] drop-shadow-cart">
                    <div class="flex items-center justify-between text-[#067d4f] pb-6 mb-7 border-b border-[#d9f1e8]">
                        <span class="text-[14px] font-bold">قیمت تقریبی</span>
                        <span class="text-[29px] font-bold flex items-center gap-3">
                            56,300
                            <span class="flex flex-col text-[10px] leading-[1.2]">
                                <span>تـــــــو</span>
                                <span>مــــان</span>
                            </span>
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-[#067d4f] pb-6 mb-7 border-b border-[#d9f1e8]">
                        <span class="text-[14px] font-bold">وزن تقریبی</span>
                        <span class="text-[29px] font-bold flex items-center gap-3">
                            539
                            <span class="flex flex-col text-[10px] leading-[1.2]">
                                <span>کـیلو</span>
                                <span>گــرم</span>
                            </span>
                        </span>
                    </div>
                    <p class="text-[12px] text-[#48a275] font-bold text-justify pb-6 mb-7 border-b border-[#d9f1e8]">
                        در نـظر داشته باشید میـزان برآورد های سبد خرید شما تقریبی است و پــس از ثبت ســـفارش ، توسط
                        کارشناســـان بررسـی شده و
                        پـــیش فاکتور دقیق برروی پنل شما ارسال خواهد شد.
                    </p>
                    <form action="">
                        <input type="text" class="text-[12px] text-[#9bc0b2] font-bold border border-[#cdebdf] rounded-[9px] px-5 py-4 w-full mb-2 focus:outline-none" placeholder="نام و نام خانوادگی">
                        <input type="text" class="text-[12px] text-[#9bc0b2] font-bold border border-[#cdebdf] rounded-[9px] px-5 py-4 w-full mb-2 focus:outline-none" placeholder="شماره همراه">
                        <button class="text-[17px] text-[#ffffff] font-bold bg-[#09c27b] rounded-[9px] px-7 py-3 mt-5 drop-shadow-button-cart">ثبت
                            سفارش</button>
                    </form>
                    <form action="" class="mt-8">
                        <div class="grid grid-cols-4 gap-3 h-[71px] mb-8 ltr">
                            <input type="text" class="text-[29px] text-[#067d4f] font-bold rounded-[9px] border border-[#cdebdf] text-center focus:outline-none focus:border-[#23db94]">
                            <input type="text" class="text-[29px] text-[#067d4f] font-bold rounded-[9px] border border-[#cdebdf] text-center focus:outline-none focus:border-[#23db94]">
                            <input type="text" class="text-[29px] text-[#067d4f] font-bold rounded-[9px] border border-[#cdebdf] text-center focus:outline-none focus:border-[#23db94]">
                            <input type="text" class="text-[29px] text-[#067d4f] font-bold rounded-[9px] border border-[#cdebdf] text-center focus:outline-none focus:border-[#23db94]">
                        </div>
                        <div class="flex items-center justify-between">
                            <button class="text-[17px] text-[#ffffff] font-bold bg-[#09c27b] rounded-[9px] px-8 py-3 drop-shadow-cart-submit">
                                ثبت سفارش
                            </button>
                            <div class="flex flex-col items-center gap-1">
                                <span class="text-[19px] text-[#233564] font-bold countdown ltr">02 : 59</span>
                                <span class="text-[12px] text-[#233564] font-bold cursor-pointer send_code_again">
                                    ارسال مجدد کد</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <?php include __DIR__ . "/cart-empty.php";  ?>
    <?php } ?>
</main>
<?php get_template_part('template-parts/footers/footer-foot'); ?>