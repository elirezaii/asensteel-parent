<?php get_header() ?>
<?php
$get_price_change_info = get_price_change_info(get_the_ID());
$title_custom = get_field("title_custom", $product_id);
if (empty($title_custom)) {
    $title_custom = get_the_title($item->product_id);
}
$product_category = get_first_taxonomy_term(get_the_ID(), 'product_category');
$product_producer = get_first_taxonomy_term(get_the_ID(), 'product_producer');
$product_unit = get_first_taxonomy_term(get_the_ID(), 'product_unit');
$product_loading_place = get_first_taxonomy_term(get_the_ID(), 'product_loading_place');
$product_unit_sale = get_first_taxonomy_term(get_the_ID(), 'product_unit_sale');
if ($product_unit_sale->term_id) {
    $step = get_field("step", 'term_' . $product_unit_sale->term_id);
}
$get_count_product_item = OrderManager::GetCountProductCartItem(get_the_ID());
?>
<div class="bg-[#f7f8fa]">
    <div class="container 2xl flex gap-8 py-12 lg:flex-col 2xl:flex-wrap">
        <div class="min-w-[245px] max-w-[245px] lg:max-w-full sidebar">
            <div class="sticky top-2 flex flex-col">
                <?php get_template_part('template-parts/sidebar/widget', 'access-main') ?>
                <?php get_template_part('template-parts/sidebar/widget', 'list-cat-product') ?>
            </div>
        </div>
        <div class="flex-grow overflow-hidden md:grow-0 md:w-full">
            <div class="bg-[#b7bfcd1a] p-5 Breadcrumb rounded-xl mb-8">
                <nav class="woocommerce-breadcrumb whitespace-nowrap tab:overflow-auto tab:pb-4">
                    <?= custom_display_breadcrumb() ?>
                </nav>
            </div>
            <div class="bg-white flex flex-col  pt-10 rounded-xl mb-9">
                <div class="flex items-center justify-between px-10 border-b border-[#e9edf3] pb-10 mb-10 md:flex-col md:gap-y-6 md:justify-center">
                    <div>
                        <span class="text-[18px] text-[#6b798d] font-bold title-single">
                            <?= title_generator($title_custom, 'inline-flex items-center justify-center text-[23px] text-white font-bold leading-none bg-[#f03147] rounded-xl mx-2 p-1') ?>
                        </span>
                    </div>
                    <div class="flex items-stretch gap-2 h-[28px]">
                        <span data-id="<?php the_ID() ?>" class="favorites-event-post cursor-pointer flex items-center justify-center rounded-lg w-[28px]  bg-[#fff4f5] text-[10px] text-[#f03147]" href=""><i class="icon-bookmark1"></i></span>
                    </div>
                </div>
                <div class="flex gap-4 px-10 border-b border-[#e9edf3] pb-10 mb-10 md:flex-col-reverse md:justify-center md:items-center md:gap-4">
                    <ul class="grid grid-cols-3 flex-grow gap-y-8 md:w-full mo:grid-cols-2">
                        <?php if (isset($product_category) && !empty($product_category)) { ?>
                            <li class="flex flex-col gap-2 ">
                                <span class="text-[#aab5c6] text-[13px] font-bold">دسته بندی محصول</span>
                                <a href="<?= get_term_link($product_category) ?>" class="text-[#2758a4] text-[13px] font-bold"><?= @$product_category->name ?></a>
                            </li>
                        <?php } ?>
                        <?php if (isset($product_loading_place) && !empty($product_loading_place)) { ?>
                            <li class="flex flex-col gap-2">
                                <span class="text-[#aab5c6] text-[13px] font-bold">محــل تحویــل</span>
                                <span class="text-[#808c9e] text-[13px] font-bold"><?= @$product_loading_place->name ?></span>
                            </li>
                        <?php } ?>
                        <?php if (isset($product_unit) && !empty($product_unit)) { ?>
                            <li class="flex flex-col gap-2">
                                <span class="text-[#aab5c6] text-[13px] font-bold">واحـــد خرید</span>
                                <span class="text-[#808c9e] text-[13px] font-bold"><?= @$product_unit->name ?></span>
                            </li>
                        <?php } ?>
                        <?php if (isset($product_producer) && !empty($product_producer)) { ?>
                            <li class="flex flex-col gap-2">
                                <span class="text-[#aab5c6] text-[13px] font-bold">تولید کننده</span>
                                <a href="<?= get_term_link($product_producer) ?>" class="text-[#2758a4] text-[13px] font-bold"><?= @$product_producer->name ?></a>
                            </li>
                        <?php } ?>
                        <li class="flex flex-col gap-2">
                            <span class="text-[#aab5c6] text-[13px] font-bold">تاریخ بروزرســانی</span>
                            <span class="text-[#808c9e] text-[13px] font-bold flex items-center gap-3">
                                <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                                <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('Y.m.d', $get_price_change_info->latest_date) : "" ?></span>
                            </span>
                        </li>
                        <li class="flex flex-col gap-2">
                            <span class="text-[#aab5c6] text-[13px] font-bold">کد محصول</span>
                            <span class="text-[#808c9e] text-[13px] font-bold">AH<?php the_ID() ?></span>
                        </li>
                    </ul>
                    <?php if (has_post_thumbnail()) { ?>
                        <?php get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'max-w-[160px] object-contain']) ?>
                    <?php } else {
                        $pic_not_found = get_field("pic_not_found_single_product", 'option');
                    ?>
                        <?= @wp_get_attachment_image($pic_not_found, 'full', false, ['class' => 'max-w-[160px] object-contain']) ?>
                    <?php } ?>
                </div>
                <div class="bg-[#fcfdfd] pb-10 px-10 flex md:flex-wrap justify-center md:md:gap-y-4">
                    <div class="flex flex-col pl-10 ml-10 tab:pl-3 tab:ml-3 item-color <?= @$get_price_change_info->price_change ?>">
                        <span class="text-[13px] text-co-gray2 font-bold">آخرین تغییر قیمت</span>
                        <span class="flex items-center gap-2">
                            <i class="text-[14px] text">%</i>
                            <span class="text text-[30px] font-bold"><?= @$get_price_change_info->percentage_change ?></span>
                            <span class="bg rounded-xl text-white font-normal text-[11px] py-1 px-2 inline-flex items-center gap-1">
                                <i class="icon-plus text-[9px]"></i>
                                <?= @$get_price_change_info->price_change_status ?>
                            </span>
                        </span>
                        <span class="text font-bold text-[11px]">
                            <ins class=" text-[19px] "><?= @$get_price_change_info->price_difference ?></ins>
                            تومان
                        </span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[13px] text-co-gray2 font-bold">قیمت هر <?= @$product_unit_sale->name ?></span>
                        <span class="flex items-center gap-2">
                            <span class="text-[#636f81] text-[28px] font-bold"><?= @number_format($get_price_change_info->latest_price) ?></span>
                            <span class="bg-[#f03147] rounded-xl text-white font-bold text-[15px]  px-1">
                                تومان
                            </span>
                        </span>
                        <span class="text-co-gray2 font-bold text-[13px] flex items-center gap-3">
                            <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                            <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('Y.m.d', $get_price_change_info->latest_date) : "" ?></span>
                        </span>
                    </div>
                    <div class="flex items-center gap-3 grow justify-end md:justify-center tab:flex-wrap">
                        <div class="border border-[#e9edf3] rounded-xl p-3 flex items-center BoxQuantity mo:w-full" data-id="<?= the_ID() ?>">
                            <i class="icon-plus text-[13px] text-[#04aa5e] p-2 increase cursor-pointer"></i>
                            <input class="text-[21px] text-[#717c8d] font-bold focus:border-none focus:outline-none text-center max-w-[64px] mo:max-w-full" type="number" value="<?= @$get_count_product_item ?? 1 ?>" min="0" step="<?= @$step ?>">
                            <i class="icon-minus text-[#c8ced9] text-[4px] p-2 decrease cursor-pointer"></i>
                        </div>
                        <span class="AddtoCartSingle GradientCartAdd cursor-pointer text-[#ffffff] text-[14px] font-bold flex items-center gap-5 px-7 py-5 rounded-xl mo:w-full mo:justify-center">
                            اضافه به سبد
                            <i class="icon-cart2 text-[19px]"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="bg-white flex flex-col pt-11 pb-20 px-10 rounded-xl blur-4">
                <div class="flex items-center justify-between mb-20 flex-wrap gap-3">
                    <span class="text-[15px] text-[#808c9e] font-bold flex items-center gap-2 flex-wrap">
                        قیمت میلگرد
                        <span class="inline-flex items-center justify-center text-[17px] text-white font-bold leading-none bg-[#f03147] rounded-xl mx-2 p-2">15</span>
                        دیگر کارخانه ها نسبت به
                        <span class="text-[#245198]">ذوب آهن اصفهان</span>
                    </span>
                    <span class="text-[13px] text-co-gray5 font-bold">
                        تومان
                    </span>
                </div>
                <div class="flex items-center justify-center gap-8 mb-20 flex-wrap">
                    <span class="text-[13px] text-[#214b8e] font-bold flex items-center gap-2 ">
                        <em class="w-[17px] h-[17px] bg-[#214b8e] rounded-lg"></em>
                        قیمت این محصول
                    </span>
                    <span class="text-[13px] text-[#04aa5e] font-bold flex items-center gap-2 ">
                        <em class="w-[17px] h-[17px] bg-[#04aa5e] rounded-lg"></em>
                        قیمت های ارزان تر
                    </span>
                    <span class="text-[13px] text-co-red font-bold flex items-center gap-2 ">
                        <em class="w-[17px] h-[17px] bg-co-red rounded-lg"></em>
                        قیمت های گرانتر
                    </span>
                    <span class="text-[13px] text-[#c88e0b] font-bold flex items-center gap-2 ">
                        <em class="w-[17px] h-[17px] bg-[#c88e0b] rounded-lg"></em>
                        بهترین قیمت
                    </span>
                </div>
                <a href="" class="bg-[#c88e0b] text-[14px] text-white font-bold px-9 py-5 rounded-xl inline-flex items-center justify-center m-auto w-auto">مشاهده
                    محصول
                    پیشنهادی</a>
            </div>

        </div>
        <div class="min-w-[380px] max-w-[380px] lg:max-w-full 2xl:min-w-full 2xl:max-w-full">
            <div class="sticky top-2 flex flex-col">
                <?php get_template_part('template-parts/sidebar/widget', 'chart'); ?>
                <?php get_template_part('template-parts/sidebar/widget', 'cart'); ?>
                <?php get_template_part('template-parts/sidebar/widget', 'experts-red'); ?>
            </div>
        </div>
    </div>
</div>
<?php get_footer() ?>