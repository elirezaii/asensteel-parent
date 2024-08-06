<?php
$get_price_change_info = get_price_change_info(get_the_ID());
$title_custom = get_field("title_custom", get_the_ID());
if (empty($title_custom)) {
    $title_custom = get_the_title(get_the_ID());
}
$term_first = get_first_taxonomy_term(get_the_ID(), 'product_category');
$pic = get_info_shop_page($term_first->term_id, 'pic_special', '');
?>
<div class="swiper-slide w-max">
    <div class="item-product-popular flex flex-col gap-4 border border-[#e7f2f2] rounded-[22px] bg-white px-8 pt-11 pb-9 min-w-[350px] max-w-[350px] a-md:min-w-[300px] a-md:px-4 a-md:py-4 item-navasan <?= @$get_price_change_info->price_change ?>">
        <div class="flex items-start justify-between">
            <div class="flex flex-col gap-3">
                <a href="<?php the_permalink() ?>" class='text-[15px] text-[#6f9292] font-bold'>
                    <?= title_generator($title_custom, 'text-[14px] text-[#fff] font-bold bg-[#f23248] rounded-md px-[6px] inline-block pt-[4px] pb-[1px] leading-[0.7] mx-3') ?>
                </a>
                <span class='text-[13px] text-[#a9c4c4] font-bold'></span>
            </div>
            <div class="max-w-[55px] max-h-[55px] min-w-[55px] min-h-[55px]">
                <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'object-contain']) ?>
            </div>
        </div>
        <div class="flex items-center justify-between">
            <div class="flex flex-col font-bold">
                <span class="text-[15px] text-[#a2bbbb] font-bold"><?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                <span class="text-[14px] text-[#afc9c9] font-bold"><?= $get_price_change_info->latest_date ? @get_persian_post_date('d . m . Y', $get_price_change_info->latest_date) : "" ?></span>
            </div>
            <div class="flex items-stretch justify-start gap-1">
                <div class="flex flex-col justify-between items-end">
                    <span class='text-[17px] color font-bold leading-[1]'><?= @$get_price_change_info->price_difference ?></span>
                    <span class='text-[12px] color font-bold'>تومان</span>
                </div>
                <div class="flex flex-col justify-between items-end px-1 py-[4px] h-7 bg rounded-[7px] text-white leading-[0]">
                    <i class="icon-arrow-top-s text-[6px]"></i>
                    <div>
                        <span class='text-[14px]'><?= @$get_price_change_info->percentage_change ?></span>
                        <i class="icon-percent text-[7px]"></i>
                    </div>
                </div>
            </div>
            <div class="flex flex-col items-end leading-[1]">
                <?php if ($get_price_change_info->latest_price != 0) { ?>
                    <span class='text-[17px] text-[#6a9494] font-bold'><?= @number_format($get_price_change_info->latest_price) ?></span>
                    <span class='text-[12px] text-[#92adad] font-bold'>تومان</span>
                <?php } else { ?>
                    <span class='text-[14px] text-[#7f92ab]'>تماس بگیرید</span>
                <?php } ?>
            </div>
        </div>
    </div>
</div>