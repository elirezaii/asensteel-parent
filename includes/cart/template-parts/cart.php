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
$logo_cart = get_field("logo_cart", "option");
$get_list_order_status = get_list_order_status();
?>
<?php get_template_part('template-parts/headers/header-head'); ?>
<div class="bg-[#f6fafb] login-info cart-page">
    <div class="container 2xl m-auto pt-9 pb-[270px] a-md:pb-24 lx:pb-24 tab:pt-4">
        <div class="bg-white rounded-[22px] px-5 py-5 grid grid-cols-12 shadow-box-header-cart tab:py-3 tab:rounded-xl">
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
<main class="container 2xl m-auto pb-12 -mt-[220px] lx:-mt-[80px]">
    <?php if ($get_list_order_status) { ?>
        <div class="step-by-step-cart cart-c grid grid-cols-8 mb-12 a-sxl:mb-5  a-sxl:grid-flow-dense  max-w-[77%] mr-auto ml-auto 2xl:max-w-full lx:hidden">
            <div class="item flex flex-col items-center justify-start gap-5 border-x border-[#d5e6e6]">
                <i class="icon-document text-[20px]"></i>
                <span class='text-[14px] font-bold text-center'>بررسی قیمت و
                    موجــــودی کالا</span>
            </div>
            <div class="item flex flex-col items-center justify-start gap-5 border-l border-[#d5e6e6] active">
                <i class="icon-document text-[20px]"></i>
                <span class='text-[14px] font-bold text-center'>
                    ثبت درخواست اسـتعلام
                    سبــــد خرید
                </span>
            </div>
            <?php foreach ($get_list_order_status as $key => $value) {
            ?>
                <div class="item flex flex-col items-center justify-start gap-5 border-l border-[#d5e6e6]">
                    <i class="icon-<?= @esc_attr($value['icon']) ?> text-[20px]"></i>
                    <span class='text-[14px] font-bold text-center'>
                        <?= @esc_attr($value['step']) ?>
                    </span>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
    <?php if ($query_cart->have_posts()) { ?>
        <div class="flex items-start gap-9 ml:flex-col">
            <div class="grow">
                <ul class="list-items-cart flex flex-col gap-5">
                    <?php while ($query_cart->have_posts()) {
                        $query_cart->the_post();
                    ?>
                        <?php get_template_part('includes/cart/template-parts/cards/card-cart'); ?>
                    <?php }
                    wp_reset_query();
                    wp_reset_postdata();
                    ?>
                </ul>
            </div>
            <div class="min-w-[331px] max-w-[331px] top-4 sticky ml:min-w-full ml:max-w-full">
                <?php if (!empty($request_id)) { ?>
                    <div class="rounded-[30px] pb-10 px-7 mb-4 bg-[#09c27b] pt-[100px] flex flex-col items-center gap-4">
                        <i class="icon-tik text-[41px] text-[#ffffff] font-bold mb-5"></i>
                        <span class="text-[23px] text-[#ffffff] font-black">سفارش شما با موفقیت ثبت شد</span>
                        <span class="text-[14px] text-[#fff] font-bold opacity-80 mb-4 leading-[2]">پس از استعلام دقیق
                            پیش
                            فاکتور در
                            حساب
                            کاربری
                            شما ارسال
                            خواهد شد</span>
                        <a href="<?= home_url() . "/my-account/orders/" . $request_id ?>" rel="nofollow" class="text-[13px] text-[#233564] font-bold bg-white rounded-[9px] flex items-center gap-7 px-4 py-3 link-direct-cart">
                            مشاهده پنل کاربری
                            <i class="icon-arrrow-left text-[9px] font-bold"></i>
                        </a>
                    </div>
                <?php } else { ?>
                    <div class="rounded-[30px] px-7 py-9 mb-4 border border-[#e7f2f2] drop-shadow-cart list-summary-cart tab:rounded-xl">
                        <div class="flex items-center justify-between text-[#067d4f] pb-6 mb-7 border-b border-[#d9f1e8]">
                            <span class="text-[14px] font-bold">قیمت تقریبی</span>
                            <span class="text-[29px] font-bold flex items-center gap-3">
                                <span class="total-price">0</span>
                                <span class="flex flex-col text-[10px] leading-[1.2]">
                                    <span>تـــــــو</span>
                                    <span>مــــان</span>
                                </span>
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-[#067d4f] pb-6 mb-7 border-b border-[#d9f1e8]">
                            <span class="text-[14px] font-bold">وزن تقریبی</span>
                            <span class="text-[29px] font-bold flex items-center gap-3">
                                <span class="total-weight">0</span>
                                <span class="flex flex-col text-[10px] leading-[1.2]">
                                    <span>کـیلو</span>
                                    <span>گــرم</span>
                                </span>
                            </span>
                        </div>
                        <p class="text-[13px] text-[#48a275] font-bold text-justify pb-6 mb-7 border-b border-[#d9f1e8]">
                            در نـظر داشته باشید میـزان برآورد های سبد خرید شما تقریبی است و پــس از ثبت ســـفارش ، توسط
                            کارشناســـان بررسـی شده و
                            پـــیش فاکتور دقیق برروی پنل شما ارسال خواهد شد.
                        </p>
                        <?php if (!is_user_logged_in()) { ?>
                            <div class="login-cart">
                                <form action="">
                                    <input type="text" name="name" class="text-[13px] text-[#9bc0b2] font-bold border border-[#cdebdf] rounded-[9px] px-5 py-4 w-full mb-2 focus:outline-none" placeholder="نام و نام خانوادگی">
                                    <input type="text" name="mobile" class="text-[13px] text-[#9bc0b2] font-bold border border-[#cdebdf] rounded-[9px] px-5 py-4 w-full mb-2 focus:outline-none" placeholder="شماره همراه">
                                    <button type="submit" class="text-[17px] text-[#ffffff] font-bold bg-[#09c27b] rounded-[9px] px-7 py-3 mt-5 drop-shadow-button-cart">ثبت
                                        سفارش</button>
                                </form>
                            </div>
                            <div class="login-code hidden">
                                <form action="" class="mt-8">
                                    <div class="grid grid-cols-4 gap-3 h-[71px] mb-8 ltr list-code">
                                        <input type="number" class="numeric-input  text-[29px] text-[#067d4f] font-bold rounded-[9px] border border-[#cdebdf] text-center focus:outline-none focus:border-[#23db94]" le>
                                        <input type="number" class="numeric-input  text-[29px] text-[#067d4f] font-bold rounded-[9px] border border-[#cdebdf] text-center focus:outline-none focus:border-[#23db94]">
                                        <input type="number" class="numeric-input  text-[29px] text-[#067d4f] font-bold rounded-[9px] border border-[#cdebdf] text-center focus:outline-none focus:border-[#23db94]">
                                        <input type="number" class="numeric-input  text-[29px] text-[#067d4f] font-bold rounded-[9px] border border-[#cdebdf] text-center focus:outline-none focus:border-[#23db94]">
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <button type="submit" class="text-[17px] text-[#ffffff] font-bold bg-[#09c27b] rounded-[9px] px-8 py-3 drop-shadow-cart-submit">
                                            ثبت سفارش
                                        </button>
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="text-[19px] text-[#233564] font-bold countdown ltr">00 : 00</span>
                                            <span class="text-[13px] text-[#233564] font-bold cursor-pointer send_code_again">
                                                ارسال مجدد کد</span>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        <?php } ?>
                        <form method="post" action="" class="submit_order <?= is_user_logged_in() ? '' : 'hidden' ?>">
                            <button name="submit" type="submit" class='text-[17px] text-[#ffffff] font-bold bg-[#09c27b] rounded-[9px] px-7 py-3 mt-5 drop-shadow-button-cart w-full'>
                                ثبت سفارش
                            </button>
                            <?= csrf_field(); ?>
                        </form>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } else { ?>
        <?php include __DIR__ . "/cart-empty.php";  ?>
    <?php } ?>
</main>
<?php get_template_part('template-parts/footers/footer-foot'); ?>