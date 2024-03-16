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
$list_producer_swiper = get_info_shop_page($current_term->term_id, 'list_producer', 'list_producer_default_shop');
$list_category_swiper = get_info_shop_page($current_term->term_id, 'list_category', 'list_category_default_shop');
$list_experts_swiper = get_info_shop_page($current_term->term_id, 'list_experts', 'list_experts_default_shop');
?>
<?php get_header(); ?>
<?php get_template_part('template-parts/poupup-add-product'); ?>
<main class="container 2xl m-auto py-12 a-md:py-8 a-md:pt-6">
    <div class="flex items-center gap-7 mb-10 a-xl:mb-4">
        <nav aria-label="breadcrumbs" class="rank-math-breadcrumb">
            <?php custom_display_breadcrumb() ?>
        </nav>
        <!-- <div class="flex items-center gap-1 a-md:hidden">
            <span class='text-[12px] text-[#9fb8b8] font-bold'>محصول شاخص</span>
            <span class='text-[15px] text-[#9fb8b8] font-bold'>0</span>
        </div> -->
        <div class="flex items-center gap-1 a-md:hidden grow justify-end">
            <span class='text-[12px] text-[#9fb8b8] font-bold'>کارخـــانــه</span>
            <span class='text-[15px] text-[#9fb8b8] font-bold'><?= @count($list_producer) ?></span>
        </div>
    </div>
    <div class="inline-flex items-center gap-6 text-white bg-[#f23248] rounded-[13px] px-6 py-4 mb-7 drop-title-tax">
        <span class='text-[13px] font-bold'>در حال مشاهده</span>
        <span class='text-[15px] font-bold'><?= @esc_attr($term_head_name) ?></span>
    </div>
    <?php if (!empty($list_category_swiper) || !empty($list_producer_swiper)) {
        $title_list_category_default_shop = get_field("title_list_category_default_shop", 'option');
    ?>
        <div class="grid grid-cols-2 overflow-hidden mb-9 a-xl:mb-4 a-lg:grid-cols-1 a-lg:gap-4">
            <?php if (isset($list_category_swiper) && !empty($list_category_swiper)) { ?>
                <div class="grow">
                    <?php if (isset($title_list_category_default_shop) && !empty($title_list_category_default_shop)) { ?>
                        <span class="title-contact text-[14px] text-[#6c8c8c] font-bold flex mb-8 leading-[1] a-xl:mb-4">
                            <span><?= @esc_attr($title_list_category_default_shop) ?></span>
                        </span>
                    <?php } ?>
                    <div class="BoxSwiperProducerListTax flex items-center gap-3">
                        <i class="button-prev-ProducerListTax icon-arrrow-right min-w-[29px] rounded-[10px] border border-[#e9f2f2] text-[10px] text-[#c0cfcf] cursor-pointer flex items-center justify-center h-12"></i>
                        <div class="swiper swiperProducerListTax px-1 m-0 py-2 grow">
                            <div class="swiper-wrapper">
                                <?php foreach ($list_category_swiper as $item) {
                                ?>
                                    <div class="swiper-slide w-max">
                                        <a href="<?= !empty($item['link']['url']) ? @esc_attr($item['link']['url']) : "#" ?>" target="<?= !empty($item['link']['target']) ? @esc_attr($item['link']['target']) : "" ?>" class='item text-[13px] text-[#6c8c8c] font-bold border border-[#e9f2f2] rounded-[10px] px-6 py-3 flex a-md:px-4'>
                                            <?= !empty($item['link']['title']) ? @esc_attr($item['link']['title']) : "" ?>
                                        </a>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <i class="button-next-ProducerListTax icon-arrrow-left min-w-[29px] rounded-[10px] border border-[#e9f2f2] text-[10px] text-[#c0cfcf] cursor-pointer flex items-center justify-center h-12"></i>
                    </div>
                </div>
            <?php } ?>
            <?php if (isset($list_producer_swiper) && !empty($list_producer_swiper)) { ?>
                <div class="a-lg:pr-0 a-lg:mr-0 a-lg:border-0 <?= !empty($list_category_swiper) ? 'pr-12 mr-12 border-r border-[#dfeaea]' : '' ?>">
                    <?php if (isset($title_list_category_default_shop) && !empty($title_list_category_default_shop)) {
                        $title_list_producer_default_shop = get_field("title_list_producer_default_shop", 'option');
                    ?>
                        <span class="title-contact text-[14px] text-[#6c8c8c] font-bold flex mb-8 leading-[1] a-xl:mb-4">
                            <span><?= @esc_attr($title_list_producer_default_shop) ?></span>
                        </span>
                    <?php } ?>
                    <div class="BoxSwiperProducerListTax flex items-center gap-3">
                        <i class="button-prev-CategoryListTax icon-arrrow-right min-w-[29px] rounded-[10px] border border-[#e9f2f2] text-[10px] text-[#c0cfcf] cursor-pointer flex items-center justify-center h-12"></i>
                        <div class="swiper swiperCategoryListTax px-1 m-0 py-2 grow">
                            <div class="swiper-wrapper">
                                <?php foreach ($list_producer_swiper as $key => $item) {
                                ?>
                                    <div class="swiper-slide w-max">
                                        <a href="<?= !empty($item['link']['url']) ? @esc_attr($item['link']['url']) : "#" ?>" target="<?= !empty($item['link']['target']) ? @esc_attr($item['link']['target']) : "" ?>" class='item text-[13px] text-[#6c8c8c] font-bold border border-[#e9f2f2] rounded-[10px] px-6 py-3 flex a-md:px-4'>
                                            <?= !empty($item['link']['title']) ? @esc_attr($item['link']['title']) : "" ?>
                                        </a>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <i class="button-next-CategoryListTax icon-arrrow-left min-w-[29px] rounded-[10px] border border-[#e9f2f2] text-[10px] text-[#c0cfcf] cursor-pointer flex items-center justify-center h-12"></i>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
    <div class="flex items-start gap-7 a-xl:gap-3 lx:flex-col">
        <div class="box-fillter-sidebar min-w-[238px] max-w-[238px] sticky top-2 2xl:min-w-[0px] 2xl:z-[99999]">
            <label class="switch-button-wrap flex items-center justify-between mb-4 2xl:hidden" for="ShowPriceTax">
                <span class='text-[13px] text-[#6c8c8c] font-bold'>نمایش قیمت با ارزش افزوده</span>
                <div class="button-s ">
                    <span class="circle"></span>
                </div>
                <input type="checkbox" name="ShowPriceTax" id="ShowPriceTax">
            </label>
            <div class="box-list-fillter">
                <div class="fillter-category-product">
                    <div class="head-fillter cursor-pointer hidden close-fillter-box-shop">
                        <span class="box-title">
                            فیلترها
                        </span>
                        <i class="icon-close-box1"></i>
                    </div>
                </div>
                <div class="list-scroll 2xl:overflow-scroll 2xl:h-[90%]">
                    <div class="item-fillter-tax rounded-[20px] bg-white border border-[#e8f1f1] mb-4 px-7 2xl:border-0 2xl:px-2 2xl:border-b 2xl:border-[#e0e0e0] 2xl:rounded-[0px] 2xl:mb-0">
                        <div class="widget-title flex items-center justify-between cursor-pointer py-4 border-b border-[#eaf3f3] 2xl:py-5 2xl:border-0">
                            <span class='text-[13px] text-[#6c8c8c] font-bold'> کارخانه ها</span>
                            <i class="arrow-fillter icon-arrow-btn text-[#9cb5b5] text-[6px] transition-3s"></i>
                        </div>
                        <ul class="list-filter-item mb-7 mt-8 max-h-[195px] overflow-y-scroll hidden producer-fillter">
                            <li>
                                <input name="brand_filter" type="radio" id="producer_0" class="hidden" value="0">
                                <label for="producer_0" class="item line-clamp-1 flex items-center">
                                    <span class="line-clamp-1 text-[12px] text-[#6c8c8c]">همه</span>
                                </label>
                            </li>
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
            <?php get_template_part("template-parts/calculator", null, [
                'current_term' => $current_term,
            ]) ?>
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
            <?php if (isset($list_experts_swiper) && !empty($list_experts_swiper)) { ?>
                <div class="swiper SwiperListExpertSidebar">
                    <div class="swiper-wrapper p-[4px]">
                        <?php foreach ($list_experts_swiper as $key => $value) {
                            $user = get_userdata($value);
                            $internal_number = get_field('internal_number', 'user_' . $value);
                            $phone_number = get_field('phone_number', 'user_' . $value);
                            $button_call_number = get_field('button_call_number', 'user_' . $value);
                            $first_communication = get_field('first_communication', 'user_' . $value);
                            $two_communication = get_field('two_communication', 'user_' . $value);
                            $pic = get_field('pic', 'user_' . $value);
                            $categories = get_field('categories', 'user_' . $value);
                            $expert_post_type = get_field('expert_post_type', 'user_' . $value);
                        ?>
                            <div class="swiper-slide w-full a-xl:w-max">
                                <div class="border border-[#e8f1f1] rounded-[22px] px-4 py-9 flex items-stretch justify-between gap-5">
                                    <div class="flex flex-col items-start">
                                        <a href="<?= $expert_post_type ? get_the_permalink($expert_post_type) : "#" ?>" class="text-[16px] text-[#6f9292] font-bold mb-1 line-clamp-1">
                                            <?= @esc_attr($user->display_name) ?>
                                        </a>
                                        <?php if (isset($categories) && !empty($categories)) { ?>
                                            <ul class="flex items-center gap-2">
                                                <?php foreach ($categories as $key => $item) {
                                                    $term = get_term($item);
                                                    if ($term->name && $key < 1) {
                                                ?>
                                                        <li>
                                                            <a href="<?= get_term_link($item) ?>" class='text-[12px] text-[#839f9f] font-bold line-clamp-1'><?= @esc_attr($term->name); ?></a>
                                                        </li>
                                                <?php }
                                                } ?>
                                            </ul>
                                        <?php } ?>
                                        <a href="<?= @esc_attr($phone_number['url']) ?>" rel="nofollow" class='text-[19px] text-[#6f9292] font-bold mt-auto'>
                                            <?= @title_generator($phone_number['title']) ?>
                                        </a>
                                        <a href="<?= @esc_attr($internal_number['url']) ?>" rel="nofollow" class='text-[17px] text-[#ffffff] font-bold bg-[#29cd8d] rounded-md flex items-center justify-between px-1 min-w-[83px] leading-[1] pt-[3px] pb-[2px] shadow-[0px_11px_11px_-9px_#29cd8d]'>
                                            <span class='text-[11px]'>داخلی</span>
                                            <span><?= @esc_attr($internal_number['title']) ?></span>
                                        </a>
                                    </div>
                                    <?php if (isset($pic) && !empty($pic)) { ?>
                                        <div class="min-w-[100px] max-w-[100px] max-h-[120px]">
                                            <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'mix-blend-darken object-contain h-full']) ?>
                                        </div>
                                    <?php } ?>

                                    <div class="flex flex-col gap-3">
                                        <a href="<?= @esc_attr($button_call_number['url']) ?>" rel="nofollow" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-10 transition-3s text-[#bed8d8] hover:text-[#233564]"><i class="icon-call1 text-[15px]"></i></a>
                                        <a href="<?= @esc_attr($two_communication['url']) ?>" rel="nofollow" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-7 transition-3s text-[#bed8d8] hover:text-[#28ce8e]"><i class="icon-whatsapp1 text-[15px]"></i></a>
                                        <a href="<?= @esc_attr($first_communication['url']) ?>" rel="nofollow" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-7 transition-3s text-[#bed8d8] hover:text-[#23c6cf]"><i class="icon-telegram1 text-[15px]"></i></a>

                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="mobile-filter cursor-pointer bg-slate-100 w-10 h-10 rounded-full hidden items-center justify-center fixed right-[15px] bottom-[85px] z-[999] 2xl:flex">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1.5 2.64286C1.5 3.01057 1.5 4.70931 1.5 5.87377C1.5 6.57346 1.86565 7.22137 2.46419 7.58375L4.90316 9.06035C5.42264 9.37486 5.77109 9.90835 5.85028 10.5104L6.22751 13.3786C6.30587 13.9744 6.88821 14.367 7.46988 14.2162L9.26154 13.7518C9.67371 13.645 9.97303 13.2889 10.0074 12.8645L10.1925 10.5776C10.2443 9.93727 10.6006 9.3608 11.1501 9.02808L13.5358 7.58375C14.1344 7.22137 14.5 6.57329 14.5 5.8736C14.5 4.83391 14.5 3.34771 14.5 2.64286M1.5 2.64286C1.5 3.7888 5 4.5 8 4.5C11 4.5 14.5 3.21737 14.5 2.64286M1.5 2.64286C1.5 2.07143 3.86364 1 8 1C12.143 1 14.5 2.07143 14.5 2.64286" stroke="#233564" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M7.9668 3.78571C3.85099 3.78572 1.5 3.78573 1.5 2.64286C1.5 2.07143 3.86364 1.5 8 1.5C12.143 1.5 14.5 2.07143 14.5 2.64286C14.5 3.21737 12.1364 3.78571 8 3.78571H7.9668Z" fill="#233564" stroke="#233564" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </div>
</main>
<?php get_footer(); ?>