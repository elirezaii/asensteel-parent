<?php
$title = get_sub_field("title");
$link = get_sub_field("link");
$tabs = get_sub_field("tabs");
?>
<?php if (isset($tabs) && !empty($tabs)) { ?>
    <section class="section-base section-producers" data-tabindex="producer-tab">
        <div class="flex items-center mb-7 a-md:flex-wrap a-md:gap-4 a-md:mb-3">
            <?php if (isset($title) && !empty($title)) { ?>
                <span class="flex items-center gap-5 a-md:gap-3">
                    <i class="icon-heart text-[#233564] text-[16px]"></i>
                    <span class="text-[15px] text-[#233564] font-bold tab:text-[14px]"><?= @esc_attr($title) ?></span>
                </span>
            <?php } ?>
            <div class="border-r border-[#dbeded] pr-4 mr-7 a-md:w-full a-md:pr-0 a-md:mr-0 a-md:border-0 a-md:order-3">
                <div class="select-vip home">
                    <div class="select-onclick hidden flex items-center justify-between text-[13px] px-5 py-5 border rounded-lg">
                        <span class="text text-[13px] text-[#6c8c8c] font-bold"></span>
                        <i class="icon-arrow-btn text-[7px] text-[#233564]"></i>
                    </div>
                    <ul class="tab-title tab-title-select home flex items-center">
                        <?php foreach ($tabs as $key => $value) { ?>
                            <li class='item tab item-css text-[13px] text-[#233564] font-bold px-4 cursor-pointer <?= $key == 0 ? 'active' : '' ?>' data-tab="producer_<?= @$key ?>" data-parent="producer-tab">
                                <?= @esc_attr($value['title_tab']) ?>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
            <?php if (!empty($link['url']) && !empty($link['title'])) { ?>
                <a href="<?= @esc_attr($link['url']) ?>" target="<?= @esc_attr($link['target']) ?>" class='text-[13px] text-[#233564] font-bold flex items-center gap-5 mr-auto a-md:order-2'>
                    <span><?= @esc_attr($link['title']) ?></span>
                    <svg width="26" height="15">
                        <use xlink:href="#arrow-ic"></use>
                    </svg>
                </a>
            <?php } ?>
        </div>
        <div class="tab-content">
            <?php foreach ($tabs as $key => $value) { ?>
                <div class="items-tab-content hidden <?= $key == 0 ? 'active' : '' ?>" data-tabc="producer_<?= @$key ?>" data-parent="producer-tab">
                    <div class="swiper SwiperProducerHome py-4">
                        <div class="swiper-wrapper">
                            <?php foreach ($value['list'] as $key => $item) { ?>
                                <div class="swiper-slide w-[280px] a-mob:w-full">
                                    <div class="item-producer-index px-7 py-7 rounded-[22px]">
                                        <?= @wp_get_attachment_image($item['pic'], 'full', false, ['class' => 'w-28 h-28 object-contain mix-blend-darken m-auto mb-10']) ?>
                                        <div class="flex items-center justify-between">
                                            <span class='text-[15px] text-[#233564] font-bold line-clamp-1'><?= @esc_attr($item['title']) ?></span>
                                            <?php if (isset($item['link']['url']) && !empty($item['link']['url'])) { ?>
                                                <a href="<?= @esc_attr($item['link']['url']) ?>" target="<?= @esc_attr($item['link']['target']) ?>" class='text-[12px] text-[#233564] font-bold flex items-center gap-2 whitespace-nowrap'>
                                                    کل محصولات
                                                    <svg width="26" height="15">
                                                        <use xlink:href="#arrow-ic"></use>
                                                    </svg>
                                                </a>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
<?php } ?>