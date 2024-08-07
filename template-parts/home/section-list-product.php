<?php
$title = get_sub_field("title");
$des = get_sub_field("des");
$link = get_sub_field("link");
$list = get_sub_field("list_tab");
$first_in_chart = null;
?>
<?php if (isset($list) && !empty($list)) { ?>
    <section class="section-base section-tab-product" data-tabindex-o="list_tab_product">
        <div class="flex items-center gap-x-6 gap-y-4 mb-8 a-lg:flex-wrap a-md:mb-4">
            <?php if (isset($title) && !empty($title)) { ?>
                <span class='text-[18px] text-[#233564] font-bold flex items-center gap-5 a-md:gap-3 a-md:text-[15px]'>
                    <i class="icon-menu text-[16px]"></i>
                    <?= @esc_attr($title) ?>
                </span>
            <?php } ?>
            <?php if (isset($des) && !empty($des)) { ?>
                <p class='text-[13px] text-[#839f9f] font-bold a-lg:order-3 a-lg:w-full'>
                    <?= @esc_attr($des) ?>
                </p>
            <?php } ?>
            <?php if (!empty($link['url']) && !empty($link['title'])) { ?>
                <a href="<?= @esc_attr($link['url']) ?>" target="<?= @esc_attr($link['target']) ?>" class='text-[14px] text-[#233564] font-bold flex items-center gap-5 mr-auto a-lg:order-2'>
                    <span><?= @esc_attr($link['title']) ?></span>
                    <svg width="26" height="15">
                        <use xlink:href="#arrow-ic"></use>
                    </svg>
                </a>
            <?php } ?>
        </div>
        <div class="gap-5 grid 2xl:grid-cols-12 container-list-tab-p-index">
            <div class="col-shadow bg-white rounded-[20px] px-6 py-4 pb-9 2xl:col-span-3 a-lg:col-span-12">
                <form action="" class="flex items-center border-b border-[#e9f3f3]">
                    <input type="text" placeholder="دسته بندی را جستجو نمایید ..." class='search-input text-[13px] text-[#839f9f] font-bold grow focus:outline-none py-4 mb-4'>
                    <button class='text-[14px] text-[#839f9f]'><i class="icon-search"></i></button>
                </form>
                <ul class="tab-title-o list-item-tab-product-index a-lg:grid a-lg:grid-cols-4 a-lg:gap-x-7 a-sm:grid-cols-2">
                    <?php foreach ($list as $key => $value) { ?>
                        <li data-tab-o="list_tab_product_<?= @esc_attr($key) ?>" data-parent-o="list_tab_product" class="tab-o <?= $key == 0 ? "active" : '' ?> text-[14px] text-[#233564] font-bold flex items-center gap-4 py-[10px] border-b border-[#e9f3f3]">
                            <?= @wp_get_attachment_image($value['pic'], 'full', false, ['class' => 'w-3 h-3 object-contain']) ?>
                            <?= @esc_attr($value['title']) ?>
                            <i class="icon-arrrow-left text-[7px] text-[#b8cece] mr-auto"></i>
                        </li>
                    <?php $i++;
                    } ?>
                </ul>
            </div>
            <div class="col-shadow col-list-product-tab-index bg-white rounded-[20px] p-[2px] 2xl:col-span-9 a-lg:col-span-12 a-md:p-0">
                <div class="tab-content-o overflow-hidden">
                    <?php foreach ($list as $key => $value) {
                        $query_post = query_product_generator_home("product", 5, $value);
                        $post_first = $query_post->posts[0]->ID;
                        $list_tax_head_table = get_terms_except_product($post_first, ['product_producer', 'product_category', 'product_unit_sale']);
                        if ($key == 0) {
                            $first_in_chart = $post_first;
                        }
                    ?>
                        <?php if ($query_post->have_posts()) { ?>
                            <div class="items-tab-content opacity-0 h-0 invisible w-full overflow-hidden active" data-name="<?= @esc_attr($value['title']) ?>" data-tabc-o="list_tab_product_<?= @esc_attr($key) ?>" data-parent-o="list_tab_product">
                                <div class="flex items-center justify-between mx-9 py-7 border-b border-[#ebf5f5] a-md:px-3 a-md:mx-0 tab:py-5">
                                    <span class='text-[13px] text-[#708e8e] font-bold flex items-center gap-2'>
                                        بروزرسانی های قیمت
                                        <span class='text-[16px] text-[#233564] font-bold'><?= @esc_attr($value['title']) ?></span>
                                    </span>
                                    <div>
                                        <i class="icon-full text-[16px] text-[#233564] cursor-pointer pr-[10px] full-screen"></i>
                                        <i class="icon-download text-[16px] text-[#233564] cursor-pointer px-[10px] excel-export-index"></i>
                                    </div>
                                </div>
                                <table class="table-product-index product-list w-full" style="width: 100%;">
                                    <thead>
                                        <tr class="text-[13px] text-[#708e8e] text-center">
                                            <th class="py-7 tab:py-4">عنوان محصول</th>
                                            <?php foreach ($list_tax_head_table as $key => $value) { ?>
                                                <th class="whitespace-nowrap"><?= get_post_by_slug($value['taxonomy']) ?></th>
                                            <?php } ?>
                                            <th class="whitespace-nowrap">تاریخ بروزرسانی</th>
                                            <th class="whitespace-nowrap">
                                                <div class="flex items-center justify-center whitespace-nowrap">
                                                    قیمت
                                                    <span class="text-white font-bold bg-[#c2c9d3] rounded-2xl hidden tab:block tab:px-[3px] tab:rotate-[270deg] tab:text-[9px]">تومان</span>
                                                </div>
                                            </th>
                                            <th class="whitespace-nowrap">میزان نوسان</th>
                                            <th class="whitespace-nowrap">
                                                <span class="tab:hidden">خرید و چارت</span>
                                                <span class="hidden tab:block">خرید</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($query_post->have_posts()) {
                                            $query_post->the_post();
                                            $list_tax_content_table = get_terms_except_product(get_the_ID(), ['product_producer', 'product_category', 'product_unit_sale']);
                                            $get_price_change_info = get_price_change_info(get_the_ID());
                                            $list_unit_product = get_field("list_unit_product");
                                            $description_unit = get_field("description_unit");
                                            if (
                                                isset($list_unit_product) && !empty($list_unit_product)
                                            ) {
                                                foreach ($list_unit_product as $key => $value) {
                                                    $term = get_term($value['unit']);
                                                    $list_unit_product[$key]["name"] = $term->name;
                                                    $list_unit_product[$key]["unit_one"] = get_field("unit_one", "term_" . $term->term_id);
                                                }
                                            }
                                            $title_custom = get_field("title_custom");
                                            if (empty($title_custom)) {
                                                $title_custom = get_the_title();
                                            }
                                        ?>
                                            <tr class="text-[14px] text-[#233564] font-bold text-center row-product item-navasan <?= @$get_price_change_info->price_change ?>" data-id="<?php the_ID() ?>">
                                                <td class="py-[19px] text-right tab:py-4">
                                                    <a href="<?php the_permalink() ?>" class="title block text-[14px] max-w-[200px] min-w-[200px] tab:text-[13px]">
                                                        <span class="truncate block">
                                                            <?= title_generator($title_custom, 'text-[14px] text-[#fff] font-bold bg-[#f23248] rounded-md px-[6px] inline-block pt-[3px] pb-[1px] leading-[0.7] mx-[2px]') ?>
                                                        </span>
                                                    </a>
                                                </td>
                                                <?php foreach ($list_tax_head_table as $key => $value) {
                                                    $found_key = array_search($value['taxonomy'], array_column($list_tax_content_table, 'taxonomy'));
                                                ?>
                                                    <td class="" data-title="<?= get_post_by_slug($value['taxonomy']) ?> : ">
                                                        <span class="whitespace-nowrap">
                                                            <?= $found_key !== false ? $list_tax_content_table[$found_key]['name'] : '--' ?>
                                                        </span>
                                                    </td>
                                                <?php } ?>
                                                <td class="">
                                                    <div class="flex items-center justify-center gap-3">
                                                        <?php if (isset($get_price_change_info->latest_date) && !empty($get_price_change_info->latest_date)) { ?>
                                                            <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                                                            <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('Y/m/d', $get_price_change_info->latest_date) : "" ?></span>
                                                        <?php } else { ?>
                                                            <span>___</span>
                                                        <?php } ?>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <div class="flex items-center justify-center gap-1">
                                                        <?php if ($get_price_change_info->latest_price != 0) { ?>
                                                            <span class="text-[15px] text-[#1f4983] price tab:text-[14px]"><?= @number_format($get_price_change_info->latest_price) ?></span>
                                                            <span class="text-[12px] text-[#7f92ab] tab:hidden">تـــومـان</span>
                                                        <?php } else { ?>
                                                            <span class='text-[14px] text-[#7f92ab] whitespace-nowrap tab:text-[12px]'>تماس بگیرید</span>
                                                        <?php } ?>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <div class="flex items-center justify-center gap-3 tab:gap-1">
                                                        <?php if ($get_price_change_info->percentage_change != 0) { ?>
                                                            <div class="flex items-center gap-[2px] color tab:hidden">
                                                                <i class="icon-arrow-top-s text-[6px]"></i>
                                                                <span class="text-[16px] tab:text-[14px]"><?= @$get_price_change_info->percentage_change ?></span>
                                                                <span class="text-[10px]">%</span>
                                                            </div>
                                                            <div class="flex items-center gap-1 price_difference color">
                                                                <span class="text-[16px] tab:text-[14px]"><?= @$get_price_change_info->price_difference ?></span>
                                                                <?php if ($get_price_change_info->price_difference != "ثابت") { ?>
                                                                    <span class='text-[12px] tab:text-[10px]'>تـــومـان</span>
                                                                <?php } ?>
                                                            </div>
                                                        <?php } else { ?>
                                                            <span class="text-[14px] text-[#acb6bd]">ثابت</span>
                                                        <?php } ?>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <div class="flex items-center justify-center gap-4 tab:gap-1">
                                                        <span data-price="<?= @(int)($get_price_change_info->latest_price) ?>" data-description="<?= @esc_attr($description_unit) ?>" data-units='<?= $list_unit_product ? json_encode($list_unit_product) : '' ?>' class='text-[13px] text-[#233564] font-bold flex items-center gap-2 cursor-pointer whitespace-nowrap openPoupupAddToCart'>
                                                            <span class="tab:hidden"> ثبت سفارش</span>
                                                            <i class="icon-cart1 text-[17px] text-[#0de692]"></i>
                                                        </span>
                                                        <i class="chart-icon icon-chart1 chart-event text-[17px] text-[#87a5a5] cursor-pointer transition-3s hover:text-[#f23248] tab:hidden"></i>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php }
                                        wp_reset_query();
                                        wp_reset_postdata();
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                    <?php }
                    } ?>
                </div>
            </div>
            <div class="col-shadow flex flex-col bg-white rounded-[20px] p-[2px] px-7 py-9 2xl:col-span-12 tab:px-4 tab:py-6 a-sxl:max-h-[400px]">
                <span class='text-[13px] text-[#839f9f] font-bold flex mb-2'>نمودار تغییر قیمت</span>
                <div class="flex items-center justify-between mb-9">
                    <span class='title-chart text-[14px] text-[#233564] font-bold flex items-center gap-2'>
                        <?= get_the_title($first_in_chart) ?>
                    </span>
                    <i class="icon-full text-[14px] text-[#233564]"></i>
                </div>
                <div class="grow">
                    <canvas class="w-full ChangePriceChart ChangePriceChart-js" data-product-id="<?= @$first_in_chart ?>"></canvas>
                </div>
                <!-- <ul class="flex flex-col gap-3 mb-7 mt-11 2xl:grid 2xl:grid-cols-4 2xl:gap-x-16 lx:grid-cols-2 a-md:grid-cols-1">
                    <li class='text-[13px] text-[#233564] font-bold flex items-center gap-3 mb-2'>
                        <span class="rounded-[2px] w-2 h-1 bg-[#f23248] inline-block"></span>
                        فولاد مبارکه نیشابور
                        <span class='text-[13px] text-[#ffffff] font-bold bg-[#233564] rounded-[3px] px-1'>ارزان
                            ترین</span>
                        <ins class='text-[14px] text-[#233564] font-bold no-underline mr-auto'>85,530</ins>
                    </li>
                </ul>
                <a href="#" class='text-[13px] text-[#233564] font-bold flex items-center gap-3'>
                    <i class="icon-menu3 text-[10px] text-[#233564]"></i>
                    مشاهده محصول
                    <i class="icon-arrrow-left text-[7px] text-[#233564] mr-auto"></i>
                </a> -->
            </div>
        </div>
    </section>
<?php } ?>