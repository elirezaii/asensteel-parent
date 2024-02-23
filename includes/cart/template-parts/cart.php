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
?>
<?php get_header() ?>
<div class="bg-[#f7f8fa] login-info cart-page">
    <div class="container 2xl flex gap-8 py-12 lg:flex-col 2xl:flex-wrap">
        <div class="min-w-[245px] max-w-[245px] lg:max-w-full sidebar">
            <div class="sticky top-2 flex flex-col">
                <?php get_template_part('template-parts/sidebar/widget', 'access-main') ?>
                <?php get_template_part('template-parts/sidebar/widget', 'list-cat-product') ?>
            </div>
        </div>
        <div class="flex-grow overflow-hidden md:max-w-full">
            <?php if ($query_cart->have_posts()) { ?>
                <div class="bg-white rounded-xl shadow-[0px_2px_0px_0px_#DDE4ED80]">
                    <div class="flex items-center justify-between p-10 border-b border-[#e9edf3] mb-8">
                        <span class='text-[16px] text-[#6b798d] font-bold'>سبد استعلام شما</span>
                        <span class='text-[13px] text-[#94a0b2] font-bold flex items-center justify-center gap-4'>محصولات
                            داخل سبد
                            <span class='text-[18px] text-[#ffffff] font-bold bg-[#f03147] rounded-md flex items-center justify-center px-1 leading-none pb-[2px] pt-1 count-items-cart'>
                                <?= @$get_count_product_cart ?>
                            </span>
                        </span>
                    </div>
                    <ul class="list-items-cart">
                        <?php while ($query_cart->have_posts()) {
                            $query_cart->the_post();
                        ?>
                            <?php include __DIR__ . "/cards/card-cart.php"; ?>
                        <?php }
                        wp_reset_query();
                        wp_reset_postdata();
                        ?>
                    </ul>
                </div>
            <?php } else { ?>
                <?php include __DIR__ . "/cart-empty.php";  ?>
            <?php } ?>
        </div>
        <div class="min-w-[380px] max-w-[380px] lg:max-w-full 2xl:max-w-full 2xl:min-w-full">
            <div class="sticky top-2 flex flex-col">
                <?php if (!empty($request_id)) { ?>
                    <div class="flex items-center flex-col bg-white p-8 pb-10 mb-8 rounded-xl">
                        <i class="icon-tik text-[#1d985f] text-[21px] bg-[#eafbf3] rounded-xl  w-[65px] h-[65px] flex items-center justify-center mb-14"></i>
                        <div class="flex items-center justify-between w-full">
                            <div class="flex flex-col gap-3">
                                <span class='text-[16px] text-[#1d985f] font-bold'>درخواست شما با موفقیت ثبت
                                    شد</span>
                                <span class='text-[12px] text-[#8692a4] font-bold'>بزودی کارشناسان با شما تماس
                                    خواهند
                                    گرفت</span>
                            </div>
                            <div class="flex flex-col gap-3 items-end">
                                <span class='text-[13px] text-[#808c9e] font-bold'>کد پیگیری</span>
                                <span class='text-[16px] text-[#808c9e] font-bold'><?= @$request_id ?></span>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="bg-white p-8 pb-10 mb-8 rounded-xl">
                        <span class='flex text-[13px] text-[#5c6b80] font-bold pb-7 mb-5 border-b-2 border-[#e9edf3]'>خلاصه
                            سبد
                            استعلام شما</span>
                        <ul class="mb-7 list-summary-cart">
                            <?php while ($query_cart->have_posts()) {
                                $query_cart->the_post();
                            ?>
                                <?php include __DIR__ . "/cards/card-sidebar.php"; ?>
                            <?php } ?>
                        </ul>
                        <ul class="border-b-2 border-[#e9edf3] pb-5 mb-5">
                            <li class="flex items-center justify-between mb-5">
                                <span class='text-[13px] text-[#4f5b6e] font-bold'>جمع کل محصولات</span>
                                <span class='text-[16px] text-[#4f5b6e] font-bold total-price'>0</span>
                            </li>
                            <li class="flex items-center justify-between mb-5">
                                <span class='text-[13px] text-[#4f5b6e] font-bold'>ارزش افزوده محصولات</span>
                                <span class='text-[16px] text-[#4f5b6e] font-bold total-tax'>0</span>
                            </li>
                            <li class="flex items-center justify-between mb-5">
                                <span class='text-[19px] text-[#0f9256] font-bold'>جمع کل</span>
                                <span class='text-[25px] text-[#0f9256] font-bold flex items-center gap-3 tab:text-[20px]'>
                                    <span class="total-final">0</span>
                                    <span class="bg-[#1d985f] rounded-xl text-white font-bold text-[15px] px-1 tab:text-[14px]">
                                        تومان
                                    </span>
                                </span>
                            </li>
                        </ul>
                        <?php if (!is_user_logged_in()) { ?>
                            <div class="login-cart">
                                <form action="" class="flex flex-col gap-4 mb-9">
                                    <div class="border border-[#eee] rounded-xl p-5 flex">
                                        <input class='text-[13px] text-[#94a1b6] font-bold grow focus:outline-none' type="text" placeholder="نام و نام خانوادگی" name="name">
                                        <i class="icon-user text-[#c7d0de] text-[19px]"></i>
                                    </div>
                                    <div class="border border-[#eee] rounded-xl p-5 flex">
                                        <input class='text-[13px] text-[#94a1b6] font-bold grow focus:outline-none' type="text" placeholder="شماره همراه" name="mobile">
                                        <i class="icon-mobail text-[#c7d0de] text-[19px]"></i>
                                    </div>
                                    <div class="flex gap-3">
                                        <button type="submit" class='text-[16px] text-[#ffffff] font-bold bg-[#f03147] rounded-xl py-5 px-4 grow shadow-[0px_5px_5px_0px_#f0314726] tab:text-[14px]'>دریافت
                                            ثبت سفارش
                                        </button>
                                    </div>
                                </form>
                            </div>
                        <?php } ?>
                        <form method="post" action="" class="submit_order <?= is_user_logged_in() ? '' : 'hidden' ?>">
                            <button name="submit" type="submit" class='text-[16px] text-[#ffffff] font-bold bg-[#f03147] rounded-xl py-5 px-4 grow shadow-[0px_5px_5px_0px_#f0314726] tab:text-[14px] w-full'>
                                ثبت سفارش
                            </button>
                            <?= csrf_field(); ?>
                        </form>
                        <?php if (!is_user_logged_in()) { ?>
                            <div class="login-code hidden">
                                <form action="">
                                    <p class='text-[13px] text-[#94a1b6] font-bold mb-6 leading-[2]'>
                                        کد بر روی شماره همراه
                                        <ins class='text-[15px] text-[#626d7e] font-bold mobile-number'>0913*******</ins>
                                        ارسال شد ، لطفا در کادر زیر
                                        جهت ثبت نهایی درخواستتان وارد نمایید .
                                    </p>
                                    <div class="h-[62px] flex flex-row-reverse justify-center gap-3 mb-7 list-code">
                                        <input type="number" class="numeric-input max-w-[22%] text-[23px] text-[#5c6a80] font-bold border border-[#e2e8f0] rounded-xl p-3 flex items-center justify-center text-center focus:outline-none" type="number">
                                        <input type="number" class="numeric-input max-w-[22%] text-[23px] text-[#5c6a80] font-bold border border-[#e2e8f0] rounded-xl p-3 flex items-center justify-center text-center focus:outline-none" type="number">
                                        <input type="number" class="numeric-input max-w-[22%] text-[23px] text-[#5c6a80] font-bold border border-[#e2e8f0] rounded-xl p-3 flex items-center justify-center text-center focus:outline-none" type="number">
                                        <input type="number" class="numeric-input max-w-[22%] text-[23px] text-[#5c6a80] font-bold border border-[#e2e8f0] rounded-xl p-3 flex items-center justify-center text-center focus:outline-none" type="number">
                                    </div>
                                    <div class="flex items-center justify-between gap-9 mb-9">
                                        <div class="flex flex-col gap-4">
                                            <span class="flex items-center gap-3">
                                                <i class="icon-clock2 text-[18px] text-[#f03147]"></i>
                                                <span class='text-[18px] text-[#6c798d] font-bold countdown ltr'>00 : 00</span>
                                            </span>
                                            <span class='text-[13px] text-[#808c9e] font-bold cursor-pointer send_code_again'>تا دریــافت مجدد کد</span>
                                        </div>
                                        <button type="submit" class='text-[16px] text-[#ffffff] font-bold bg-[#f03147] rounded-xl p-5 grow shadow-[0px_5px_5px_0px_f0314726]'>ثبت
                                            نهایی</button>
                                    </div>
                                </form>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
                <p class='text-[12px] text-[#94a1b6] font-bold leading-[2] mb-8'>
                    با ثبت درخواست پیش فاکتور دقیق ، درخواست شما برای کارشناسان ثبت و پس از بررسی
                    آخرین قیمت ، فاکتور را تنظیم خواهند کرد .
                </p>
                <?php include_once __DIR__ . "/widget/widget-slider-product.php" ?>
            </div>
        </div>
    </div>
</div>
<?php get_footer() ?>