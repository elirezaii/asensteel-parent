<?php
$title = get_sub_field("title");
$des = get_sub_field("des");
$link = get_sub_field("link");
$cats = get_sub_field("cats");
?>

<section class="section-base section-category-product">
    <div class="flex items-center gap-x-8 gap-y-3 mb-8 ml:flex-wrap a-md:mb-4">
        <?php if (isset($title) && !empty($title)) { ?>
            <div class="flex items-center gap-5 a-md:gap-3">
                <i class="icon-folder text-[17px] text-[#233564]"></i>
                <span class='text-[18px] text-[#233564] font-bold a-md:text-[15px] tab:text-[14px]'><?= @esc_attr($title) ?></span>
            </div>
        <?php } ?>
        <?php if (isset($des) && !empty($des)) { ?>
            <p class='text-[13px] text-[#839f9f] font-bold ml:order-3 ml:w-full'>
                <?= @esc_attr($des) ?>
            </p>
        <?php } ?>
        <?php if (!empty($link['title']) && !empty($link['url'])) { ?>
            <a href="<?= @esc_attr($link['url']) ?>" target="<?= @esc_attr($link['target']) ?>" class='text-[14px] text-[#233564] font-bold flex items-center gap-4 mr-auto ml:order-2'>
                <?= @esc_attr($link['title']) ?>
                <svg width="26" height="15">
                    <use xlink:href="#arrow-ic"></use>
                </svg>
            </a>
        <?php } ?>
    </div>
    <?php if (isset($cats) && !empty($cats)) { ?>
        <div class="list-category-home grid grid-cols-8 gap-7 a-sxl:gap-2 a-xl:grid-cols-4 a-xl:gap-7 a-md:gap-3 a-md:grid-cols-3">
            <?php foreach ($cats as $key => $value) { ?>
                <a href="<?= @esc_attr($value['link']['url']) ?>" target="<?= @esc_attr($value['link']['target']) ?>" class="item rounded-3xl flex flex-col items-center justify-center gap-6 min-h-[170px] a-md:min-h-[120px]">
                    <?= @wp_get_attachment_image($value['pic'], 'full', false, ['class' => 'w-10 h-10 object-contain mix-blend-darken not-lazy-load-vip']) ?>
                    <span class='text-[21px] text-[#233564] font-bold a-md:text-[18px]'><?= @esc_attr($value['link']['title']) ?></span>
                </a>
            <?php } ?>
        </div>
    <?php } ?>
</section>