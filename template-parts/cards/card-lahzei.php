<?php
$get_price_change_info = get_price_change_info($item->product_id, $item->id);
$title_custom = get_field("title_custom", $product_id);
if (empty($title_custom)) {
    $title_custom = get_the_title($item->product_id);
}
?>
<?php if ($prev_time != date('Y.m.d', strtotime($item->created_at))) {
    $prev_time = date('Y.m.d', strtotime($item->created_at));
?>
    <li class="li-title-time-lahzei" data-time="<?= @$item->created_at ?>">
        <span class="title-time-lahzei flex mb-6 leading-[1] tab:mb-3">
            <div class="inline-flex items-center gap-[6px] text-[#a2bdbd] bg-[#f1f8f8] z-20 relative px-3 py-[6px]">
                <span class="text-[17px] ml:text-[15px]"><?= @get_persian_post_date('d', $item->created_at) ?></span>
                <span class="text-[14px] ml:text-[13px]"><?= @get_persian_post_date('F', $item->created_at) ?></span>
                <span class="text-[15px] ml:text-[14px]"><?= @get_persian_post_date('Y', $item->created_at) ?></span>
            </div>
        </span>
    </li>
<?php } ?>
<?php if ($title_custom) { ?>
    <li class="flex items-center gap-12 bg-[#f9fcfc] rounded-2xl border border-[#e7f2f2] px-8 py-5 ml:grid ml:grid-cols-3 ml:gap-1 tab:flex tab:flex-col tab:items-stretch tab:px-5 tab:py-3 item-navasan  <?= @$get_price_change_info->price_change ?>">
        <a href="<?php the_permalink($item->product_id) ?>" class="line-clamp-1 text-[15px] text-[#233564] min-w-[140px] flex items-center gap-2 whitespace-nowrap ml:col-span-3 tab:mb-2">
            <?= @title_generator($title_custom, 'text-[16px] text-[#fff] font-bold bg-[#f23248] rounded-md px-[8px] inline-block pt-[4px] pb-[2px] leading-[0.7]') ?>
        </a>
        <div class="mr-auto ml:m-0 tab:flex tab:justify-between tab:items-center">
            <span class='text-[12px] text-[#9ab2b2] font-bold'>تاریخ بروزرسانی</span>
            <div class='text-[13px] text-[#6b8787] font-bold flex items-center gap-4'>
                <span><?= @get_persian_post_date('H:i', $get_price_change_info->latest_date) ?></span>
                <span><?= @get_persian_post_date('Y.m.d', $get_price_change_info->latest_date) ?></span>
            </div>
        </div>
        <div class="tab:flex tab:justify-between tab:items-center">
            <span class='text-[12px] text-[#9ab2b2] font-bold'>میزان نوسان</span>
            <div class="flex items-center justify-center gap-3 ml:justify-start">
                <div class="flex items-center gap-[2px] color">
                    <i class="icon-arrow-top-s text-[6px]"></i>
                    <span class="text-[17px]"><?= @$get_price_change_info->percentage_change ?></span>
                    <span class="text-[10px]">%</span>
                </div>
                <div class="flex items-center gap-1 price_difference color">
                    <span class="text-[17px]"><?= @$get_price_change_info->price_difference ?></span>
                    <span class="text-[11px]">تـــومـان</span>
                </div>
            </div>
        </div>
        <div class="tab:flex tab:justify-between tab:items-center tab:leading-[1]">
            <span class='text-[12px] text-[#9ab2b2] font-bold'>قیمت کنونی</span>
            <div class='flex items-center gap-1'>
                <span class='text-[19px] text-[#233564] font-bold'><?= @number_format($get_price_change_info->latest_price) ?></span>
                <span class='text-[11px] text-[#233564] font-bold'>تومان</span>
            </div>
        </div>
    </li>
<?php } ?>