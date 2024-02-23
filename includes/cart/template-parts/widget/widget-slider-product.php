<?php
$slider_product_cart = get_field("slider_product_cart", 'option');
?>
<?php if (isset($slider_product_cart) && !empty($slider_product_cart)) { ?>
    <div class="BoxSwiperListProductShowCart">
        <div class="swiper SwiperListProductShowCart w-full">
            <div class="swiper-wrapper">
                <?php foreach ($slider_product_cart as $key => $item) {
                    $product_id = $item['product'];
                    $get_price_change_info = get_price_change_info($product_id);
                    $title_custom = get_field("title_custom", $product_id);
                    if (empty($title_custom)) {
                        $title_custom = get_the_title($product_id);
                    }
                    $product_producer = get_first_taxonomy_term($product_id, 'product_producer');
                    $product_loading_place = get_first_taxonomy_term($product_id, 'product_loading_place');

                ?>
                    <div class="swiper-slide">
                        <div class="bg-white rounded-xl px-8 pt-10 pb-7 w-full h-full">
                            <div class="mb-11 flex items-center justify-between">
                                <div class="flex flex-col">
                                    <span class="text-[15px] text-[#6b798d] font-bold mb-7">
                                        <?= title_generator($title_custom, 'inline-flex items-center justify-center text-[18px] text-white font-bold leading-none bg-[#f03147] rounded-md mx-2 p-1') ?>
                                    </span>
                                    <ul class="flex items-center gap-10">
                                        <?php if (isset($product_loading_place->term_id) && !empty($product_loading_place->term_id)) { ?>
                                            <li class="flex flex-col gap-1">
                                                <span class="text-[12px] text-[#aab5c6] font-bold">محــل تحویــل
                                                </span>
                                                <span class="text-[13px] text-[#808c9e] font-bold">
                                                    <?= @esc_attr($product_loading_place->name) ?>
                                                </span>
                                            </li>
                                        <?php } ?>
                                        <?php if (isset($product_producer->term_id) && !empty($product_producer->term_id)) { ?>
                                            <li class="flex flex-col gap-1">
                                                <span class="text-[12px] text-[#aab5c6] font-bold">تولید کننده
                                                </span>
                                                <span class="text-[13px] text-[#808c9e] font-bold">
                                                    <?= @esc_attr($product_producer->name) ?>
                                                </span>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <?php if (isset($item['pic']) && !empty($item['pic'])) { ?>
                                    <div>
                                        <?= @wp_get_attachment_image($item['pic'], 'full', false, ['class' => 'w-[98px] h-[98px] object-contain rounded-xl']) ?>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="flex items-center justify-between item-color <?= @$get_price_change_info->price_change ?>">
                                <div class="flex flex-col pl-9 border-l border-[#e9edf3]">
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
                                <div class="flex flex-col items-end">
                                    <?php if (isset($product_unit_sale->name) && !empty($product_unit_sale->name)) { ?>
                                        <span class="text-[13px] text-co-gray2 font-bold">قیمت هر <?= @$product_unit_sale->name ?></span>
                                    <?php } ?>
                                    <span class="flex items-center gap-2">
                                        <span class="text-[#636f81] text-[28px] font-bold tab:text-[20px]"><?= @number_format($get_price_change_info->latest_price) ?></span>
                                        <span class="bg-[#f03147] rounded-xl text-white font-bold text-[15px]  px-1">
                                            تومان
                                        </span>
                                    </span>
                                    <span class="text-co-gray2 font-bold text-[13px] flex items-center gap-2">
                                        <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                                        <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('Y/m/d', $get_price_change_info->latest_date) : "" ?></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>