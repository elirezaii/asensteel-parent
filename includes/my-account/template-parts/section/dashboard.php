<?php
//wishlist
$list_fav_user = get_user_meta($user_id, "wp_list_fav_product", true);
$list_fav_user = json_decode($list_fav_user);
$wishlist_args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'orderby' => 'post__in',
    'nopaging' => true,
    'post__in' => empty($list_fav_user) ? [0] : $list_fav_user
);
$wishlist_query = new WP_Query($wishlist_args);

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
$latest_updates = get_latest_updates_for_product_ids($list_save);
$args_list_save = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'orderby' => 'post__in',
    'posts_per_page' => 8,
    'post__in' => empty($latest_updates) ? [0] : $latest_updates
);
$the_query_price_notification = new WP_Query($args_list_save);

?>
<div class="bg-white rounded-xl mb-10 overflow-hidden shadow-[0px_2px_0px_0px_#DDE4ED7F]">
    <div class="flex lg:flex-col">
        <div class="w-[61%] border-l border-[#e9edf3] lg:w-full">
            <?php if ($query_orders->have_posts()) { ?>
                <div class="p-8 pb-8">
                    <table class="display nowrap tabel_panel_quick_access" style="width:100%">
                        <thead>
                            <tr class="border-b border-[#e9edf3]">
                                <th class='text-[15px] text-[#8e9cb1] font-bold py-8'>سفارشات
                                    اخیر</th>
                                <th class='text-[15px] text-[#8e9cb1] font-bold'>تاریخ سفارش</th>
                                <th class='text-[15px] text-[#8e9cb1] font-bold'>وضعیت سفارش</th>
                                <th class='text-[15px] text-[#8e9cb1] font-bold text-left'>قیمت کل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($query_orders->have_posts()) {
                                $query_orders->the_post();
                                $total_order = get_post_meta(get_the_ID(), 'total_order', true);
                                $list_cat = json_decode(get_post_meta(get_the_ID(), 'list_cat_order', true), true);
                            ?>
                                <tr class="border-b border-[#e9edf3] status-b-c red last:border-b-2">
                                    <td class='text-[14px] text-[#1a4a95] font-bold py-9 whitespace-nowrap relative'>
                                        <a href="<?= home_url() . "/my-account/orders/" . get_the_ID() ?>" class="absolute top-0 left-0 bottom-0 right-0 w-full h-full z-20"></a>
                                        <?php if (!empty($list_cat) && is_array($list_cat)) { ?>
                                            <div class="ListNameProduct inline-flex">
                                                <?php foreach ($list_cat as $key => $value) {
                                                ?>
                                                    <span class="item"><?= @$value['name'] ?></span>
                                                <?php } ?>
                                            </div>
                                        <?php } else { ?>
                                            <span class="text-[#47566b] text-[13px]">سفارش شماره <?php the_ID() ?>#</span>
                                        <?php } ?>
                                    </td>
                                    <td class='text-[13px] text-[#47566b] font-bold'>
                                        <?= get_the_date('d . m . Y') ?>
                                    </td>
                                    <td class='text-[13px] text-[#47566b] font-bold'>
                                        <div class="flex items-center gap-2">
                                            <?= @$get_list_order_status[get_post_status()]['label'] ?>
                                            <em class="w-[14px] h-[6px] rounded-lg flex items-color-status <?= @$get_list_order_status[get_post_status()]['color'] ?>"></em>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2 justify-end text-left">
                                            <ins class='text-[15px] text-[#47566b] font-bold'><?= @number_format($total_order) ?></ins>
                                            <span class='text-[12px] text-[#47566b] font-bold'>تومان</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php
                wp_reset_query();
                wp_reset_postdata();
            } ?>
            <?php if ($wishlist_query->have_posts()) { ?>
                <div class="p-8 pl-0">
                    <div class="flex items-center justify-between mb-7 pl-8">
                        <span class='text-[15px] text-[#8e9cb1] font-bold'>علاقه مندی ها</span>
                        <a href="<?= home_url() . "/my-account/wishlist/" ?>" class="flex items-center gap-3 text-[#123c7e] text-[13px] font-bold">
                            مشاهده همه
                            <i class="icon-arrow-left text-[#123c7e] text-[12px]"></i>
                        </a>
                    </div>
                    <div class="swiper swiperVisitedProductPanel">
                        <div class="swiper-wrapper pb-2">
                            <?php while ($wishlist_query->have_posts()) {
                                $wishlist_query->the_post();
                                $get_price_change_info = get_price_change_info(get_the_ID());
                            ?>
                                <div class="swiper-slide w-auto">
                                    <div class="border border-[#e5e8f0] rounded-xl shadow-[0px_2px_0px_0px_#B6C1D625] p-7 min-h-[325px] min-w-[235px] max-w-[235px] flex flex-col relative">
                                        <a href="<?php the_permalink() ?>" class="absolute top-0 left-0 bottom-0 right-0 w-full h-full z-20"></a>
                                        <a href="<?php the_permalink() ?>" class='text-[15px] text-[#123c7e] font-bold'>
                                            <?php the_title() ?>
                                        </a>
                                        <div class="mt-auto">
                                            <div class="flex flex-col pl-10 ml-10 mb-9 item-color <?= @$get_price_change_info->price_change ?>">
                                                <span class="text-[13px] text-co-gray2 font-bold">آخرین تغییر
                                                    قیمت</span>
                                                <span class="flex items-center gap-2">
                                                    <i class="text-[14px] text">%</i>
                                                    <span class="text text-[30px] font-bold"><?= @$get_price_change_info->percentage_change ?></span>
                                                    <span class="bg rounded-xl text-white font-normal text-[11px] py-1 px-2 inline-flex items-center gap-1">
                                                        <i class="icon-plus text-[9px]"></i>
                                                        <?= @$get_price_change_info->price_change_status ?>
                                                    </span>
                                                </span>
                                                <span class="text font-bold text-[11px]">
                                                    <ins class=" text-[19px] "><?= @$get_price_change_info->price_difference ?></ins>
                                                    تومان
                                                </span>
                                            </div>
                                            <div class="flex flex-col">
                                                <?php if (isset($product_unit_sale->name) && !empty($product_unit_sale->name)) { ?>
                                                    <span class="text-[13px] text-co-gray2 font-bold">قیمت هر
                                                        <?= @$product_unit_sale->name ?>
                                                    </span>
                                                <?php } ?>
                                                <span class="flex items-center gap-2">
                                                    <span class="text-[#636f81] text-[28px] font-bold"><?= @number_format($get_price_change_info->latest_price) ?></span>
                                                    <span class="bg-[#f03147] rounded-xl text-white font-bold text-[15px]  px-1">
                                                        تومان
                                                    </span>
                                                </span>
                                                <span class="text-co-gray2 font-bold text-[13px] flex items-center gap-2">
                                                    <span> <?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                                                    <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('Y/m/d', $get_price_change_info->latest_date) : "" ?></span>
                                                </span>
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
        </div>
        <div class="grow px-8 py-16">
            <div class="">
                <div class="flex items-center justify-between pb-7 border-b border-[#e9edf3]">
                    <span class='text-[15px] text-[#8e9cb1] font-bold'>اعلان قیمت های من</span>
                    <a href="<?= home_url() . "/my-account/price-notification/" ?>" class="flex items-center gap-3 text-[#123c7e] text-[13px] font-bold">
                        مشاهده همه
                        <i class="icon-arrow-left text-[#123c7e] text-[12px]"></i>
                    </a>
                </div>
                <?php
                $current_time = current_time('mysql');
                ?>
                <div class="flex items-center justify-center gap-3 text-[13px] text-[#8e9cb1] font-bold py-4 border-b border-[#e9edf3]">
                    <span><?= get_persian_post_date('l', $current_time) ?></span>
                    <ins class="text-[16px]"><?= get_persian_post_date('d', $current_time) ?></ins>
                    <span><?= get_persian_post_date('F', $current_time) ?></span>
                    <ins class="text-[16px]"><?= get_persian_post_date('Y', $current_time) ?></ins>
                </div>
                <?php if ($the_query_price_notification->have_posts()) { ?>
                    <ul>
                        <?php while ($the_query_price_notification->have_posts()) {
                            $the_query_price_notification->the_post();
                            $get_price_change_info = get_price_change_info(get_the_ID());
                        ?>
                            <li class="flex items-center gap-3 py-4 border-b last:border-b-2 border-[#e9edf3]  item-color <?= @$get_price_change_info->price_change ?>">
                                <div class="flex items-center gap-1 text leading-[1]">
                                    <i class="text-[14px] text-inherit font-bold">%</i>
                                    <span class="text-inherit text-[30px] font-bold"><?= @$get_price_change_info->percentage_change ?></span>
                                </div>
                                <a href="<?php the_permalink() ?>" class='text-[14px] text-[#1a4a95] font-bold grow line-clamp-1'><?php the_title() ?></a>
                                <div class="flex items-center gap-1 ml-3 text">
                                    <ins class='text-[15px] font-bold'><?= @$get_price_change_info->price_difference ?></ins>
                                    <span class='text-[12px] font-bold'>تومان</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <ins class='text-[15px] text-[#47566b] font-bold'><?= @number_format($get_price_change_info->latest_price) ?></ins>
                                    <span class='text-[12px] text-[#47566b] font-bold'>تومان</span>
                                </div>
                            </li>
                        <?php  } ?>
                    </ul>
                <?php
                    wp_reset_query();
                    wp_reset_postdata();
                } else { ?>
                    <span class="text-[13px] text-[#f03147] font-bold text-center flex justify-center p-5">هیچ ایتمی وجود ندارد</span>
                <?php } ?>
            </div>
        </div>
    </div>
</div>