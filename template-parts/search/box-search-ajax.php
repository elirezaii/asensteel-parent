<?php
$pic_search = get_field("pic_search", 'option');
$title_vip_search = get_field("title_vip_search", 'option');
$list_vip_search = get_field("list_vip_search", 'option');
?>
<div class="box-search-ajax-main absolute right-0 top-full z-50 translate-y-[10px] min-w-[430px] max-w-[430px] hidden ml:flex">
    <div class="box-search p-1 rounded-[10px] w-full">
        <div class="px-6 ml:px-0">
            <div class="ml:hidden">
                <div class="flex items-center justify-between py-7 close-box-search cursor-pointer ml:py-3">
                    <span class='text-[14px] text-[#233564] font-bold'><?= $search ? @esc_attr($search) : "بستن" ?></span>
                    <i class='icon-close text-[12px] text-[#233564]'></i>
                </div>
                <?php if (isset($list_vip_search) && !empty($list_vip_search)) { ?>
                    <div class="flex items-center gap-3 mb-6">
                        <span class="text-[13px] text-[#233564] font-bold flex items-center gap-5 whitespace-nowrap">
                            <div class="hot-box">
                                <i class="icon-shot text-[17px] text-white"></i>
                            </div>
                            <?php if (isset($title_vip_search) && !empty($title_vip_search)) { ?>
                                <span class="ml:hidden"><?= @esc_attr($title_vip_search) ?></span>
                            <?php } ?>
                        </span>
                        <div class="swiper SwiperHashtagSearch py-1 mr-0">
                            <div class="swiper-wrapper" aria-live="polite">
                                <?php foreach ($list_vip_search as $key => $value) { ?>
                                    <div class="swiper-slide w-max">
                                        <span class="bg-[#f4f8f8] text-[13px] text-[#233564] font-bold rounded-[10px] px-3 py-1 flex items-center gap-2 cursor-pointer">
                                            <?= @$value['text'] ?>
                                        </span>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="box-search-append">

            </div>
        </div>
        <?= @wp_get_attachment_image($pic_search, 'full', false, ['class' => 'max-h-[125px] rounded-[10px] w-full object-cover']) ?>
    </div>
</div>