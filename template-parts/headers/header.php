<?php
$list_link_header = get_field("list_link_header", 'option');
$logo_main = get_field("logo_main", 'option');
$logo_main_res = get_field("logo_main_res", 'option');
$info_call_header = get_field("info_call_header", 'option');
$fluctuations_header = get_field("fluctuations_header", 'option');
$enable_fluctuations_header = get_field("enable_fluctuations_header", 'option');
if ($enable_fluctuations_header) {
    $get_latest_products_cat = getLastProductPricingData(12);
} else {
    $get_latest_products_cat = get_latest_products_in_category_from_pricing_table('product_producer', $fluctuations_header, 8);
}
?>
<header class="lx:pb-2 ml:hidden box-header-sticky">
    <div class="container 2xl m-auto">
        <div class="header-top flex items-center justify-between pt-10 pb-5 lx:pt-5">
            <div class="flex items-center">
                <?php if (!empty($fluctuations_header)) {
                    if (!empty($get_latest_products_cat)) {
                ?>
                        <div class="swiper h-5  SwiperFluctuationsHeader pl-8 ml-8 mr-0 box-content border-l border-[#e2e9e9] lx:border-0">
                            <div class="swiper-wrapper flex flex-col">
                                <?php foreach ($get_latest_products_cat as $key => $item) {
                                    $get_price_change_info = get_price_change_info($item->product_id);
                                ?>
                                    <div class="swiper-slide">
                                        <a href="<?= get_the_permalink($item->product_id) ?>" class="flex items-center gap-3 item-navasan <?= @$get_price_change_info->price_change ?>">
                                            <span class='text-[13px] text-[#233564] font-bold flex items-center gap-1 line-clamp-1 whitespace-nowrap'>
                                                <?= @title_generator($item->post_title, 'text-[14px] text-[#FFFFFF] font-bold bg-[#f23248] rounded-md px-[6px] leading-[1] pt-[2px]') ?>
                                            </span>
                                            <span class="flex items-center gap-1">
                                                <ins class="text-[15px] text-[#3e6868] font-bold no-underline"><?= @number_format($get_price_change_info->latest_price) ?></ins>
                                                <span class="text-[12px] text-[#3e6868] font-bold">تومان</span>
                                            </span>
                                            <span class="bg text-[#ffffff] rounded-md px-1 leading-[1] flex items-center gap-[2px]  pt-[2px]">
                                                <i class="icon-arrow-top-s text-[5px]"></i>
                                                <span class='text-[14px] font-bold'><?= @$get_price_change_info->percentage_change ?></span>
                                            </span>
                                        </a>
                                    </div>
                                <?php  } ?>
                            </div>
                        </div>
                <?php }
                } ?>
                <?php if (isset($list_link_header) && !empty($list_link_header)) { ?>
                    <ul class="list-menu-top flex items-center lx:hidden">
                        <?php foreach ($list_link_header as $key => $value) { ?>
                            <li>
                                <a href="<?= @esc_attr($value['link']['url']) ?>" target="<?= @esc_attr($value['link']['target']) ?>" class='item text-[13px] text-[#5C8282] font-bold flex items-center gap-2'>
                                    <?php if (isset($value['play']) && !empty($value['play'])) { ?>
                                        <i class="paly w-4 h-4 bg-[#f23248] icon-play text-white text-[7px] flex items-center justify-center rounded-full"></i>
                                    <?php } ?>
                                    <?php if (isset($value['new']) && !empty($value['new'])) { ?>
                                        <span class='new text-[13px] text-[#ffffff] font-bold bg-[#f23248] rounded-[4px] px-[2px] leading-[1.2]'>جدید</span>
                                    <?php } ?>
                                    <?= @esc_attr($value['link']['title']) ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } ?>
            </div>
            <div class="box-hover-call-header relative z99999">
                <div class="box-hover-call-header-item flex items-center gap-7">
                    <span class='text-[13px] text-[#82a6a6] font-bold'><?= @esc_attr($info_call_header['title_main']) ?></span>
                    <a href="<?= @esc_attr($info_call_header['call']['url']) ?>" rel="noreferrer nofollow noopener" class='text-[20px] text-[#233564] font-bold'>
                        <?= @title_generator($info_call_header['call']['title']) ?>
                    </a>
                    <?php if (isset($info_call_header['pic']) && !empty($info_call_header['pic'])) { ?>
                        <div class="w-7 h-7 pic-user-call-header-top relative">
                            <?= @wp_get_attachment_image($info_call_header['pic'], 'full', false, ['class' => 'object-contain overflow-hidden rounded-full not-lazy-load-vip']) ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="box-hover-call-header-open absolute left-0 top-full z-50 pt-4">
                    <div class="rounded-[30px] bg-[#f5fafa] px-10 py-10 flex items-stretch flex-row-reverse">
                        <div class="flex flex-col items-end pr-16">
                            <span class='text-[15px] text-[#233564] font-bold mb-3'>
                                <?= @esc_attr($info_call_header['title_poup']) ?>
                            </span>
                            <div class="flex items-end gap-9 mb-10">
                                <?php if (isset($info_call_header['time']) && !empty($info_call_header['time'])) {
                                    foreach ($info_call_header['time'] as $key => $value) {  ?>
                                        <div>
                                            <span class='text-[13px] text-[#233564] font-bold'><?= @esc_attr($value['title']) ?></span>
                                            <div class="flex items-center gap-2 text-[17px] text-[#233564]">
                                                <span><?= @esc_attr($value['start']) ?></span>
                                                <span class="text-[13px]">الی</span>
                                                <span><?= @esc_attr($value['end']) ?></span>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                                <a href="<?= @esc_attr($info_call_header['call']['url']) ?>" rel="noreferrer nofollow noopener" class='text-[43px] text-[#2bcd8f] font-bold flex items-center flex-row-reverse gap-1 leading-[1]'>
                                    <?= @title_generator($info_call_header['call']['title'], 'text-[#233564]') ?>
                                </a>
                            </div>
                            <ul class=" ltr flex flex-col gap-5">
                                <?php if (isset($info_call_header['adress']) && !empty($info_call_header['adress'])) { ?>
                                    <li class="flex items-center gap-4">
                                        <i class="icon-map1 text-[18px] text-[#233564]"></i>
                                        <a href="" class='text-[13px] text-[#233564] font-bold'>
                                            <?= @esc_attr($info_call_header['adress']) ?>
                                        </a>
                                    </li>
                                <?php } ?>
                                <li class="flex items-center gap-4">
                                    <i class="icon-email text-[14px] text-[#233564]"></i>
                                    <?php if (!empty($info_call_header['email']['email_1']['title']) && !empty($info_call_header['email']['email_1']['url'])) { ?>
                                        <a href="<?= @esc_attr($info_call_header['email']['email_1']['url']) ?>" target="_blank" rel="nofollow noopener noreferrer" class='text-[13px] text-[#233564] font-bold'>
                                            <?= @esc_attr($info_call_header['email']['email_1']['title']) ?>
                                        </a>
                                    <?php } ?>
                                    <?php if (!empty($info_call_header['email']['email_2']['title']) && !empty($info_call_header['email']['email_2']['url'])) { ?>
                                        <a href="<?= @esc_attr($info_call_header['email']['email_2']['url']) ?>" target="_blank" rel="nofollow noopener noreferrer" class='text-[13px] text-[#233564] font-bold'>
                                            <?= @esc_attr($info_call_header['email']['email_2']['title']) ?>
                                        </a>
                                    <?php } ?>
                                </li>
                                <?php if (isset($info_call_header['communication_through']['list']) && !empty($info_call_header['communication_through']['list'])) { ?>
                                    <li class="flex items-center gap-4">
                                        <i class="icon-chat1  text-[14px] text-[#233564]"></i>
                                        <?php foreach ($info_call_header['communication_through']['list'] as $key => $value) { ?>
                                            <a href="<?= @esc_attr($value['link']['url']) ?>" target="_blank" rel="nofollow noopener noreferrer" class='text-[13px] text-[#233564] font-bold'><?= @esc_attr($value['link']['title']) ?></a>
                                        <?php } ?>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                        <div class="flex flex-col gap-3 pl-8 box-right-info-hover">
                            <?php if (isset($info_call_header['list_directions']) && !empty($info_call_header['list_directions'])) { ?>
                                <?php foreach ($info_call_header['list_directions'] as $key => $value) { ?>
                                    <a href="<?= @esc_attr($value['link']['url']) ?>" target="_blank" rel="noreferrer nofollow noopener" class="drop-shadow-social-call-hover flex items-center justify-center bg-white rounded-xl w-[48px] h-[48px]">
                                        <?= @wp_get_attachment_image($value['pic'], 'full , false', ['max-w-[26px] max-h-[26px] object-contain mix-blend-darken']) ?>
                                    </a>
                                <?php } ?>
                            <?php } ?>
                            <?php if (isset($info_call_header['barcode']) && !empty($info_call_header['barcode'])) { ?>
                                <span class="open_barcode_poupup flex items-center justify-center bg-[#d9eaea] rounded-xl w-[48px] h-[48px] cursor-pointer" data-img="<?= @wp_get_attachment_image_url($info_call_header['barcode'], 'full', false) ?>">
                                    <?= @wp_get_attachment_image($info_call_header['barcode'], 'full , false', ['max-w-[26px] max-h-[26px] object-contain mix-blend-darken']) ?>
                                </span>
                            <?php  } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-main flex items-center gap-3 pt-5 lx:pt-2">
            <?php if (isset($logo_main) && !empty($logo_main)) { ?>
                <a href="<?= home_url() ?>" class="ml-8">
                    <?= @wp_get_attachment_image($logo_main, 'full', false, ['class' => 'object-contain max-w-[140px] not-lazy-load-vip']) ?>
                </a>
            <?php } ?>
            <div class="box-all-menu relative">
                <span class="menu-product-icon relative flex items-center gap-5 rounded-xl text-[16px] text-[#233564] font-bold px-7 py-4 ml-5 cursor-pointer bg-[#eaf4f4]">
                    <!-- <span class="border-special"></span> -->
                    محصـــولات
                    <i class="icon-menu text-[16px] text-[#233564]"></i>
                </span>
                <?php get_template_part('template-parts/mega', 'menu') ?>
            </div>

            <div class="relative box-all-search">
                <form action="" class="box-form-search main rounded-xl min-w-[400px] flex items-center justify-between box-search-header pl-3 lx:min-w-0">
                    <input type="text" class='text-[14px] text-[#a7c1c1] font-bold pr-6 py-4 bg-transparent grow focus:outline-none lx:max-w-[250px] lx:min-w-[250px]' placeholder="جست و جوی سریع محصولات فولادی">
                    <i class="search-loading"></i>
                    <button type="submit" class="w-9 h-9 rounded-lg flex items-center justify-center mr-3"><i class="icon-search text-[14px] text-[#233564]"></i></button>
                </form>
                <?php get_template_part('template-parts/search/box-search', 'ajax') ?>
            </div>

            <div class="flex items-stretch gap-5 grow justify-end lx:gap-2">
                <div class="relative">
                    <a href="<?= home_url() . "/cart" ?>" class="flex items-center justify-center px-8 py-4 rounded-xl icon-special lx:px-4 item-tooltip  h-full">
                        <span class="border-special"></span>
                        <svg width="19" height="21">
                            <use xlink:href="#cart-ic"></use>
                        </svg>
                    </a>
                    <span class="absolute text-[13px] translate-x-1/2 whitespace-nowrap transition-3s bg-[#f9f9f9] text-[#233564] rounded-[3px] py-[2px] px-3 z-0">
                        سبد خرید
                    </span>
                </div>
                <div class="relative">
                    <a href="<?= home_url() . "/my-account" ?>" class="flex items-center justify-center px-8 py-4 rounded-xl icon-special  lx:px-4 item-tooltip h-full">
                        <span class="border-special"></span>
                        <i class="icon-user text-[18px] text-[#839f9f]"></i>
                    </a>
                    <span class="absolute  text-[13px] translate-x-1/2 whitespace-nowrap transition-3s bg-[#f9f9f9] text-[#233564] rounded-[3px] py-[2px] px-3 z-0">
                        حساب کاربری
                    </span>
                </div>
                <span class='quick-inquiry quick-inquiry-js text-[16px] text-[#0b1838] font-bold rounded-xl cursor-pointer px-9 py-4 lx:px-3'>
                    استعلام قیمت سریع
                </span>
            </div>
        </div>
    </div>
</header>

<?php
$get_count_product_cart = OrderManager::GetCountProductCart();
?>
<header class="container 2xl m-auto hidden ml:flex header-responsive-shadow sticky top-0 z-[999] bg-white">
    <div class="flex items-center py-5 gap-5 w-full">
        <i class="icon-menu icon-menu-mobile text-[14px] text-[#233564] cursor-pointer"></i>
        <a href="<?= home_url() . "/cart" ?>" class="cursor-pointer relative">
            <svg width="19" height="21">
                <use xlink:href="#cart-ic"></use>
            </svg>
            <span class="count-items-cart counter-cart text-[14px] text-white rounded-[6px] h-4 min-w-[16px] bg-[#f31362] inline-flex items-center justify-center absolute -top-1 left-2 -translate-x-full leading-[1] pt-[2px] ">
                <?= @esc_attr($get_count_product_cart) ?>
            </span>
        </a>
        <i class="icon-search text-[17px] text-[#233564] cursor-pointer mr-[7px]"></i>
        <a href="<?= home_url() ?>" class="mr-auto inline-flex not-lazy-load-vip">
            <?= @wp_get_attachment_image($logo_main_res, 'full', false, ['class' => 'max-h-[23px] object-contain w-auto not-lazy-load-vip']) ?>
        </a>
    </div>
</header>


<div class="relative box-all-search box-poupup">
    <div class="flex items-center gap-3 pt-4 pb-7 close-box cursor-pointer a-md:pb-5">
        <i class="icon-close-box1 text-[20px] text-[#f23248]"></i>
        <span class="text-[17px] text-[#233564] font-bold">بستن</span>
    </div>
    <form action="" class="box-form-search rounded-xl min-w-[400px] flex items-center justify-between box-search-header pl-3 lx:min-w-0 ml:mb-4">
        <input type="text" class='text-[14px] text-[#a7c1c1] font-bold pr-6 py-4 bg-transparent grow focus:outline-none lx:max-w-[250px] lx:min-w-[250px]' placeholder="جست و جوی سریع محصولات فولادی">
        <i class="search-loading"></i>
        <button type="submit" class="w-9 h-9 rounded-lg flex items-center justify-center mr-3"><i class="icon-search text-[14px] text-[#233564]"></i></button>
    </form>
    <?php get_template_part('template-parts/search/box-search', 'ajax') ?>
</div>

<?php get_template_part("template-parts/responsive-menu") ?>