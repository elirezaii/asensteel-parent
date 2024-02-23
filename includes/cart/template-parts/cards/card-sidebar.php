<?php
$product_unit_sale = get_first_taxonomy_term(get_the_ID(), 'product_unit_sale');
$get_count_product_item = OrderManager::GetCountProductCartItem(get_the_ID());
$get_price_change_info = get_price_change_info(get_the_ID());

?>
<li class="item-cart flex justify-between border-b-2 border-[#e9edf3] pb-5 mb-5" data-id="<?php the_ID() ?>" data-price="<?= floor($get_price_change_info->latest_price) ?>" data-count="<?= @$get_count_product_item ?>">
    <span class='text-[13px] text-[#808c9e] font-bold'><?php the_title() ?></span>
    <span class='text-[16px] text-[#808c9e] font-bold flex gap-1 items-center'>
        <span class="count"><?= @$get_count_product_item ?></span>
        <span class='text-[12px] text-[#a3b0c4] font-bold'><?= @$product_unit_sale->name ?></span>
    </span>
    <ins class='text-[16px] text-[#808c9e] font-bold tab:text-[14px] price'><?= @number_format($get_price_change_info->latest_price * $get_count_product_item) ?></ins>
</li>