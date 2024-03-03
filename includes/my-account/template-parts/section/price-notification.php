<?php
if (isset($_GET['add']) && !empty($_GET['add'])) {
    generate_list_item_user($_GET['add'], $type = 'post', $type_click = 'save');
    wp_redirect(home_url() . "/my-account/price-notification/");
}
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    generate_list_item_user($_GET['delete'], $type = 'post', $type_click = 'save');
    wp_redirect(home_url() . "/my-account/price-notification/");
}
$list_save = get_user_meta($user_id, "wp_list_save_product", true);
$list_save = json_decode($list_save);
$args_list_save = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'orderby' => 'post__in',
    'nopaging' => true,
    'post__in' => empty($list_save) ? [0] : $list_save
);
$the_query = new WP_Query($args_list_save);
?>
<div class="drop-shadow-content-sidebar px-11 py-12 mb-9 tab:px-4 tab:py-7 min-h-[500px]">
    <div class="flex items-center gap-9 mb-11 a-md:flex-col a-md:gap-3 tab:mb-3">
        <span class='text-[17px] text-[#6d8c8c] font-bold a-md:text-[14px]'>ویجت اعلان کاهش قیمت</span>
    </div>
    <div class="box-input-search-price-notification drop-shadow-box-search-panel relative z-10 rounded-[15px] border border-[#e7f2f2] bg-white py-4 pl-4 flex items-center justify-between mb-10 a-md:mb-4 tab:py-2">
        <input type="text" class='text-[13px] text-[#233564] font-bold bg-transparent focus:outline-none px-4 py-[10px] grow tab:text-[12px]' placeholder="نام محصول مورد نظرتان را جهت افزودن به لیست وارد و سپس بر روی دکمه افزودن کلیک نمایید ...">
        <i class="search-loading" style="display: none;"></i>
        <span class="AddPriceDropWidgetDashbord text-[13px] text-[#ffffff] font-bold rounded-[9px] border border-[#13b16c] bg-[#0cc574] flex items-center gap-4 px-[10px] py-[10px] mr-4 ta">
            افزودن
            <i class="icon-positive text-[9px]"></i>
        </span>
        <div class="box-list-product-price-notification w-full absolute -bottom-3 right-[0] bg-[#fff] translate-y-full z-30">
        </div>
    </div>
    <?php if ($the_query->have_posts()) { ?>
        <div class="grid grid-cols-3 gap-7 lx:gap-3 a-lg:grid-cols-2 a-md:grid-cols-1">
            <?php while ($the_query->have_posts()) {
                $the_query->the_post();
                $get_price_change_info = get_price_change_info(get_the_ID());
            ?>
                <div class="PriceDropWidgetDashbordItem rounded-[12px] border border-[#ddecec] bg-white px-5 pt-6 pb-5 item-navasan <?= @$get_price_change_info->price_change ?>">
                    <a href="<?php the_permalink() ?>" class='text-[14px] text-[#233564] font-bold line-clamp-1 mb-4'>
                        <?php the_title() ?>
                    </a>
                    <div class="flex items-center gap-7 leading-[1.2]">
                        <div class="color">
                            <div>
                                <ins class="text-[17px] font-bold no-underline"><?= @$get_price_change_info->percentage_change ?></ins>
                                <i class="text-[9px]">%</i>
                                <i class="icon-arrow-btn-s text-[6px]"></i>
                            </div>
                            <div class="flex items-center gap-1">
                                <ins class='text-[17px] font-bold no-underline'><?= @number_format($get_price_change_info->price_difference) ?></ins>
                                <span class='text-[11px] font-bold'>تومان</span>
                            </div>
                        </div>
                        <div>
                            <span class='text-[11px] text-[#8fafaf] font-bold'>قیمت خرید
                                کنونی</span>
                            <div>
                                <span class='text-[19px] text-[#233564] font-bold'><?= @number_format($get_price_change_info->latest_price) ?></span>
                                <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                            </div>
                        </div>
                        <a href="<?= add_query_arg('delete', get_the_ID()) ?>" class="icon-delete text-[#a0baba] text-[16px] mr-auto"></a>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php
        wp_reset_query();
        wp_reset_postdata();
    } else { ?>
        <span class="text-[13px] text-[#f03147] font-bold text-center flex justify-center p-5 pt-7">هیچ ایتمی وجود ندارد</span>
    <?php } ?>
</div>