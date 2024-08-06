<?php
$advantages = get_field("advantages");
$disadvantages = get_field("disadvantages");
$description_expert = get_field("description_expert");
$rate_expert = get_field("rate_expert") ?? 5;
?>
<?php if (!empty($advantages) || !empty($disadvantages) || !empty($description_expert)) { ?>
    <div class="shadow-box-tab-single rounded-[15px] border border-[#e7f2f2] px-20 py-20 flex items-start gap-12 lx:px-8 lx:py-10 lx:gap-6 ml:flex-col tab:px-4 tab:py-4">
        <div class="min-w-[440px] max-w-[440px] ml:min-w-full ml:max-w-full">
            <?php if (isset($advantages) && !empty($advantages)) { ?>
                <div class="mb-14 ml:mb-6">
                    <span class="title-contact text-[16px] text-[#4e6b6b] font-bold flex mb-9 leading-[1] ml:mb-4">
                        <span>مزایـا</span>
                    </span>
                    <ul class="list-success-single flex flex-col gap-3">
                        <?php foreach ($advantages as $key => $value) { ?>
                            <li class='text-[14px] text-[#6e8e8e] font-bold'>
                                <i class="icon-tik text-[8px] text-[#29cd8d] ml-4"></i>
                                <span><?= @esc_attr($value['item']) ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
            <?php if (isset($disadvantages) && !empty($disadvantages)) { ?>
                <span class="title-contact text-[16px] text-[#4e6b6b] font-bold flex mb-9 leading-[1]  ml:mb-4">
                    <span>معایب</span>
                </span>
                <ul class="list-success-single flex flex-col gap-3">
                    <?php foreach ($advantages as $key => $value) { ?>
                        <li class='text-[14px] text-[#6e8e8e] font-bold'>
                            <i class="icon-close text-[8px] text-[#e73636] ml-4"></i>
                            <span>
                                <?= @esc_attr($value['item']) ?>
                            </span>
                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>
        <div class="grow">
            <div class="flex items-center justify-between mb-7 tab:flex-col tab:gap-3 tab:mb-4">
                <span class='text-[15px] text-[#4e6b6b] font-bold tab:text-[14px]'>امتیاز کارشناسان آسن استیل</span>
                <div class="flex items-center gap-2 box-rating-comment">
                    <div class="rating-comment clicked">
                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                            <span class="item star-comment-icon <?= $i <= $rate_expert ? 'click-color-change' : '' ?>"></span>
                        <?php } ?>
                    </div>
                    <div class="flex items-center text-[14px] text-[#cfd4e3]">
                        <ins class="text-[16px] text-[#233564] font-bold leading-[1]">5</ins>
                        /
                        <ins class="text-[30px] text-[#233564] font-bold leading-[1] tab:text-[24px]"><?= @esc_attr($rate_expert) ?></ins>
                        <i class="icon-menu2 text-[14px] text-[#ff6600] mr-3"></i>
                    </div>
                </div>
            </div>
            <div class='text-[14px] text-[#6e8e8e] font-bold leading-[2.2] text-justify tab:leading-[2]'>
                <?= @esc_attr($description_expert) ?>
            </div>
        </div>
    </div>
<?php } ?>