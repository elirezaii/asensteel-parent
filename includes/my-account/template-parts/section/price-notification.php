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

<div class="bg-white rounded-xl mb-10 shadow-[0px_2px_0px_0px_#DDE4ED7F]">
    <div class="flex items-center justify-between px-12 border-b-4 border-[#f7f8fa] md:p-6">
        <div class="flex items-center gap-7 md:flex-col md:pt-4 md:gap-2 md:items-start w-full">
            <span class='text-[16px] text-[#6b798d] font-bold whitespace-nowrap py-10 md:py-2'>ویجت اعلان کاهش قیمت</span>
            <!-- <ul class="listActive flex items-center overflow-auto w-full">
                <li class='text-[13px] text-[#6b798d] font-bold px-3 py-10 whitespace-nowrap cursor-pointer md:py-2 first:pr-0'>
                    همه دسته بندی
                    ها</li>
            </ul> -->
        </div>
    </div>
    <div class="flex items-stretch px-12 border-b-4 border-[#f7f8fa] relative md:px-6">
        <span class='flex items-center text-[15px] text-[#47566b] font-bold  pl-11 border-l border-[#e9edf3] md:hidden'>افزودن
            محصول
            جدید</span>
        <div class="relative grow pr-11 md:pr-4 box-input-search-price-notification">
            <input class='w-full text-[13px] text-[#8e9cb1] font-bold py-6 focus:outline-none' type="text" placeholder="عنوان محصول را وارد نمایید ...">
            <i class="search-loading" style="display: none;"></i>
            <div class="box-list-product-price-notification w-full absolute bottom-0 right-[0] bg-[#fff] translate-y-full border border-[#eee] z-30"></div>
        </div>
        <span class="pr-10 border-r border-[#e9edf3] flex items-center"><i class="icon-plus text-[#04aa5e] text-[20px]"></i></span>
    </div>
    <?php if ($the_query->have_posts()) { ?>
        <table class="display nowrap tabel_panel" style="width:100%">
            <thead>
                <tr class="border-b border-[#e9edf3]">
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 pl-1 pr-12 min-w-full'>محصول</th>
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 px-12' data-priority="1">میزان نوسان
                    </th>
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 px-12'>قیمت</th>
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 px-12'>تاریخ نوسان</th>
                    <th class='text-[13px] text-[#8e9cb1] font-bold py-10 px-12 w-max'></th>
                </tr>
            </thead>
            <tbody>
                <?php while ($the_query->have_posts()) {
                    $the_query->the_post();
                    $get_price_change_info = get_price_change_info(get_the_ID());
                ?>
                    <tr class="border-b border-[#e9edf3] status-b-c red">
                        <td class='text-[14px] text-[#1a4a95] font-bold py-5 px-12 '>
                            <a href="<?php the_permalink() ?>" class="underline pb-1"><?php the_title() ?></a>
                        </td>
                        <td class='text-[13px] text-[#1a4a95] font-bold py-5 px-12 item-color <?= @$get_price_change_info->price_change ?>'>
                            <div class="flex items-center gap-3 text">
                                <div class="">
                                    <i class="text-[14px] text-inherit">%</i>
                                    <span class="text-inherit text-[30px] font-bold"><?= @$get_price_change_info->percentage_change ?></span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <ins class='text-[18px] font-bold text-inherit'><?= @$get_price_change_info->price_difference ?></ins>
                                    <span class="text-[12px]">تومان</span>
                                </div>
                            </div>
                        </td>
                        <td class='text-[13px] text-[#47566b] font-bold py-5 px-12'>
                            <div class="flex items-center gap-1">
                                <ins class='text-[18px] text-[#47566b] font-bold'><?= @number_format($get_price_change_info->latest_price) ?></ins>
                                <span class='text-[12px] text-[#47566b] font-bold'>تومان</span>
                            </div>
                        </td>
                        <td class='text-[13px] text-[#47566b] font-bold py-5 px-12'>
                            <?= $get_price_change_info->latest_date ? @get_persian_post_date('Y/m/d', $get_price_change_info->latest_date) : "" ?>
                        </td>
                        <td class='border-r border-[#e9edf3] text-center w-max'>
                            <a href="<?= add_query_arg('delete', get_the_ID()) ?>" class="py-5 px-12 text-[16px] text-[#bcc5d3]"><i class="icon-delete1"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php
        wp_reset_query();
        wp_reset_postdata();
    } ?>
</div>