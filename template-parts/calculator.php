<?php
$current_term = $args['current_term'];
$parent = get_field("category_parent", "term_" . $current_term->term_id);
$formula = get_field('formula', "term_" . $current_term->term_id);
if ((empty($formula) || $formula == 'none') && !empty($parent)) {
    $formula = get_field('formula', "term_" . $parent);
}
if (empty($formula))
    return;

$list_select = get_list_calculate_weight()[$formula];
if ($list_select['items']) {
?>
    <div class="2xl:fixed 2xl:top-0 2xl:right-0 2xl:bottom-0 2xl:left-0 2xl:bg-[rgba(0,0,0,.4)] z-[70] 2xl:hidden weight-table-content">
        <div class="pt-5 weight-table weight-details" data-formula="<?= @esc_attr($list_select['formula']) ?>" data-formula-name="<?= @esc_attr($formula) ?>">
            <?php if (isset($list_select['title']) && !empty($list_select['title'])) { ?>
                <div class="flex items-center justify-between mb-7 head-weight-table cursor-pointer">
                    <div class="flex items-center gap-4">
                        <i class="icon-scan text-[18px] text-[#a4bebe]"></i>
                        <span class='text-[14px] text-[#6c8c8c] font-bold'><?= @esc_attr($list_select['title']) ?></span>
                    </div>
                    <i class="icon-close-box1 text-[18px] text-red-500 hidden 2xl:block"></i>
                </div>
            <?php } ?>
            <div class="flex flex-col gap-2 mb-5">
                <?php foreach ($list_select['items'] as $key => $item) {
                ?>
                    <div class="w-full item-symbol" data-symbol="<?= @esc_attr($item['symbol']) ?>">
                        <div class="border border-[#e8f1f1] rounded-[20px] px-6 flex items-center gap-5 2xl:rounded-xl">
                            <span class='text-[14px] text-[#6c8c8c] font-bold'><?= @esc_attr($item['name']) ?></span>
                            <input placeholder="<?= @esc_attr($item['placeholder']) ?>" value="<?= @esc_attr($item['value']) ?>" type="text" class="weight-table__field-input grow max-w-[40%] text-[18px] text-[#6c8c8c] font-bold bg-transparent py-[17px] text-left focus:outline-none mr-auto 2xl:py-2" <?= isset($item['disabled']) && $item['disabled'] ? 'disabled' : '' ?>>
                            <?php if (isset($item['next']) && !empty($item['next'])) { ?>
                                <span class='text-[13px] text-[#94b4b4] font-bold'><?= @esc_attr($item['next']) ?></span>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="bg-[#29cd8d] rounded-[20px] px-6 py-[18px] flex items-center gap-2 leading-[1] shadow-[0px_7px_20px_0px_#ccf6e3] 2xl:py-2 2xl:rounded-xl">
                <span class='text-[16px] text-[#ffffff] font-bold'>وزن</span>
                <ins class='text-[39px] text-[#ffffff] font-bold no-underline mr-auto weight-table__result-val'>0</ins>
                <span class="flex flex-col text-[10px] text-[#ffffff] leading-[1.2]">
                    <span>کـیلو</span>
                    <span>گــرم</span>
                </span>
            </div>
        </div>
    </div>
    <div class="open-calculator-action cursor-pointer bg-slate-100 w-10 h-10 rounded-[10px] hidden items-center justify-center fixed right-[15px] bottom-[130px] z-[999] 2xl:flex">
        <i class="icon-scan text-[18px] text-[#233564]"></i>
    </div>
<?php } ?>