<?php
$title = get_sub_field("title");
$link = get_sub_field("link");
$list = get_sub_field("list_tab");
?>
<section class="section-base section-experts" data-tabindex="best-price">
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
                        <li data-tab="best_price_<?= @esc_attr($key) ?>" data-parent="best-price" class="tab-o <?= $key == 0 ? "active" : '' ?> item tab item-css text-[13px] text-[#233564] font-bold px-4 cursor-pointer">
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
                <div class="items-tab-content hidden <?= $key == 0 ? "active" : '' ?>" data-tabc="best_price_<?= @esc_attr($key) ?>" data-parent="best-price">
                    <div class="swiper SwiperProducerHome py-4">
                        <div class="swiper-wrapper">
                            <?php
                            while ($query_post->have_posts()) {
                                $query_post->the_post();
                                $list_product = get_list_best_price(get_the_ID());
                                if (isset($list_product) && !empty($list_product) && count($list_product) >= 2) {
                                    $first_product = $list_product[0];
                                    $list_unit_product = get_field("list_unit_product");
                                    $description_unit = get_field("description_unit");
                                    if (isset($list_unit_product) && !empty($list_unit_product)) {
                                        foreach ($list_unit_product as $key => $value) {
                                            $list_unit_product[$key]["name"] = get_term($value['unit'])->name;
                                        }
                                    }

                            ?>
                                    <div class="swiper-slide w-max">
                                        <div class="item-most-suitable-price px-8 py-10 flex flex-col rounded-[22px] h-72 w-[350px] a-mob:w-full row-product" data-id="<?= $first_product['id'] ?>">
                                            <div class="title flex items-center justify-between gap-1 pb-5 mb-7">
                                                <a href="<?= get_the_permalink($first_product['id']) ?>" class='text-[15px] text-[#233564] font-bold line-clamp-1'>
                                                    <?= @esc_attr($first_product['title']) ?>
                                                </a>
                                                <ins class='text-[17px] text-[#233564] font-bold no-underline'><?= @number_format($first_product['price']) ?></ins>
                                            </div>
                                            <ul class="flex flex-col gap-3">
                                                <?php foreach ($list_product as $key => $item) {
                                                    if ($key == 0) {
                                                        continue;
                                                    }
                                                ?>
                                                    <li class="flex items-center justify-between gap-1">
                                                        <a href="<?= get_the_permalink($item['id']) ?>" class='text-[12px] text-[#233564] font-bold line-clamp-1'>
                                                            <?= @esc_attr($item['title']) ?>
                                                        </a>
                                                        <ins class='text-[13px] text-[#233564] font-bold no-underline'>
                                                            <?= @number_format($item['price']) ?>
                                                        </ins>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                            <div class="flex items-center justify-between mt-auto">
                                                <span data-price="<?= @(int)($first_product['price']) ?>" data-description="<?= @esc_attr($description_unit) ?>" data-units='<?= $list_unit_product ? json_encode($list_unit_product) : '' ?>' class='openPoupupAddToCart text-[14px] text-[#233564] font-bold flex items-center gap-3 cursor-pointer'>
                                                    <i class="icon-cart1 text-[17px] text-[#0de692]"></i>
                                                    ثبت خرید
                                                </span>
                                                <a href="<?= get_the_permalink($first_product['id']) ?>" class='text-[12px] text-[#537777] font-bold flex items-center gap-3'>
                                                    مشاهده نمودار قیمتی
                                                    <i class='icon-chart1 text-[17px] text-[#87a5a5] font-bold'></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                            <?php }
                            } ?>
                        </div>
                    </div>
                </div>
        <?php
                wp_reset_query();
                wp_reset_postdata();
            }
        } ?>
    </div>
</section>