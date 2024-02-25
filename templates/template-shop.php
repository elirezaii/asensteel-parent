<?php
$current_term = get_queried_object();
if ($current_term) {
    $faqs = get_field("faqs", "term_" . $current_term->term_id);
    if ($current_term->taxonomy == 'product_category') {
        $list_producer = get_product_producer_category($current_term->term_id);
        $term_head_name = $current_term->name;
        $pic_category = get_field("pic_small", "term_" . $current_term->term_id);
    } else {
        if ($current_term->taxonomy == 'product_category' || $current_term->taxonomy == 'product_producer') {
            $term_head_name = $current_term->name;
            $name = $current_term->name;
        } else {
            $name =  get_post_by_slug($current_term->taxonomy) . " برابر " . $current_term->name;
            $term_head_name = $name;
        }
        $list_producer[] = (object)[
            'producer_id' =>  $current_term->term_id,
            'producer_name' =>  $name,
            'term_order' =>  '1'
        ];
    }
} else {
    $list_producer[] = (object)[
        'producer_id' =>  1,
        'producer_name' =>  $_GET['s'] ? esc_attr($_GET['s']) : '',
        'term_order' =>  '1'
    ];
}
?>
<?php get_header(); ?>
<main class="container 2xl m-auto py-12">
    <div class="flex items-center gap-7 mb-10 a-xl:mb-4">
        <nav aria-label="breadcrumbs" class="rank-math-breadcrumb">
            <?php custom_display_breadcrumb() ?>
        </nav>
        <div class="flex items-center gap-1 grow justify-end a-md:hidden">
            <span class='text-[12px] text-[#9fb8b8] font-bold'>محصول شاخص</span>
            <span class='text-[15px] text-[#9fb8b8] font-bold'>256</span>
        </div>
        <div class="flex items-center gap-1 a-md:hidden">
            <span class='text-[12px] text-[#9fb8b8] font-bold'>کارخـــانــه</span>
            <span class='text-[15px] text-[#9fb8b8] font-bold'><?= @count($list_producer) ?></span>
        </div>
    </div>
    <div class="inline-flex items-center gap-6 text-white bg-[#f23248] rounded-[13px] px-6 py-4 mb-7 drop-title-tax">
        <span class='text-[13px] font-bold'>در حال مشاهده</span>
        <span class='text-[15px] font-bold'><?= @esc_attr($term_head_name) ?></span>
    </div>
    <div class="grid grid-cols-2 overflow-hidden mb-9 a-xl:mb-4 a-lg:grid-cols-1 a-lg:gap-4">
        <div class="grow">
            <span class="title-contact text-[14px] text-[#6c8c8c] font-bold flex mb-8 leading-[1] a-xl:mb-4">
                <span>کارخانه ها</span>
            </span>
            <div class="BoxSwiperProducerListTax flex items-center gap-3">
                <i class="button-prev-ProducerListTax icon-arrrow-right min-w-[29px] rounded-[10px] border border-[#e9f2f2] text-[10px] text-[#c0cfcf] cursor-pointer flex items-center justify-center h-12"></i>
                <div class="swiper swiperProducerListTax px-1 m-0 py-2 grow">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide w-max">
                            <a href="" class='item text-[13px] text-[#6c8c8c] font-bold border border-[#e9f2f2] rounded-[10px] px-6 py-3 flex a-md:px-4'>
                                فولاد یــزد
                            </a>
                        </div>
                    </div>
                </div>
                <i class="button-next-ProducerListTax icon-arrrow-left min-w-[29px] rounded-[10px] border border-[#e9f2f2] text-[10px] text-[#c0cfcf] cursor-pointer flex items-center justify-center h-12"></i>
            </div>
        </div>
        <div class="pr-12 mr-12 border-r border-[#dfeaea] a-lg:pr-0 a-lg:mr-0 a-lg:border-0">
            <span class="title-contact text-[14px] text-[#6c8c8c] font-bold flex mb-8 leading-[1] a-xl:mb-4">
                <span>محصولات</span>
            </span>
            <div class="BoxSwiperProducerListTax flex items-center gap-3">
                <i class="button-prev-CategoryListTax icon-arrrow-right min-w-[29px] rounded-[10px] border border-[#e9f2f2] text-[10px] text-[#c0cfcf] cursor-pointer flex items-center justify-center h-12"></i>
                <div class="swiper swiperCategoryListTax px-1 m-0 py-2 grow">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide w-max">
                            <a href="" class='item text-[13px] text-[#6c8c8c] font-bold border border-[#e9f2f2] rounded-[10px] px-6 py-3 flex a-md:px-4'>
                                تیرآهن
                            </a>
                        </div>
                    </div>
                </div>
                <i class="button-next-CategoryListTax icon-arrrow-left min-w-[29px] rounded-[10px] border border-[#e9f2f2] text-[10px] text-[#c0cfcf] cursor-pointer flex items-center justify-center h-12"></i>
            </div>
        </div>
    </div>
    <div class="flex items-start gap-7 a-xl:gap-3 lx:flex-col">
        <div class="min-w-[238px] max-w-[238px] sticky top-2 2xl:min-w-[0px] 2xl:fixed box-list-fillter 2xl:hidden">
            <div class="fillter-category-product overflow-y-scroll">
                <div class="head-fillter hidden">
                    <span class="box-title">
                        <div class="sidebar-close"><i class="icon-arrow-right"></i></div>
                        فیلترها
                    </span>
                </div>
                <div class="2xl:px-4">
                    <div class="item-fillter-tax rounded-[20px] bg-white border border-[#e8f1f1] mb-5 px-7 2xl:border-0 2xl:px-2 2xl:border-b 2xl:border-[#e0e0e0] 2xl:rounded-[0px] 2xl:mb-0 ">
                        <div class="widget-title flex items-center justify-between cursor-pointer py-8 border-b border-[#eaf3f3] 2xl:py-5 2xl:border-0">
                            <span class='text-[13px] text-[#6c8c8c] font-bold'> کارخانه ها</span>
                            <i class="arrow-fillter icon-arrow-btn text-[#9cb5b5] text-[6px] transition-3s"></i>
                        </div>
                        <ul class="list-filter-item mb-7 mt-8 max-h-[195px] overflow-y-scroll hidden producer-fillter">
                            <?php foreach ($list_producer as $key => $value) { ?>
                                <li>
                                    <input name="brand_filter" type="radio" id="producer_<?= @$value->producer_id ?>" class="hidden" value="<?= @$value->producer_id ?>">
                                    <label for="producer_<?= @$value->producer_id ?>" class="item line-clamp-1 flex items-center">
                                        <span class="line-clamp-1 text-[12px] text-[#6c8c8c]"><?= @$value->producer_name ?></span>
                                    </label>
                                </li>
                            <?php }  ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="pt-5 hidden">
                <div class="flex items-center gap-4 mb-7">
                    <i class="icon-scan text-[18px] text-[#a4bebe]"></i>
                    <span class='text-[13px] text-[#6c8c8c] font-bold'>محاسبه وزن میلگرد آجدار</span>
                </div>
                <div class="flex flex-col gap-2 mb-5">
                    <div class="w-full">
                        <div class="border border-[#e8f1f1] rounded-[20px] px-6 flex items-center gap-5">
                            <span class='text-[13px] text-[#6c8c8c] font-bold'>قطر</span>
                            <input type="text" class="grow max-w-[40%] text-[18px] text-[#6c8c8c] font-bold bg-transparent py-[17px] text-left focus:outline-none mr-auto">
                            <span class='text-[12px] text-[#94b4b4] font-bold'>میلی متر</span>
                        </div>
                    </div>
                    <div class="w-full">
                        <div class="border border-[#e8f1f1] rounded-[20px] px-6 flex items-center gap-5">
                            <span class='text-[13px] text-[#6c8c8c] font-bold'>طــول</span>
                            <input type="text" class="grow max-w-[40%] text-[18px] text-[#6c8c8c] font-bold bg-transparent py-[17px] text-left focus:outline-none mr-auto">
                            <span class='text-[12px] text-[#94b4b4] font-bold'>میلی متر</span>
                        </div>
                    </div>
                    <div class="w-full">
                        <div class="border border-[#e8f1f1] rounded-[20px] px-6 flex items-center gap-5">
                            <span class='text-[13px] text-[#6c8c8c] font-bold'>تعداد</span>
                            <input type="text" class="grow max-w-[40%] text-[18px] text-[#6c8c8c] font-bold bg-transparent py-[17px] text-left focus:outline-none mr-auto">
                        </div>
                    </div>
                </div>
                <div class="bg-[#29cd8d] rounded-[20px] px-6 py-[18px] flex items-center gap-2 leading-[1] shadow-[0px_7px_20px_0px_#ccf6e3]">
                    <span class='text-[16px] text-[#ffffff] font-bold'>وزن</span>
                    <ins class='text-[39px] text-[#ffffff] font-bold no-underline mr-auto'>4,78</ins>
                    <span class="flex flex-col text-[10px] text-[#ffffff] leading-[1.2]">
                        <span>کـیلو</span>
                        <span>گــرم</span>
                    </span>
                </div>
            </div>
        </div>
        <div class="grow overflow-hidden lx:w-full">
            <div class="AllListPriceCatLevel" data-categoryid="<?= $current_term->term_id ?>">
                <?php foreach ($list_producer as $key => $item_producer) { ?>
                    <div class="ItemTableCatLevel drop-shadow-item-table-archive border border-[#e8f1f1] rounded-[20px] pb-4 mb-8" data-name="<?= @$item_producer->producer_name ?>" data-producerid="<?= @$item_producer->producer_id ?>">
                        <?php get_template_part('template-parts/cards/card', 'table', array(
                            'current_term'     => $current_term,
                            'item_producer'    =>    $item_producer
                        )) ?>
                    </div>
                <?php } ?>
            </div>
            <?php if ($current_term->description !== '') { ?>
                <div class="bg-white rounded-[20px] p-12 mb-5 box-des-footer-js border border-[#e8f1f1] a-xl:p-6">
                    <span class="text-[14px] text-[#84a2a2] mb-11 font-bold flex items-center gap-7 tab:mb-4">
                        <?= @wp_get_attachment_image($pic_category, 'full', false, ['class' => 'w-7 h-7 object-contain ']) ?>
                        <?= single_term_title() ?>
                    </span>

                    <div class="text-[12px] text-[#84a2a2] leading-[2] mb-11 des-js overflow-hidden transition-3s content-post landing-content" data-height="400">
                        <?= tag_description() ?>
                    </div>
                    <span class="text-[11px] text-[#84a2a2] cursor-pointer flex items-center gap-4 show-more-js ">
                        <i class="icon-arrow-btn1 text-[8px] text-[#ffffff] bg-[#bed6d6] w-4 h-4 rounded-[6px] flex items-center justify-center"></i>
                        <span>مشاهده بیشتر</span>
                    </span>
                </div>
            <?php } ?>
        </div>
        <div class="min-w-[331px] max-w-[331px] sticky top-2 lx:max-w-full lx:min-w-full">
            <div class="swiper SwiperListExpertSidebar">
                <div class="swiper-wrapper p-[2px]">
                    <div class="swiper-slide w-max">
                        <div class="border border-[#e8f1f1] rounded-[22px] px-6 py-9 flex items-stretch justify-between gap-5">
                            <div class="flex flex-col items-start">
                                <span class="text-[16px] text-[#6f9292] font-bold mb-1 line-clamp-1">فاطمه
                                    خداپرست</span>
                                <ul class="flex items-center gap-2">
                                    <li>
                                        <a href="" class="text-[12px] text-[#839f9f] font-bold">میلگرد</a>
                                    </li>
                                    <li>
                                        <a href="" class="text-[12px] text-[#839f9f] font-bold">تیرآهن</a>
                                    </li>
                                </ul>
                                <a href="tel:02155205" class="text-[22px] text-[#6f9292] font-bold mt-auto">02155205</a>
                                <a href="tel:02155205" class="text-[17px] text-[#ffffff] font-bold bg-[#29cd8d] rounded-md flex items-center justify-between px-1 min-w-[83px] leading-[1] pt-[3px] pb-[2px] shadow-[0px_11px_11px_-9px_#29cd8d]">
                                    <span class="text-[11px]">داخلی</span>
                                    <span>610</span>
                                </a>
                            </div>
                            <div class="min-w-[100px] max-w-[100px] max-h-[120px]">
                                <img src="../assets/img/expert (3).jpg" alt="" class="mix-blend-darken object-contain h-full">
                            </div>
                            <div class="flex flex-col gap-3">
                                <a href="" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-10 transition-3s text-[#bed8d8] hover:text-[#233564]"><i class="icon-call1 text-[15px]"></i></a>
                                <a href="" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-7 transition-3s text-[#bed8d8] hover:text-[#28ce8e]"><i class="icon-whatsapp1 text-[15px]"></i></a>
                                <a href="" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-7 transition-3s text-[#bed8d8] hover:text-[#23c6cf]"><i class="icon-telegram1 text-[15px]"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php get_footer(); ?>