<?php
$title = get_sub_field("title");
$link = get_sub_field("link");
$list = get_sub_field("list_tab");
?>
<section class="section-base section-experts" data-tabindex="product-tab">
    <div class="flex items-center mb-7 a-md:flex-wrap a-md:gap-4 a-md:mb-3">
        <?php if (isset($title) && !empty($title)) { ?>
            <span class="flex items-center gap-5 a-md:gap-3">
                <i class="icon-chart1 text-[#0b1838] text-[16px]"></i>
                <span class="text-[15px] text-[#233564] font-bold tab:text-[14px]">
                    <?= @esc_attr($title) ?>
                </span>
            </span>
        <?php } ?>
        <div class="border-r border-[#dbeded] pr-4 mr-7 a-md:w-full a-md:pr-0 a-md:mr-0 a-md:border-0 a-md:order-3">
            <div class="select-vip home">
                <div class="select-onclick hidden flex items-center justify-between text-[13px] px-5 py-5 border rounded-lg">
                    <span class="text text-[13px] text-[#6c8c8c] font-bold"></span>
                    <i class="icon-arrow-btn text-[7px] text-[#233564]"></i>
                </div>
                <ul class="tab-title tab-title-select home flex items-center">
                    <?php foreach ($list as $key => $value) { ?>
                        <li data-tab="product_tab_<?= @esc_attr($key) ?>" data-parent="product-tab" class="tab-o <?= $key == 0 ? "active" : '' ?> item tab item-css text-[13px] text-[#233564] font-bold px-4 cursor-pointer">
                            <?= @esc_attr($value['tab']) ?>
                        </li>
                    <?php $i++;
                    } ?>
                </ul>
            </div>
        </div>
        <?php if (!empty($link['url']) && !empty($link['title'])) { ?>
            <a href="<?= @esc_attr($link['url']) ?>" target="<?= @esc_attr($link['target']) ?>" class='text-[13px] text-[#233564] font-bold flex items-center gap-5 mr-auto a-lg:order-2'>
                <span><?= @esc_attr($link['title']) ?></span>
                <svg width="26" height="15">
                    <use xlink:href="#arrow-ic"></use>
                </svg>
            </a>
        <?php } ?>
    </div>
    <div class="tab-content">
        <?php foreach ($list as $key => $value) {
            $args = array(
                'post_type'      => 'product',
                'posts_per_page' => -1,
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'post__in' => $value['list_product']
            );
            $query_post = new WP_Query($args);
            if ($query_post->have_posts()) {
        ?>

                <div class="items-tab-content hidden <?= $key == 0 ? "active" : '' ?>" data-tabc="product_tab_<?= @esc_attr($key) ?>" data-parent="product-tab">
                    <div class="swiper SwiperProducerHome py-4">
                        <div class="swiper-wrapper">
                            <?php
                            while ($query_post->have_posts()) {
                                $query_post->the_post();

                                $get_price_change_info = get_price_change_info(get_the_ID());
                                $title_custom = get_field("title_custom", get_the_ID());
                                if (empty($title_custom)) {
                                    $title_custom = get_the_title(get_the_ID());
                                }
                                $term_first = get_first_taxonomy_term(get_the_ID(), 'product_category');
                                $pic = get_info_shop_page($term_first->term_id, 'pic_special', '');
                            ?>
                                <div class="swiper-slide w-max">
                                    <div class="item-most-product-single-tab flex flex-col gap-4 rounded-[22px] px-8 pt-11 pb-9 min-w-[350px] max-w-[350px] a-md:min-w-[300px] a-md:px-4 a-md:py-4 tab:max-w-full item-navasan <?= @$get_price_change_info->price_change ?>">
                                        <div class="flex items-start justify-between">
                                            <div class="flex flex-col gap-3">
                                                <a href="<?php the_permalink() ?>" class='text-[15px] text-[#233564] font-bold'>
                                                    <?= title_generator($title_custom, 'text-[14px] text-[#fff] font-bold bg-[#f23248] rounded-md px-[6px] inline-block pt-[4px] pb-[1px] leading-[0.7] mx-3') ?>
                                                </a>
                                                <span class='text-[12px] text-[#a9c4c4] font-bold'></span>
                                            </div>
                                            <div class="max-w-[55px] max-h-[55px] min-w-[55px] min-h-[55px]">
                                                <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'object-contain mix-blend-darken']) ?>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div class="flex flex-col font-bold">
                                                <span class="text-[15px] text-[#789797] font-bold"><?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                                                <span class="text-[13px] text-[#789797] font-bold"><?= $get_price_change_info->latest_date ? @get_persian_post_date('d . m . Y', $get_price_change_info->latest_date) : "" ?></span>
                                            </div>
                                            <div class="flex items-stretch justify-start gap-1">
                                                <div class="flex flex-col justify-between items-end">
                                                    <span class='text-[17px] color font-bold leading-[1]'><?= @$get_price_change_info->price_difference ?></span>
                                                    <span class='text-[11px] color font-bold'>تومان</span>
                                                </div>
                                                <div class="flex flex-col justify-between items-end px-1 py-[4px] h-7 bg rounded-[7px] text-white leading-[0]">
                                                    <i class="icon-arrow-top-s text-[6px]"></i>
                                                    <div>
                                                        <span class='text-[14px]'><?= @$get_price_change_info->percentage_change ?></span>
                                                        <i class="icon-percent text-[7px]"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex flex-col items-end leading-[1]">
                                                <?php if ($get_price_change_info->latest_price != 0) { ?>
                                                    <span class='text-[17px] text-[#233564] font-bold'><?= @number_format($get_price_change_info->latest_price) ?></span>
                                                    <span class='text-[11px] text-[#233564] font-bold'>تومان</span>
                                                <?php } else { ?>
                                                    <span class='text-[13px] text-[#233564]'>تماس بگیرید</span>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php
                wp_reset_query();
                wp_reset_postdata();
            } ?>
        <?php } ?>
    </div>
</section>