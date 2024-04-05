<?php
$pic_404 = get_field("pic_404", "option");
$fluctuations_404 = get_field("fluctuations_404", "option");
$logo_expert_404 = get_field("logo_expert_404", "option");
$logo_site_404 = get_field("logo_site_404", "option");
$call_expert_404 = get_field("call_expert_404", "option");
$time_back_404 = get_field("time_back_404", "option");

?>
<?php get_template_part('template-parts/headers/header-head'); ?>
<main class="">
    <div class="container 2xl mr-auto ml-auto min-h-[100vh] flex flex-col">
        <div class="flex justify-center mb-24 mt-auto a-md:m-auto">
            <?= @wp_get_attachment_image($pic_404, 'full max-h-[400px] object-contain') ?>
        </div>
        <div class="a-md:mt-4">
            <div class="flex items-center justify-between mb-14 ml:mb-7 a-md:flex-col a-md:gap-5">
                <div class="flex flex-col">
                    <span class='text-[15px] text-[#476565] font-bold'>متــاسفانه چیــزی که دنبـــالش بــودید پیـــــدا نشد</span>
                    <?php if (isset($time_back_404) && !empty($time_back_404)) { ?>
                        <span class='text-[13px] text-[#476565] font-bold'>تا <span class='text-[24px] text-[#f23248] font-bold mx-2 counter-timer' data-time="<?= @esc_attr($time_back_404) ?>"><?= @esc_attr($time_back_404) ?></span> ثاینه دیگر به صورت اتوماتک میریم صفحه نخست</span>
                    <?php } else { ?>
                        <span class='text-[13px] text-[#476565] font-bold mt-2 block'>جهت بازگشت به صفحه اصلی<a href="<?= home_url() ?>" class='text-[13px] text-[#f23248] font-bold mx-2'>کلیک</a>کنید</span>
                    <?php } ?>
                </div>
                <div class="list-access-404 flex items-stretch gap-2">
                    <a href="<?= home_url() ?>" class="item w-[71px] h-[63px] rounded-[20px] flex items-center justify-center bg-[#fff] relative">
                        <?= @wp_get_attachment_image($logo_site_404, 'full', false, ['class' => 'mix-blend-darken max-w-[30px] max-h-[30px]']) ?>
                    </a>
                    <a href="<?= home_url() . "/my-account" ?>" class="item w-[71px] h-[63px] rounded-[20px] flex items-center justify-center bg-[#fff]">
                        <is class="icon-user text-[#233564] text-[18px]"></is>
                    </a>
                    <a href="<?= home_url() . "/cart" ?>" class="item w-[71px] h-[63px] rounded-[20px] flex items-center justify-center bg-[#fff]">
                        <i class="icon-cart text-[#233564] text-[18px]"></i>
                    </a>
                    <?php if (isset($logo_expert_404) && !empty($logo_expert_404)) { ?>
                        <a href="<?= $call_expert_404['url'] ? $call_expert_404['url'] : "#" ?>" rel="nofollow" class="item w-[91px] h-[63px] rounded-[20px] flex items-center justify-center bg-[#dfeded]">
                            <?= @wp_get_attachment_image($logo_expert_404, 'full', false, ['class' => 'mix-blend-darken max-w-[60px] absolute bottom-0 ']) ?>
                        </a>
                    <?php } ?>
                </div>
            </div>
            <?php if (!empty($fluctuations_404)) {
                $get_latest_products_cat = get_latest_products_in_category_from_pricing_table('product_producer', $fluctuations_404, 8);
                if (!empty($get_latest_products_cat)) {
            ?>
                    <div class="swiper SwiperNavasanFooter mb-20 ml:mb-5">
                        <div class="swiper-wrapper">
                            <?php foreach ($get_latest_products_cat as $key => $item) {
                                $get_price_change_info = get_price_change_info($item->product_id);
                            ?>
                                <div class="swiper-slide w-max pl-[30px] border-l border-[#d9e3e3]">
                                    <div class="item flex items-center gap-2 item-navasan <?= @$get_price_change_info->price_change ?>">
                                        <a href="<?= get_the_permalink($item->product_id) ?>" class='text-[13px] text-[#92a6a6] font-bold'>
                                            <?= @title_generator($item->post_title, 'rounded-md bg-[#9eb0b0] text-[14px] text-[#cedede] px-2 mx-2')  ?>
                                        </a>
                                        <div class="flex items-center gap-1">
                                            <ins class="text-[15px] text-[#92a6a6] font-bold no-underline"><?= @number_format($get_price_change_info->latest_price) ?></ins>
                                            <span class="text-[11px] text-[#92a6a6] font-bold">تومان</span>
                                        </div>
                                        <div class="bg text-[#ffffff] rounded-md px-1 leading-[1] flex items-center gap-[2px]  pt-[2px]">
                                            <i class="icon-arrow-top-s text-[5px]"></i>
                                            <span class='text-[14px] font-bold'><?= @$get_price_change_info->percentage_change ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
            <?php }
            } ?>
        </div>
    </div>
</main>
<?php get_template_part('template-parts/footers/footer-foot'); ?>