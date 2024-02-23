<?php
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    delete_user_meta(get_current_user_id(), "wp_list_fav_product", '');
    wp_redirect(home_url() . "/my-account/wishlist/");
}
$list_user = get_user_meta(get_current_user_id(), "wp_list_fav_product", true);
$list_user = json_decode($list_user);
$args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'orderby' => 'post__in',
    'nopaging' => true,
    'post__in' => empty($list_user) ? [0] : $list_user
);
$the_query = new WP_Query($args);
?>
<div class="bg-white rounded-xl mb-10 pb-12 overflow-hidden shadow-[0px_2px_0px_0px_#DDE4ED7F] sm:pb-4">
    <div class="flex items-center justify-between px-12 py-10 mb-12 border-b border-[#e9edf3] md:p-6 sm:mb-6">
        <div class="flex items-center gap-7">
            <span class='text-[16px] text-[#6b798d] font-bold'>علاقه مندی ها</span>
        </div>
        <a href="<?= add_query_arg("delete", 'all') ?>" class="flex items-center gap-4">
            <span class='text-[13px] text-[#9199a4] font-bold'>حذف همه</span>
            <i class="icon-delete1 text-[12px] text-[#c2c9d3] p-4 border border-[#e5e8f0] rounded-lg shadow-[0px_0px_1px_0px_#b6c1d640]">
            </i>
        </a>
    </div>
    <?php if ($the_query->have_posts()) { ?>
        <div class="grid grid-cols-2 px-12 gap-6 lg:grid-cols-1 sm:p-6">
            <?php while ($the_query->have_posts()) {
                $the_query->the_post();
                $get_price_change_info = get_price_change_info(get_the_ID());
            ?>
                <div class="item-fav pr-10 pl-6 py-9 border border-[#e5e8f0] rounded-xl flex items-stretch justify-between gap-4 shadow-[0px_2px_0px_0px_#B6C1D63F] sm:flex-col sm:pt-6 sm:pb-1 sm:px-4" data-id="<?php the_ID() ?>">
                    <div class="border-l border-[#e9edf3] grow sm:border-b pb-3 sm:border-l-0">
                        <a href="<?php the_permalink() ?>" class='text-[17px] text-[#123c7e] font-bold flex mb-6 sm:text-[15px]'>
                            <?php the_title() ?>
                        </a>
                        <div class="flex items-center sm:justify-between sm:gap-2">
                            <div class="flex flex-col pl-10 ml-10 leading-[1.3] sm:pl-0 sm:ml-0 item-color <?= @$get_price_change_info->price_change ?>">
                                <span class="text-[12px] text-co-gray2 font-bold">آخرین تغییر قیمت</span>
                                <span class="flex items-center gap-2">
                                    <i class="text-[14px] text">%</i>
                                    <span class="text text-[30px] font-bold"><?= @$get_price_change_info->percentage_change ?></span>
                                    <span class="bg rounded-xl text-white font-normal text-[11px] py-1 px-2 inline-flex items-center gap-1">
                                        <i class="icon-plus text-[9px]"></i>
                                        <?= @$get_price_change_info->price_change_status ?>
                                    </span>
                                </span>
                                <span class="text font-bold text-[11px]">
                                    <ins class=" text-[16px]"><?= @$get_price_change_info->price_difference ?></ins>
                                    تومان
                                </span>
                            </div>
                            <div class="flex flex-col leading-[1.3]">
                                <?php if (isset($product_unit_sale->name) && !empty($product_unit_sale->name)) { ?>
                                    <span class="text-[13px] text-co-gray2 font-bold">قیمت هر <?= @$product_unit_sale->name ?></span>
                                <?php } ?>
                                <span class="flex items-center gap-2">
                                    <span class="text-[#636f81] text-[28px] font-bold sm:text-[20px]"><?= @number_format($get_price_change_info->latest_price) ?></span>
                                    <span class="bg-[#f03147] rounded-xl text-white font-bold text-[15px] px-1">
                                        تومان
                                    </span>
                                </span>
                                <span class="text-co-gray2 font-bold text-[13px] flex items-center gap-2">
                                    <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                                    <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('Y/m/d', $get_price_change_info->latest_date) : "" ?></span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col justify-between sm:flex-row sm:justify-center">
                        <i class="AddtoCartFAV icon-cart2 text-[#bcc5d3] text-[17px]  p-6 border-b border-[#e9edf3] cursor-pointer sm:border-b-0"></i>
                        <i class="favorites-event-post delete_favorites icon-delete1 text-[#bcc5d3] text-[16px] p-6 cursor-pointer" data-id="<?php the_ID() ?>"></i>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php
        wp_reset_query();
        wp_reset_postdata();
    } else { ?>
        <div class="px-12 sm:p-6">
            <?php print_msg("هیچ محصولی در علاقه مندی های شما وجود ندارد", 'success') ?>
        </div>
    <?php } ?>

</div>