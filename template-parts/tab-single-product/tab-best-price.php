<?php
$list_product = $args['list_product'];
?>
<?php if (isset($list_product) && !empty($list_product)) {
    $i = 0; ?>
    <ul class="flex flex-col gap-4 a-sm:gap-2">
        <?php foreach ($list_product as $key => $item) {
            $list_unit_product = get_field("list_unit_product", $item['id']);
            $description_unit = get_field("description_unit", $item['id']);
            if (isset($list_unit_product) && !empty($list_unit_product)) {
                foreach ($list_unit_product as $key => $value) {
                    $list_unit_product[$key]["name"] = get_term($value['unit'])->name;
                }
            }
        ?>
            <li class="shadow-box-tab-single rounded-[15px] border border-[#e7f2f2] px-7 py-6 flex items-center row-product a-sm:px-2 a-sm:py-3 a-sm:flex-wrap a-sm:gap-4" data-id="<?= @esc_attr($item['id']) ?>">
                <a href="<?= get_the_permalink($item['id']) ?>" class="flex items-center gap-6 grow a-sm:gap-1">
                    <span class='text-[15px] text-[#233564] font-bold a-sm:text-[13px]'><?= @esc_attr($item['title']) ?></span>
                    <?php if ($i == 0) { ?>
                        <span class='text-[13px] text-[#ffffff] font-bold bg-[#29cd8d] rounded-[3px] px-[3px] a-sm:text-[10px]'>ارزان
                            ترین</span>
                    <?php } ?>
                </a>
                <div class="flex items-center">
                    <div class="flex items-center gap-1 px-[22px] a-sm:px-2">
                        <ins class='text-[21px] text-[#233564] font-bold a-sm:text-[14px]'><?= @number_format($item['price']) ?></ins>
                        <span class='text-[13px] text-[#233564] font-bold a-sm:text-[10px]'>تومان</span>
                    </div>
                    <i data-price="<?= @(int)($item['price']) ?>" data-description="<?= @esc_attr($description_unit) ?>" data-units='<?= $list_unit_product ? json_encode($list_unit_product) : '' ?>' class="icon-cart1 openPoupupAddToCart text-[17px] text-[#29cd8d] px-[22px] border-r border-[#d9e8e8] cursor-pointer a-sm:px-2"></i>
                    <a href="<?= get_the_permalink($item['id']) ?>" class="icon-chart1 text-[17px] text-[#29cd8d] pr-[22px] pl-2 border-r border-[#d9e8e8] cursor-pointer a-sm:pr-2"></a>

                </div>
            </li>
        <?php $i++;
        } ?>
    </ul>
<?php } ?>