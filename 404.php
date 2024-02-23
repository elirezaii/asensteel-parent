<?php
$pic_center_404 = get_field("pic_center_404", 'option');
$getLastProductPricingData = getLastProductPricingData(1)[0];
$product_id = $getLastProductPricingData->product_id;
$get_price_change_info = get_price_change_info($product_id);
$title_custom = get_field("title_custom", $product_id);
if (empty($title_custom)) {
    $title_custom = get_the_title($product_id);
}
$page_cart = ahan_get_page_permalink("cart");
$page_my_account = ahan_get_page_permalink("myaccount");
$pic_logo_4_section = get_field("pic_logo_4_section", "option");

?>
<?php get_template_part('template-parts/headers/header-head');  ?>
<div class="bg-white">
    <div class="flex justify-center items-center min-h-[100vh]">
        <div class="flex flex-col h-[90vh] m-auto items-center justify-between">
            <div class="flex flex-col gap-6">
                <span class="text-[#b8c3d5] text-[17px] font-bold">مشکلی پیــش اومـــده ، <span class="text-[#f03147]">چیـــزی
                        پیـــــــدا
                        نـــشد</span></span>
                <span class="text-[#b8c3d5] text-[13px] font-bold">مشکلی نیست و تا <ins class="text-[#f03147] text-[15px] px-4 counter-timer">10</ins>ثانیه
                    دیگه میریم
                    صفحه
                    اصلی</span>
            </div>
            <a href="<?= home_url() ?>">
                <?= @wp_get_attachment_image($pic_center_404, 'full') ?>
            </a>
            <div class="grid grid-cols-4 gap-2 h-[55px] mb-8 text-[16px]">
                <a href="<?= home_url() ?>" class="w-[55px] bg-[#f03147] text-[16px] text-[#abb3bf] flex items-center justify-center rounded-xl shadow-[0px_2px_0px_0px_#dde4ed80]">
                    <?= @wp_get_attachment_image($pic_logo_4_section, 'full', false, ['class' => '']) ?>
                </a>
                <a href="<?= @$page_cart ?>" class="border border-[#e9edf3] w-[55px] bg-white text-[16px] text-[#f03147] flex items-center justify-center rounded-xl"><i class="icon-cart3"></i></a>
                <a href="<?= @$page_my_account ?>" class="border border-[#e9edf3] w-[55px] bg-white text-[16px] text-[#f03147] flex items-center justify-center rounded-xl "><i class="icon-user1"></i></a>
                <a href="#" class="border border-[#e9edf3] w-[55px] bg-white text-[16px] text-[#f03147] flex items-center justify-center rounded-xl"><i class="icon-search"></i></a>
            </div>
        </div>
        <div class="flex flex-col gap-12 fixed top-1/2 right-[50px] -translate-y-1/2">
            <span class="text-[18px] text-[#6b798d] font-bold">
                <?= title_generator($title_custom, 'inline-flex items-center justify-center text-[23px] text-white font-bold leading-none bg-[#f03147] rounded-xl mx-2 p-1') ?>
            </span>
            <div class="flex flex-col pl-10 ml-10 box-change-all <?= @$get_price_change_info->price_change ?>">
                <span class="text-[13px] text-co-gray2 font-bold">آخرین تغییر قیمت</span>
                <span class="flex items-center gap-2">
                    <i class="text-color text-[14px]">%</i>
                    <span class="text-color text-[30px] font-bold"><?= @$get_price_change_info->percentage_change ?></span>
                    <span class="bg-color rounded-xl text-white font-normal text-[11px] py-1 px-2 inline-flex items-center gap-1">
                        <i class="icon-status"></i>
                        <?= @$get_price_change_info->price_change_status ?>
                    </span>
                </span>
                <span class="text-color font-bold text-[11px]">
                    <ins class=" text-[19px] "><?= @$get_price_change_info->price_difference ?></ins>
                    تومان
                </span>
            </div>
            <div class="flex flex-col">
                <span class="text-[13px] text-co-gray2 font-bold">قیمت هر کیلو</span>
                <span class="flex items-center gap-2">
                    <span class="text-[#636f81] text-[28px] font-bold"><?= @number_format($get_price_change_info->latest_price) ?></span>
                    <span class="bg-[#f03147] rounded-xl text-white font-bold text-[15px]  px-1">
                        تومان
                    </span>
                </span>
                <span class="text-co-gray2 font-bold text-[13px] flex items-center gap-2">
                    <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                    <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('Y.m.d', $get_price_change_info->latest_date) : "" ?></span>

                </span>
            </div>
        </div>
    </div>
    <?php get_template_part('template-parts/footers/footer-foot'); ?>