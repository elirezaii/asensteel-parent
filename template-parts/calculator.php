<?php
// $current_term = $args['current_term'];
// $formula = get_field("formula", "term_" . $current_term->term_id);
// if (empty($formula))
//     return;

$list_select = get_list_calculate_weight()['corner'];
?>
<div class="pt-5 weight-table" data-formula="<?= @esc_attr($list_select['formula']) ?>">
    <div class="flex items-center gap-4 mb-7">
        <i class="icon-scan text-[18px] text-[#a4bebe]"></i>
        <span class='text-[13px] text-[#6c8c8c] font-bold'>محاسبه وزن میلگرد آجدار</span>
    </div>
    <div class="flex flex-col gap-2 mb-5">
        <?php foreach ($list_select['items'] as $key => $item) {
        ?>
            <div class="w-full item-symbol" data-symbol="<?= @esc_attr($item['symbol']) ?>">
                <div class="border border-[#e8f1f1] rounded-[20px] px-6 flex items-center gap-5">
                    <span class='text-[13px] text-[#6c8c8c] font-bold'><?= @esc_attr($item['name']) ?></span>
                    <input placeholder="<?= @esc_attr($item['placeholder']) ?>" type="text" class="weight-table__field-input grow max-w-[40%] text-[18px] text-[#6c8c8c] font-bold bg-transparent py-[17px] text-left focus:outline-none mr-auto">
                    <span class='text-[12px] text-[#94b4b4] font-bold'><?= @esc_attr($item['next']) ?></span>
                </div>
            </div>
        <?php } ?>
    </div>
    <div class="bg-[#29cd8d] rounded-[20px] px-6 py-[18px] flex items-center gap-2 leading-[1] shadow-[0px_7px_20px_0px_#ccf6e3]">
        <span class='text-[16px] text-[#ffffff] font-bold'>وزن</span>
        <ins class='text-[39px] text-[#ffffff] font-bold no-underline mr-auto weight-table__result-val'>0</ins>
        <span class="flex flex-col text-[10px] text-[#ffffff] leading-[1.2]">
            <span>کـیلو</span>
            <span>گــرم</span>
        </span>
    </div>
</div>