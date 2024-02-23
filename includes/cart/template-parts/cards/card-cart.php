<?php
$title_custom = get_field("title_custom");
if (empty($title_custom)) {
    $title_custom = get_the_title();
}
$product_custom_term = get_first_taxonomy_term(get_the_ID(), 'product_loading_place');
$product_producer = get_first_taxonomy_term(get_the_ID(), 'product_producer');
$product_unit_sale = get_first_taxonomy_term(get_the_ID(), 'product_unit_sale');
if (isset($product_unit_sale->term_id) && !empty($product_unit_sale->term_id)) {
    $step = get_field("step", 'term_' . $product_unit_sale->term_id);
}
$get_count_product_item = OrderManager::GetCountProductCartItem(get_the_ID());
$get_price_change_info = get_price_change_info(get_the_ID());
?>
<li class="item-cart flex items-center border-b border-[#e9edf3] pb-10 mb-10 px-9 md:flex-col md:items-start" data-id="<?php the_ID() ?>">
    <div class="flex flex-col pl-10 ml-8 border-l border-[#e9edf3] min-w-[250px] md:w-full md:border-none md:mb-6">
        <a href="<?php the_permalink() ?>" class="text-[15px] text-[#6b798d] font-bold mb-7">
            <?= title_generator($title_custom, 'inline-flex items-center justify-center text-[18px] text-white font-bold leading-none bg-[#f03147] rounded-md mx-2 p-1') ?>
        </a>
        <ul class="flex items-center gap-5">
            <?php if (isset($product_custom_term) && !empty($product_custom_term)) { ?>
                <li class="flex flex-col gap-1">
                    <span class='text-[12px] text-[#aab5c6] font-bold'>محــل تحویــل
                    </span>
                    <span class='text-[13px] text-[#808c9e] font-bold'><?= @$product_custom_term->name ?>
                    </span>
                </li>
            <?php } ?>
            <?php if (isset($product_producer) && !empty($product_producer)) { ?>
                <li class="flex flex-col gap-1">
                    <span class='text-[12px] text-[#aab5c6] font-bold'>تولید کننده
                    </span>
                    <a href="<?= get_term_link($product_producer) ?>" class='text-[13px] text-[#808c9e] font-bold'>
                        <?= @$product_producer->name ?>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>
    <div class="flex items-center justify-between grow md:w-full md:flex-wrap">
        <div class="flex flex-col">
            <?php if (isset($product_unit_sale) && !empty($product_unit_sale)) { ?>
                <span class="text-[13px] text-co-gray2 font-bold">قیمت هر <?= @$product_unit_sale->name ?></span>
            <?php } ?>
            <span class="flex items-center gap-2">
                <span class="text-[#636f81] text-[28px] font-bold tab:text-[22px]"><?= @number_format($get_price_change_info->latest_price) ?></span>
                <span class="bg-[#f03147] rounded-xl text-white font-bold text-[15px]  px-1 tab:text-[13px]">
                    تومان
                </span>
            </span>
            <span class="text-co-gray2 font-bold text-[13px] flex items-center gap-2">
                <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('Y/m/d', $get_price_change_info->latest_date) : "" ?></span>
            </span>
        </div>
        <div class="flex flex-col gap-3">
            <span class='text-[13px] text-[#8e9cb1] font-bold'>سفارش این محصول</span>
            <div class="border border-[#e9edf3] rounded-xl p-3 flex items-center justify-between BoxQuantity min-w-[180px] tab:max-w-[100px] tab:min-w-[140px]">
                <i class="icon-plus text-[13px] text-[#04aa5e] p-2 increase cursor-pointer"></i>
                <input class="change-count-product text-[21px] text-[#717c8d] font-bold focus:border-none focus:outline-none text-center max-w-[64px] tab:text-[18px]" type="number" value="<?= @$get_count_product_item ?>" min="0" step="<?= $step ?? '1' ?>">
                <i class="icon-minus text-[#c8ced9] text-[4px] p-2 decrease cursor-pointer"></i>
            </div>
        </div>
    </div>
</li>