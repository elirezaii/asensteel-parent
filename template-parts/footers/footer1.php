<?php
$logo_wave_footer = get_field("logo_wave_footer", 'option');
$barcode_side_logo_footer = get_field("barcode_side_logo_footer", 'option');
$logo_text_footer = get_field("logo_text_footer", 'option');
$slogan_footer = get_field("slogan_footer", 'option');
$description_footer = get_field("description_footer", 'option');
$title_social_footer = get_field("title_social_footer", 'option');
$list_social = get_field("list_social", 'option');
$location_footer = get_field("location_footer", 'option');
$adress_footer = get_field("adress_footer", 'option');
$call_footer = get_field("call_footer", 'option');
$email_footer = get_field("email_footer", 'option');
$communication_through_footer = get_field("communication_through_footer", 'option');
$list_nemads = get_field("list_nemads", 'option');
$list_link_footer = get_field("list_link_footer", 'option');
$fluctuations_footer = get_field("fluctuations_footer", 'option');
?>
<footer class="bg-[#92a6a6] pt-10 py-10 relative overflow-hidden">
    <?php if (!empty($fluctuations_footer)) {
        $get_latest_products_cat = get_latest_products_in_category_from_pricing_table('product_producer', $fluctuations_footer, 8);
        if (!empty($get_latest_products_cat)) {
    ?>
            <div class="swiper SwiperNavasanFooter mb-20 a-md:mb-10 tab:mb-5">
                <div class="swiper-wrapper">
                    <?php foreach ($get_latest_products_cat as $key => $item) {
                        $get_price_change_info = get_price_change_info($item->product_id);
                    ?>
                        <div class="swiper-slide w-max pl-[30px] border-l border-[#a6b6b6]">
                            <div class="item flex items-center gap-2 item-navasan <?= @$get_price_change_info->price_change ?>">
                                <a href="<?= get_the_permalink($item->product_id) ?>" class='text-[13px] text-[#cedede] font-bold'>
                                    <?= @title_generator($item->post_title, 'rounded-md bg-[#9eb0b0] text-[14px] text-[#cedede] px-2 mx-2')  ?>
                                </a>
                                <div class="flex items-center gap-1">
                                    <ins class="text-[15px] text-[#cedede] font-bold no-underline"><?= @number_format($get_price_change_info->latest_price) ?></ins>
                                    <span class="text-[11px] text-[#cedede] font-bold">تومان</span>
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
    <div class="container 2xl m-auto">
        <?php if (isset($logo_wave_footer) && !empty($logo_wave_footer)) { ?>
            <div class="wave-footer">
                <?= @wp_get_attachment_image($logo_wave_footer, "full", false, ['class' => 'mt-4']) ?>
            </div>
        <?php } ?>
        <div class="footer-main flex items-start mb-20 a-xl:flex-wrap a-md:mb-5">
            <div class="col-footer max-w-[32%] min-w-[32%] flex flex-col pl-8 ml-8 a-xl:ml-5 a-xl:pl-5 a-xl:max-w-full a-xl:min-w-full a-xl:mb-10 ml:pl-0 ml:ml-0">
                <div class="mb-10 flex items-center gap-4 ml:mb-6">
                    <?php if (isset($barcode_side_logo_footer) && !empty($barcode_side_logo_footer)) { ?>
                        <?= @wp_get_attachment_image($barcode_side_logo_footer, "full", false, ['class' => 'w-5 h-5 object-contain']) ?>
                    <?php } ?>
                    <?php if (isset($logo_text_footer) && !empty($logo_text_footer)) { ?>
                        <?= @wp_get_attachment_image($logo_text_footer, "full", false, ['class' => 'h-5 object-contain']) ?>
                    <?php } ?>
                    <?php if (isset($slogan_footer) && !empty($slogan_footer)) { ?>
                        <span class='text-[12px] text-[#d2e1e1] font-bold'><?= @esc_attr($slogan_footer) ?></span>
                    <?php } ?>
                </div>
                <div class="flex items-start gap-6 mb-7">
                    <?php if (isset($list_nemads) && !empty($list_nemads)) { ?>
                        <div class="flex items-center flex-col gap-3 nemads-footer">
                            <?= @$list_nemads ?>
                        </div>
                    <?php } ?>
                    <?php if (isset($description_footer) && !empty($description_footer)) { ?>
                        <div class='text-[12px] text-[#fff] font-bold leading-[2.3] text-justify line-clamp-5'>
                            <?= @esc_attr($description_footer) ?>
                        </div>
                    <?php } ?>
                </div>
                <?php if (isset($list_social) && !empty($list_social)) { ?>
                    <div class="flex items-center justify-between">
                        <span class='text-[12px] text-[#d2e1e1] font-bold'><?= @esc_attr($title_social_footer) ?></span>
                        <div class="flex items-center">
                            <?php foreach ($list_social as $key => $value) {
                            ?>
                                <a href="<?= @esc_attr($value['link']['url']) ?>" title="<?= @esc_attr($value['link']['title']) ?>" class='item-social text-[15px] text-[#cbdcdc] px-2 transition-3s hover:text-[#fff]' target="_blank" rel="nofollow noopener noreferrer">
                                    <i class="icon-<?= @esc_attr($value['icon']) ?>"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="col-footer max-w-[36.3%] min-w-[29.3%] flex items-start gap-12 pl-8 ml-8 a-xl:ml-5 a-xl:pl-5 2xl:gap-3 a-xl:max-w-[42%] a-xl:min-w-[42%] ml:order-3 ml:max-w-full ml:min-w-full ml:ml-0 ml:pl-0">
                <?php if (isset($list_link_footer['list'][0]['list_link']) && !empty($list_link_footer['list'][0]['list_link'])) { ?>
                    <div>
                        <?php if (isset($list_link_footer['title_1']) && !empty($list_link_footer['title_1'])) { ?>
                            <span class='text-[12px] text-[#d2e1e1] font-bold flex mb-9 ml:mb-4'><?= @esc_attr($list_link_footer['title_1']) ?></span>
                        <?php } ?>
                        <ul>
                            <?php foreach ($list_link_footer['list'][0]['list_link'] as $key => $value) {
                            ?>
                                <li>
                                    <a href="<?= @esc_attr($value['link']['url']) ?>" target="<?= @esc_attr($value['link']['target']) ?>" class='text-[12px] text-[#ffffff] flex font-bold py-2 line-clamp-1'>
                                        <?= @esc_attr($value['link']['title']) ?>
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>
                <div class="grow">
                    <?php if (isset($list_link_footer['title_2']) && !empty($list_link_footer['title_2'])) { ?>
                        <span class='text-[12px] text-[#d2e1e1] font-bold flex mb-9 ml:mb-4'><?= @esc_attr($list_link_footer['title_2']) ?></span>
                    <?php } ?>
                    <div class="flex items-start justify-between a-xl:justify-start a-xl:gap-10 ml:gap-3">
                        <?php if (isset($list_link_footer['list'][1]['list_link']) && !empty($list_link_footer['list'][1]['list_link'])) { ?>
                            <ul>
                                <?php foreach ($list_link_footer['list'][1]['list_link'] as $key => $value) {
                                ?>
                                    <li>
                                        <a href="<?= @esc_attr($value['link']['url']) ?>" target="<?= @esc_attr($value['link']['target']) ?>" class='text-[12px] text-[#ffffff] flex font-bold py-2 line-clamp-1'>
                                            <?= @esc_attr($value['link']['title']) ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                        <?php if (isset($list_link_footer['list'][2]['list_link']) && !empty($list_link_footer['list'][2]['list_link'])) { ?>
                            <ul>
                                <?php foreach ($list_link_footer['list'][2]['list_link'] as $key => $value) {
                                ?>
                                    <li>
                                        <a href="<?= @esc_attr($value['link']['url']) ?>" target="<?= @esc_attr($value['link']['target']) ?>" class='text-[12px] text-[#ffffff] flex font-bold py-2 line-clamp-1'>
                                            <?= @esc_attr($value['link']['title']) ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="grow flex flex-col ml:order-2 ml:mb-10">
                <?php if (isset($location_footer) && !empty($location_footer)) { ?>
                    <div class="flex items-center justify-between gap-5 mb-9 2xl:gap-1 a-md:flex-col a-md:items-stretch">
                        <?php foreach ($location_footer as $key => $value) { ?>
                            <a href="<?= @esc_attr($value['link']['url']) ?>" rel="nofollow noopener noreferrer" target="_blank" class="rounded-md overflow-hidden bg-white flex items-center filter-location-footer grow">
                                <span class='text-[12px] text-[#668282] font-bold bg-[#edf7f7] py-2 px-3'>مسیربابی با</span>
                                <?php if (isset($value['pic']) && !empty($value['pic'])) { ?>
                                    <span class='py-2 px-3 m-auto'>
                                        <?= @wp_get_attachment_image($value['pic'], 'full', false, ['class' => 'h-4 object-contain max-w-[50px] min-w-[50px] mix-blend-darken']) ?>
                                    </span>
                                <?php } ?>
                            </a>
                        <?php } ?>
                    </div>
                <?php } ?>
                <ul class="flex flex-col gap-8 leading-[1]">
                    <?php if (isset($adress_footer) && !empty($adress_footer)) { ?>
                        <li class="flex items-center gap-3 tab:flex-wrap">
                            <div class="flex items-center gap-4 tab:w-full">
                                <i class="icon-map text-[16px] text-white"></i>
                                <span class='text-[12px] text-[#ffffff] font-bold whitespace-nowrap'>آدرس دفتر
                                    مرکزی</span>
                            </div>
                            <span class='text-[12px] text-[#ffffff] font-bold line-clamp-1'><?= @esc_attr($adress_footer) ?></span>
                        </li>
                    <?php } ?>
                    <li class="flex items-center gap-3 tab:flex-wrap">
                        <div class="flex items-center gap-4 grow tab:w-full">
                            <i class="icon-call text-[16px] text-white"></i>
                            <span class='text-[12px] text-[#ffffff] font-bold whitespace-nowrap'><?= @esc_attr($call_footer['title']) ?></span>
                        </div>
                        <?php if (isset($call_footer['call_1']) && !empty($call_footer['call_1'])) { ?>
                            <a href="<?= @esc_attr($call_footer['call_1']['url']) ?>" rel="nofollow noopener noreferrer" class='text-[28px] text-[#ffffff] font-bold line-clamp-1 flex flex-row-reverse items-center gap-2'>
                                <?= @title_generator($call_footer['call_1']['title'], '') ?>
                            </a>
                        <?php } ?>
                        <?php if (isset($call_footer['call_2']) && !empty($call_footer['call_2'])) { ?>
                            <a href="<?= @esc_attr($call_footer['call_2']['url']) ?>" rel="nofollow noopener noreferrer" class='text-[28px] text-[#ffffff] font-bold line-clamp-1 flex flex-row-reverse items-center gap-2'>
                                <?= @title_generator($call_footer['call_2']['title'], '') ?>
                            </a>
                        <?php } ?>
                    </li>
                    <li class="flex items-center gap-3 tab:flex-wrap">
                        <div class="flex items-center gap-4 grow tab:w-full">
                            <i class="icon-email1 text-[16px] text-white"></i>
                            <span class='text-[12px] text-[#ffffff] font-bold whitespace-nowrap'><?= @esc_attr($email_footer['title']) ?></span>
                        </div>
                        <?php if (!empty($email_footer['email_1']['title']) && !empty($email_footer['email_1']['url'])) { ?>
                            <a href="<?= @esc_attr($email_footer['email_1']['url']) ?>" target="_blank" rel="nofollow noopener noreferrer" class='text-[12px] text-[#ffffff] font-bold line-clamp-1 mr-5'><?= @esc_attr($email_footer['email_1']['title']) ?></a>
                        <?php } ?>
                        <?php if (!empty($email_footer['email_2']['title']) && !empty($email_footer['email_2']['url'])) { ?>
                            <a href="<?= @esc_attr($email_footer['email_2']['url']) ?>" target="_blank" rel="nofollow noopener noreferrer" class='text-[12px] text-[#ffffff] font-bold line-clamp-1 mr-5'><?= @esc_attr($email_footer['email_2']['title']) ?></a>
                        <?php } ?>
                    </li>
                    <?php if (isset($communication_through_footer['list']) && !empty($communication_through_footer['list'])) { ?>
                        <li class="flex items-center gap-3 tab:flex-wrap">
                            <div class="flex items-center gap-4 grow tab:w-full">
                                <i class="icon-chat3 text-[16px] text-white"></i>
                                <span class='text-[12px] text-[#ffffff] font-bold whitespace-nowrap'><?= @esc_attr($communication_through_footer['title']) ?></span>
                            </div>
                            <?php foreach ($communication_through_footer['list'] as $key => $value) { ?>
                                <a href="<?= @esc_attr($value['link']['url']) ?>" target="_blank" rel="nofollow noopener noreferrer" class='text-[12px] text-[#ffffff] font-bold line-clamp-1'><?= @esc_attr($value['link']['title']) ?></a>
                            <?php } ?>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div class="footer-bottom flex items-center justify-between a-md:flex-col-reverse a-md:gap-8">
            <div class="flex items-center gap-7">
                <img src="<?= THEME_URL ?>/assets/img/ivahid.png" alt="" width="38px" height="38px">
                <div class="flex flex-col gap-2">
                    <span class='text-[11px] text-[#ffffff] font-bold'>اين وبسايت متعلق به شــرکت آسن استیل ميباشد و
                        تمامی
                        حقوق آن محفوظ ميباشد.</span>
                    <span class='text-[11px] text-[#ffffff] font-bold opacity-60'>© 2023 ASENSTEELCOMPANY</span>
                </div>
            </div>
            <div class="border border-[#a0bbbb] rounded-[10px] flex items-stretch news-letter">
                <input type="text" class='text-[12px] text-[#d2e1e1] font-bold bg-transparent p-4 min-w-[270px] focus:outline-none placeholder:text-[#d2e1e1]' placeholder="عضویت در خبر نامه ایمیل ...">
                <button class='text-[14px] text-[#ffffff] font-bold px-5 border-r border-[#a0bbbb]'>ثبت</button>
            </div>
        </div>
    </div>
</footer>


<div class="menu-main-mobile mobile-menu box-poupup-special flex flex-col p-5">
    <div class="action-close-menu-mobile flex items-center justify-between border-b-2 border-[#e9f3f3] pb-5 cursor-pointer">
        <span class='text-[15px] text-[#233564] font-bold'>دسته بندی محصولات</span>
        <i class="icon-close text-[#fff] text-[8px] w-5 h-5 rounded-[6px] bg-[#233564] flex items-center justify-center cursor-pointer"></i>
    </div>
    <div class="main-mobile">
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'mobile_menu',
                'menu_class' => 'mobile_menu_ul_main'
            )
        );
        ?>
    </div>
</div>