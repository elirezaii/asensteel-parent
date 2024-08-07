<?php
$title_custom = get_field("title_custom");
if (empty($title_custom)) {
    $title_custom = get_the_title();
}
$get_count_product_item = OrderManager::GetCountProductCartItem(get_the_ID());
$get_info_product_item = OrderManager::GetInfoProductCartItem(get_the_ID());
if (isset($get_info_product_item['term_id']) && !empty($get_info_product_item['term_id'])) {
    $term_unit = get_term($get_info_product_item['term_id']);
    $list_unit_product = get_field("list_unit_product");
    if (!empty($list_unit_product)) {
        $found_key = array_search($get_info_product_item['term_id'], array_column($list_unit_product, 'unit'));
        $kg = $list_unit_product[$found_key]['kg'];
        $unit_one = get_field("unit_one", "term_" . $get_info_product_item['term_id']);
        if (isset($list_unit_product) && !empty($list_unit_product)) {
            foreach ($list_unit_product as $key => $value) {
                $list_unit_product[$key]["name"] = get_term($value['unit'])->name;
            }
        }
    }
}
$get_price_change_info = get_price_change_info(get_the_ID());
$term_first = get_first_taxonomy_term(get_the_ID(), 'product_category');
$pic = get_info_shop_page($term_first->term_id, 'cart_pic', '');
?>
<li class="item-cart flex items-center rounded-2xl border border-[#e7f2f2] p-8 drop-shadow-cart a-sxl:flex-wrap tab:py-4 item-navasan <?= @$get_price_change_info->price_change ?>" data-id="<?php the_ID() ?>" data-kg="<?= $kg ? @esc_attr($kg) : 1 ?>" data-price="<?= @esc_attr($get_price_change_info->latest_price) ?>" data-unit-one="<?= "$unit_one" ?>">
    <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'w-20 h-20 object-contain ml-14 tab:m-auto tab:mb-3']) ?>
    <div class="tab:w-full">
        <a href="<?= the_permalink() ?>" class="text-[21px] text-[#233564] font-black flex mb-5 tab:text-[18px] tab:mb-3">
            <?php the_title() ?>
        </a>
        <ul class="flex items-stretch gap-9 tab:flex-col tab:gap-2">
            <li class="flex flex-col justify-between gap-1 tab:flex-row">
                <span class="text-[13px] text-[#5C8282] font-bold">آخرین نوسان قیمت</span>
                <div class="flex items-center justify-center gap-3">
                    <div class="flex items-center gap-[2px] color">
                        <i class="icon-arrow-top-s text-[6px]"></i>
                        <span class="text-[17px]"><?= @$get_price_change_info->percentage_change ?></span>
                        <span class="text-[10px]">%</span>
                    </div>
                    <div class="flex items-center gap-1 price_difference color">
                        <span class="text-[17px]"><?= @$get_price_change_info->price_difference ?></span>
                        <span class="text-[12px]">تـــومـان</span>
                    </div>
                </div>
            </li>
            <li class="flex flex-col justify-between gap-1 tab:flex-row">
                <span class="text-[13px] text-[#5C8282] font-bold">آخرین بروزرسانی قیمت</span>
                <div class="text-[14px] text-[#457272] font-bold flex items-center gap-4">
                    <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                    <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('d . m . Y', $get_price_change_info->latest_date) : "" ?></span>
                </div>
            </li>
            <li class="flex flex-col justify-between gap-1 tab:flex-row">
                <span class="text-[13px] text-[#5C8282] font-bold">قیمت خرید کنونی</span>
                <div class="flex items-center gap-1">
                    <span class="text-[22px] text-[#233564] font-bold leading-[1]"><?= @number_format($get_price_change_info->latest_price) ?></span>
                    <span class="text-[13px] text-[#457272] font-bold">تومان</span>
                </div>
            </li>
            <?php if (isset($kg) && !empty($kg) && isset($term_unit->name) && !empty($term_unit->name)) { ?>
                <li class="flex flex-col justify-between gap-1 tab:flex-row">
                    <span class="text-[13px] text-[#5C8282] font-bold">وزن تقریبی هر <?= @esc_attr($term_unit->name) ?></span>
                    <div class="text-[18px] text-[#457272]  font-bold flex items-center gap-1">
                        <span>
                            <?= @esc_attr(number_format($kg)) ?>
                        </span>
                        <span class="text-[12px] text-[#457272] font-bold">کیلوگرم</span>
                    </div>
                </li>
            <?php } ?>
        </ul>
    </div>
    <div class="mr-auto mt-auto a-sxl:m-auto a-sxl:mt-5 tab:w-full">
        <div class="flex items-center mb-1 gap-3">
            <?php if (!empty($list_unit_product)) { ?>
                <span class="text-[14px] text-[#a9bfbf] font-bold"> واحد : </span>
                <div class="text-[14px] text-[#457272] font-bold flex items-center gap-4">
                    <div class="select-vip addtocart normal">
                        <div class="select-onclick hidden flex items-center justify-between text-[14px] border rounded-lg">
                            <span class="text text-[15px] text-[#233564] font-bold"> <?= @esc_attr($term_unit->name) ?></span>
                            <i class="icon-arrow-btn text-[7px] text-[#233564]"></i>
                        </div>
                        <ul class="tab-title tab-title-select home flex items-center">
                            <?php foreach ($list_unit_product as $key => $value) {
                            ?>
                                <li class="item tab item-css <?= $value['unit'] == $term_unit->term_id ? 'active' : '' ?>" data-id="<?= @esc_attr($value['unit']) ?>" data-name="<?= @esc_attr($value['name']) ?>" data-kg="<?= @esc_attr($value['kg']) ?>">
                                    <?= @esc_attr($value['name']) ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="flex items-stretch gap-1 BoxQuantity">
            <span class="increase drop-shadow-cart border border-[#e7f2f2] rounded-[9px] min-w-[40px] h-10 flex items-center justify-center cursor-pointer text-[#8bb9b9] transition-3s hover:bg-[#f6fafb] hover:text-[#233564]"><i class="icon-positive text-[9px]"></i></span>
            <input type="number" class="change-count-product drop-shadow-cart text-[20px] text-[#233564] font-bold border border-[#e7f2f2] rounded-[9px] text-center max-w-[110px] focus:outline-none tab:grow tab:max-w-[unset] tab:w-full" value="<?= @$get_count_product_item ?>" min="1" step="<?= $step ?? '1' ?>">
            <span class="decrease drop-shadow-cart border border-[#e7f2f2] rounded-[9px] min-w-[40px] h-10 flex items-center justify-center cursor-pointer text-[#8bb9b9] transition-3s hover:bg-[#f6fafb] hover:text-[#233564]"><i class="icon-negative text-[2px]"></i></span>
            <span class="delete drop-shadow-cart border border-[#e7f2f2] rounded-[9px] min-w-[40px] h-10 flex items-center justify-center cursor-pointer transition-3s hover:bg-[#f6fafb] mr-2"><i class="icon-delete text-[16px] text-[#e20c0c]"></i></span>
        </div>
    </div>
</li>