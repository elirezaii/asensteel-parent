<?php
global $post;
$link_learn_buy = get_field("link_learn_buy", 'option');
$term_first_category = get_first_taxonomy_term(get_the_ID(), 'product_category');
$pic = get_info_shop_page($term_first_category->term_id, 'pic_single', '');
$get_price_change_info = get_price_change_info(get_the_ID());
$list_experts_swiper = get_info_shop_page($term_first_category->term_id, 'list_experts', 'list_experts_default_shop');
$list_product_best = get_list_best_price(get_the_ID());
$list_unit_product = get_field("list_unit_product");
$description_unit = get_field("description_unit");
if (isset($list_unit_product) && !empty($list_unit_product)) {
    foreach ($list_unit_product as $key => $value) {
        $list_unit_product[$key]["name"] = get_term($value['unit'])->name;
    }
}
$list_tab = [
    'contents' => [
        'name' => 'contents',
        'lable' => 'توضیحات محصول',
    ],
    'best-price' => [
        'name' => 'best-price',
        'lable' => 'مناسب ترین قیمت ها',
        'data' => ['list_product' => $list_product_best]
    ],
    'list-products' => [
        'name' => 'list-products',
        'lable' => 'پرفروش ترین محصولات',
    ],
    'advantages-disadvantages' => [
        'name' => 'advantages-disadvantages',
        'lable' => 'امتیاز این محصول',
    ],
    'experts' => [
        'name' => 'experts',
        'lable' => 'کارشناسان فروش',
    ],
    'comment' => [
        'name' => 'comment',
        'lable' => 'دیدگاه مشتریان',
    ],
];
?>
<?php get_header() ?>
<main class="mt-14 pt-4 border-t border-[#e2eeee] ml:border-none ml:mt-0">
    <div class="container 2xl m-auto">
        <div class="flex items-center justify-between mb-12 ml:mb-4 tab:flex-col tab:gap-3">
            <nav aria-label="breadcrumbs" class="rank-math-breadcrumb">
                <?= custom_display_breadcrumb() ?>
            </nav>
            <div class="flex items-center gap-2">
                <span class='text-[13px] text-[#8ba5a5] font-bold'>کد محصول :</span>
                <span class='text-[14px] text-[#8ba5a5] font-bold'>AS<?= the_ID() ?></span>
            </div>
        </div>
        <div class="max-w-[1270px] min-w-[1270px] m-auto a-sxl:min-w-full a-sxl:max-w-full">
            <div class="sticky top-0 a-xl:relative 2xl:hidden">
                <div class="flex flex-col items-center absolute pl-9 right-0 translate-x-full row-product" data-id="<?php the_ID() ?>">
                    <i data-price="<?= @(int)($get_price_change_info->latest_price) ?>" data-description="<?= @esc_attr($description_unit) ?>" data-units='<?= $list_unit_product ? json_encode($list_unit_product) : '' ?>' class="icon-cart1 openPoupupAddToCart text-[21px] text-[#29cd8d] cursor-pointer pt-0 py-3"></i>
                    <!-- <i class="icon-chart1 text-[20px] text-[#29cd8d] cursor-pointer py-3"></i> -->
                    <i data-id="<?php the_ID() ?>" class="icon-bookmark favorites-event-post  text-[17px] text-[#8ba5a5] cursor-pointer py-3"></i>
                    <i class="icon-share share-tap-single text-[17px] text-[#8ba5a5] cursor-pointer py-3"></i>
                    <a href="#ScrollChangePriceChart" class="icon-statistics text-[12px] text-[#8ba5a5] cursor-pointer py-3"></a>
                    <span class="text-[23px] text-[#ffffff] font-bold bg-[#ff6600] rounded-[6px] flex flex-col py-2 px-[7px] leading-[1] my-3 avgRating">
                        <?= avg_rating_post() ?> <i class="icon-menu2 text-[13px]"></i>
                    </span>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-[210px] a-sxl:gap-[50px] lx:gap-9 a-lg:grid-cols-2 a-lg:mb-4 a-lg:gap-5 a-sm:grid-cols-1">
                <div class="relative a-lg:order-2" id="ScrollChangePriceChart">
                    <span class="title-contact text-[14px] text-[#96b2b2] font-bold flex mb-9 leading-[1] a-sm:mb-4">
                        <span>نمودار نوسانات قیمت</span>
                    </span>
                    <canvas class="ChangePriceChart ChangePriceChart-js w-full max-h-[200px]" data-product-id="<?= is_singular() ? get_the_ID() : '' ?>"></canvas>
                </div>
                <div class="max-w-[320px] min-w-[320px] m-auto flex flex-col items-center justify-center mb-16 a-lg:order-1 a-lg:mb-4 a-lg:col-span-2 a-sm:col-span-1 tab:max-w-full tab:min-w-full">
                    <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'max-w-[130px] max-h-[130px] object-contain mb-7 a-md:mb-4']) ?>
                    <div class="flex flex-col mb-8 a-md:mb-4">
                        <?php if (isset($term_first_category->name) && !empty($term_first_category->name)) { ?>
                            <a href="<?= get_term_link($term_first_category) ?>" class='text-[40px] text-[#3e6c6c] font-black text-center'><?= @esc_attr($term_first_category->name) ?></a>
                        <?php } ?>
                        <span class='text-[14px] text-[#3e6c6c] font-bold text-center'><?= get_the_title() ?></span>
                    </div>
                    <ul class="w-full flex flex-col gap-2 mb-4">
                        <li class="flex items-center justify-between item-navasan <?= @$get_price_change_info->price_change ?>">
                            <span class='text-[13px] text-[#457272] font-bold'>
                                آخرین نوسان قیمت
                            </span>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-[2px] color">
                                    <span class='icon-percent text-[9px]'></span>
                                    <span class='text-[17px]'><?= @$get_price_change_info->percentage_change ?></span>
                                    <span class='icon-arrow-btn-s text-[7px]'></span>
                                </div>
                                <div class="flex items-center gap-1 color">
                                    <span class='text-[17px]'><?= @$get_price_change_info->price_difference ?></span>
                                    <span class='text-[12px]'>تومان</span>
                                </div>
                            </div>
                        </li>
                        <li class="flex items-center justify-between">
                            <span class='text-[13px] text-[#457272] font-bold'>آخرین بروزرسانی قیمت</span>
                            <div class="flex items-center gap-3 text-[14px] text-[#457272]">
                                <?php if (isset($get_price_change_info->latest_date) && !empty($get_price_change_info->latest_date)) { ?>
                                    <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                                    <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('d . m . Y', $get_price_change_info->latest_date) : "" ?></span>
                                <?php } else { ?>
                                    <span>---</span>
                                <?php } ?>
                            </div>
                        </li>
                    </ul>
                    <div class="flex items-center justify-between w-full mb-4">
                        <span class='text-[14px] text-[#457272] font-bold'>قیمت محصول</span>
                        <?php if (isset($get_price_change_info->latest_price) && !empty($get_price_change_info->latest_price)) { ?>
                            <div class="flex items-center gap-1">
                                <span class='text-[24px] text-[#233564] font-bold'><?= @number_format($get_price_change_info->latest_price) ?></span>
                                <span class='text-[14px] text-[#457272] font-bold'>تومان</span>
                            </div>
                        <?php } else { ?>
                            <span class='text-[14px] text-[#457272] font-bold'>تماس بگیرید</span>
                        <?php } ?>
                    </div>
                    <div class="row-product cursor-pointer w-full" data-id="<?php the_ID() ?>">
                        <span class="openPoupupAddToCart drop-shadow-add-to-cart-single flex items-center gap-[18px] px-6 py-4 rounded-[32px] bg-[#233564] w-full mb-5 a-md:mb-4" data-price="<?= @(int)($get_price_change_info->latest_price) ?>" data-description="<?= @esc_attr($description_unit) ?>" data-units='<?= $list_unit_product ? json_encode($list_unit_product) : '' ?>'>
                            <i class="icon-cart1 text-[17px] text-[#22e498]"></i>
                            <span class='text-[20px] text-[#ffffff] font-black grow'>ثبت سفارش محصول</span>
                            <i class="icon-arrrow-left text-[12px] text-[#fff] transition-3s"></i>
                        </span>
                    </div>
                    <div class="flex items-center gap-2 w-full">
                        <?php if (isset($link_learn_buy) && !empty($link_learn_buy)) { ?>
                            <?php generate_link($link_learn_buy, 'action-vip-single text-[14px] text-[#233564] font-bold flex items-center gap-2 rounded-[6px] border border-[#e7f2f2] py-2 px-3 m-auto', 'icon-alert text-[14px] text-[#f23248]') ?>
                        <?php } ?>
                        <?php if (isset($list_product_best) && !empty($list_product_best)) { ?>
                            <span class='best-price-tap text-[14px] text-[#ffffff] font-bold action-best-price-single px-2 py-2 flex items-center justify-center gap-4 rounded-[6px] grow cursor-pointer'>
                                مناسب ترین قیمت محصول
                                <i class="icon-hot text-[14px]"></i>
                            </span>
                        <?php } ?>
                    </div>
                </div>
                <?php if ($list_experts_swiper) {
                    $i = 1; ?>
                    <div class="a-lg:order-3">
                        <span class="title-contact experts-single-title text-[14px] text-[#96b2b2] font-bold flex mb-9 leading-[1] a-sm:mb-4">
                            <span class="mr-auto pr-7 pl-0">کارشناسان فروش محصول</span>
                        </span>
                        <?php foreach ($list_experts_swiper as $key => $value) {
                            if ($i == 2) {
                                break;
                            }
                            $user = get_userdata($value);
                            $internal_number = get_field('internal_number', 'user_' . $value);
                            $phone_number = get_field('phone_number', 'user_' . $value);
                            $button_call_number = get_field('button_call_number', 'user_' . $value);
                            $first_communication = get_field('first_communication', 'user_' . $value);
                            $two_communication = get_field('two_communication', 'user_' . $value);
                            $pic = get_field('pic', 'user_' . $value);
                            $categories = get_field('categories', 'user_' . $value);
                            $expert_post_type = get_field('expert_post_type', 'user_' . $value);
                        ?>
                            <div class="w-full">
                                <div class="flex items-center gap-3 mb-7 a-md:mb-4">
                                    <div class="grow">
                                        <div class="mb-3">
                                            <a href="<?= $expert_post_type ? get_the_permalink($expert_post_type) : "#" ?>" class='text-[16px] text-[#3e6c6c] font-bold'><?= @esc_attr($user->display_name) ?></a>
                                            <?php if (isset($categories) && !empty($categories)) { ?>
                                                <ul class="list-cat-quick flex items-center text-[13px] text-[#809e9e]">
                                                    <?php foreach ($categories as $key => $item) {
                                                        $term = get_term($item);
                                                        if ($term->name && $key < 1) {
                                                    ?>
                                                            <a href="<?= get_term_link($item) ?>"><?= @esc_attr($term->name); ?></a>
                                                    <?php }
                                                    } ?>
                                                </ul>
                                            <?php } ?>
                                        </div>
                                        <a href="<?= @esc_attr($phone_number['url']) ?>" rel="nofollow" class='text-[22px] text-[#3e6c6c] font-bold'><?= @title_generator($phone_number['title']) ?></a>
                                        <a href="<?= @esc_attr($internal_number['url']) ?>" rel="nofollow" class="bg-[#29cd8d] rounded-[5px] text-[#fff] px-1 leading-[1.4] flex items-center justify-between gap-1 min-w-[83px] max-w-max">
                                            <span class="text-[12px]">داخلی</span>
                                            <span class="text-[17px]"><?= @esc_attr($internal_number['title']) ?></span>
                                        </a>
                                    </div>
                                    <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'max-w-[110px] max-h-[120px] object-contain']) ?>
                                </div>
                                <div class="flex items-stretch gap-2 shadow-connection-experts">
                                    <a href="<?= @esc_attr($button_call_number['url']) ?>" class="item rounded-[9px] border border-[#e7f2f2] bg-[#ffffff] h-12 flex items-center gap-3 justify-center grow">
                                        <i class="icon-call1 text-[15px] text-[#23cb83]"></i>
                                        <span class='text-[14px] text-[#3e6c6c] font-bold'>تماس با کاشناس</span>
                                    </a>
                                    <a href="<?= @esc_attr($first_communication['url']) ?>" rel="nofollow" class="item rounded-[9px] border border-[#e7f2f2] bg-[#ffffff] h-12 flex items-center justify-center grow"><i class="icon-telegram1 text-[14px] text-[#49bee9]"></i></a>
                                    <a href="<?= @esc_attr($two_communication['url']) ?>" rel="nofollow" class="item rounded-[9px] border border-[#e7f2f2] bg-[#ffffff] h-12 flex items-center justify-center grow"><i class="icon-whatsapp1 text-[15px] text-[#23cb83]"></i></a>
                                </div>
                            </div>
                        <?php $i++;
                        } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="container 2xl m-auto overflow-hidden">
        <?php if (isset($list_tab) && !empty($list_tab)) {
            $i = 0;
            $k = 0; ?>
            <div class="max-w-[1170px] min-w-[1170px] m-auto a-sxl:max-w-full a-sxl:min-w-full" data-tabindex="tab-single-product">
                <div class="border border-[#e7f2f2] rounded-[15px] mb-7 ml:mb-4 ml:border-none">
                    <div class="tab-title flex justify-center items-center list-tab-single-pro ml:grid ml:grid-cols-6 ml:gap-2 a-md:grid-cols-3">
                        <?php foreach ($list_tab as $key => $item) { ?>
                            <span class='item-tab-single text-[14px] text-[#85a2a2] font-bold py-7 px-5 border-b-[3px] border-[#fff] cursor-pointer ml:text-[13px] ml:px-1 ml:py-4 ml:border ml:border-[#e7f2f2] ml:rounded-xl ml:text-center tab-<?= @esc_attr($item['name']) ?> <?= $i == 0  ? 'active' : '' ?>' data-tab="tab-single-product_<?= @esc_attr($item['name']) ?>" data-parent="tab-single-product"><?= @esc_attr($item['lable']) ?></span>
                        <?php $i++;
                        } ?>
                    </div>
                </div>
                <div class="tab-content mb-10">
                    <?php foreach ($list_tab as $key => $item) {
                    ?>
                        <div class="items-tab-content items-center <?= $k == 0 ? 'active' : '' ?>" data-tabc="tab-single-product_<?= @esc_attr($item['name']) ?>" data-parent="tab-single-product">
                            <?php get_template_part('template-parts/tab-single-product/tab', $item['name'], $item['data']) ?>
                        </div>
                    <?php $k++;
                    } ?>
                </div>
            </div>
        <?php } ?>
    </div>
</main>
<?php get_template_part('template-parts/poupup-add-product'); ?>
<?php get_footer() ?>