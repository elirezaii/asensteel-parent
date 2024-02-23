<?php
$slider_product_panel = get_field("slider_product_panel", 'option') ?? getLastProductPricingData(8);
$product_ids = array();
if (!empty($slider_product_panel)) {
    foreach (getLastProductPricingData() as $product) {
        $product_ids[] = $product->product_id;
    }
}

$args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'orderby' => 'post__in',
    'posts_per_page' => 8,
    'post__in' => empty($slider_product_panel) ? $product_ids : $slider_product_panel
);
$the_query = new WP_Query($args);
?>
<?php if ($the_query->have_posts()) { ?>
    <div class="ParentSwiperSliderProductPanelUnderAccess">
        <div class="swiper swiperSliderProductPanelUnderAccess w-full bg-[#f7f8fa]">
            <div class="swiper-wrapper">
                <?php while ($the_query->have_posts()) {
                    $the_query->the_post();
                    $get_price_change_info = get_price_change_info(get_the_ID());
                    $title_custom = get_field("title_custom", $product_id);
                    if (empty($title_custom)) {
                        $title_custom = get_the_title($product_id);
                    }
                ?>
                    <div class="swiper-slide px-1">
                        <div class="border border-[#e9edf3] rounded-xl px-7 py-8 flex flex-col item-color <?= @$get_price_change_info->price_change ?>">
                            <span class='text-[15px] text-[#6b798d] font-bold mb-5'>
                                <?= title_generator($title_custom, 'inline-flex items-center justify-center text-[19px] text-white font-bold leading-none bg-[#f03147] rounded-lg mx-2 p-1') ?>
                            </span>
                            <span class="flex items-center gap-1 leading-[1]">
                                <span class="bg rounded-xl text-white font-normal text-[11px] py-1 px-2 inline-flex items-center gap-1">
                                    <i class="icon-plus text-[9px]"></i>
                                    کاهش
                                </span>
                                <i class="text-[14px] text">%</i>
                                <span class="text text-[30px] font-bold"><?= @$get_price_change_info->percentage_change ?></span>
                            </span>
                            <ins class='text-[19px] text font-bold'>
                                <?= @$get_price_change_info->price_difference ?>
                                <span class='text-[11px] text font-bold'>تومان</span>
                            </ins>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
<?php
    wp_reset_query();
    wp_reset_postdata();
} ?>