<?php
//orders
$get_list_order_status = get_list_order_status();
$args = array(
    'post_type' => 'shop_order',
    'meta_key' => 'user_id',
    'meta_value' => $user_id,
    'meta_compare' => '=',
    'posts_per_page' => 7,
    'post_status' => array_keys($get_list_order_status)
);

$query_orders = new WP_Query($args);

//Price Notification
$list_save = get_user_meta($user_id, "wp_list_save_product", true);
$list_save = json_decode($list_save);
if ($list_save) {
    $latest_updates = get_latest_updates_for_product_ids($list_save);
    $args_list_save = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'orderby' => 'post__in',
        'posts_per_page' => 8,
        'post__in' => empty($latest_updates) ? [0] : $latest_updates
    );
    $the_query_price_notification = new WP_Query($args_list_save);
}
?>
<div class="drop-shadow-content-sidebar px-11 py-12 mb-9 tab:px-4 tab:py-7">
    <div>
        <span class="text-[16px] text-[#749797] font-bold inline-flex mb-10 a-md:mb-4">جدیدترین سفارش
            ها</span>
        <?php if ($query_orders->have_posts()) { ?>
            <ul class="flex flex-col gap-4 list-orders-dashbord mb-12 a-md:mb-7">
                <?php while ($query_orders->have_posts()) {
                    $query_orders->the_post();
                    $total_order = get_post_meta(get_the_ID(), 'total_order', true);
                    $list_cat = json_decode(get_post_meta(get_the_ID(), 'list_cat_order', true), true);
                    $link = home_url() . "/my-account/orders/" . get_the_ID();
                ?>
                    <li class="item relative rounded-[12px] border border-[#ddecec] bg-white px-6 py-4 flex items-center gap-6 a-md:flex-col a-md:gap-2">
                        <a href="<?= @$link ?>" class="absolute left-0 right-0 bottom-0 top-0"></a>
                        <span class="text-[13px] text-[#4e6b6b] font-bold ml-4"><?php the_ID() ?></span>
                        <?php if (!empty($list_cat) && is_array($list_cat)) { ?>
                            <ul class="text-[12px] text-[#4e6b6b] font-bold flex items-center list-cat-quick">
                                <?php foreach ($list_cat as $key => $value) {
                                ?>
                                    <li class="item"><?= @$value['name'] ?></li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                        <div class="mr-auto flex items-center gap-[2px] a-md:mr-0">
                            <ins class="text-[14px] text-[#233564] font-bold no-underline"><?= @number_format($total_order) ?></ins>
                            <span class="text-[12px] text-[#233564] font-bold">تومان</span>
                        </div>
                        <a href="<?= @$link ?>" class="text-[13px] text-[#233564] font-bold">جزئیات</a>
                    </li>
                <?php }
                wp_reset_query();
                wp_reset_postdata();
                ?>
            </ul>
        <?php } ?>
    </div>
    <?php if (isset($the_query_price_notification) && $the_query_price_notification->have_posts()) { ?>
        <div>
            <div class="flex items-center mb-8 a-md:mb-5">
                <span class="title-contact text-[16px] text-[#749797] grow a-md:text-[15px]">
                    <span>ویجت کاهش قیمت من</span>
                </span>
                <a href="<?= home_url() . "/my-account/price-notification/" ?>" class="AddPriceDropWidgetDashbord text-[13px] text-[#ffffff] font-bold rounded-[9px] border border-[#13b16c] bg-[#0cc574] flex items-center gap-4 px-[10px] py-[6px] mr-4">
                    افزودن
                    <i class="icon-positive text-[9px]"></i>
                </a>
            </div>
            <div class="swiper SwiperPriceDropWidgetDashbord py-1">
                <div class="swiper-wrapper">
                    <?php while ($the_query_price_notification->have_posts()) {
                        $the_query_price_notification->the_post();
                        $get_price_change_info = get_price_change_info(get_the_ID());
                    ?>
                        <div class="swiper-slide w-max">
                            <div class="PriceDropWidgetDashbordItem rounded-[12px] border border-[#ddecec] bg-white px-5 pt-6 pb-5 min-w-[307px] max-w-[307px] item-navasan <?= @$get_price_change_info->price_change ?>">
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
                                    <a href="<?= home_url() . "/my-account/price-notification/?delete=" . get_the_ID() ?>" class="icon-delete text-[#a0baba] text-[16px] mr-auto"></a>
                                </div>
                            </div>
                        </div>
                    <?php }
                    wp_reset_query();
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </div>
    <?php } ?>
</div>