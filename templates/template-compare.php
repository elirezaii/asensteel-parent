<?php
$actual_link = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$link_page = remove_query_params_from_url($actual_link, ['remove_id', 'add_compare']);
$list = $_SESSION['compare'];
if (!empty($list)) {
    $list_tax_head_table = get_terms_except_product(reset($list), ['product_producer', 'product_category', 'product_unit_sale']);
}
if (isset($_GET['remove_id']) && !empty($_GET['remove_id']) && is_numeric($_GET['remove_id'])) {
    $id_remove = $_GET['remove_id'];
    if ($id_remove) {
        $key = array_search($id_remove, $list);
        unset($list[$key]);
        wp_redirect($link_page);
    }
}
$_SESSION['compare'] = $list;
if (isset($_GET['add_compare']) && !empty($_GET['add_compare']) && is_numeric($_GET['add_compare'])) {
    if (count($_SESSION['compare']) <= 4) {
        $_SESSION['compare'][] = $_GET['add_compare'];
        wp_redirect($link_page);
    }
}
?>
<?php
/* template name: مقایسه  */
?>
<?php get_header(); ?>
<div class="py-12 ml:py-4">
    <main class="container 2xl m-auto">
        <div class="compare-box border border-[#e2eeee] flex items-stretch mb-20 a-md:mb-8">
            <div class="box-main item-first max-w-[170px] min-w-[170px] border-l border-[#e2efef] a-md:border-r">
                <div class='item-title text-[29px] text-[#233564] font-black flex flex-col leading-[1.4] border-b border-[#e2efef] a-md:pr-[5px]'>
                    <span class='text-[#f23248]'>ابـــــــــــــــزار</span>
                    <span>مقایـــــسه</span>
                    <span>محصولات</span>
                </div>
                <div class="item border-b border-[#e2efef] line-clamp-1">
                    <span class="line-clamp-1">قیمت</span>
                </div>
                <div class="item border-b border-[#e2efef] line-clamp-1">
                    <span class="line-clamp-1">آخرین بروزرسانی</span>
                </div>
                <div class="item border-b border-[#e2efef] line-clamp-1">
                    <span class="line-clamp-1">آخرین نوسان قیمت</span>
                </div>
                <?php
                if ($list_tax_head_table) {
                    foreach ($list_tax_head_table as $key => $value) { ?>
                        <div class="item border-b border-[#e2efef] line-clamp-1">
                            <span class="line-clamp-1"><?= get_post_by_slug($value['taxonomy']) ?></span>
                        </div>
                <?php }
                } ?>
            </div>
            <div class="grid grid-cols-4 grow a-md:grid-cols-2">
                <?php if (!empty($list)) { ?>
                    <?php foreach ($list as $key => $id) {
                        $list_tax_content_table = get_terms_except_product($id, ['product_producer', 'product_category', 'product_unit_sale']);
                        $get_price_change_info = get_price_change_info($id);
                        $term_first = get_first_taxonomy_term($id, 'product_category');
                        $pic = get_info_shop_page($term_first->term_id, 'compare_pic', '');
                    ?>
                        <div class="box-main box-main-item border-l border-[#e2efef]">
                            <div class='item-title border-b border-[#e2efef] flex flex-col items-center gap-6 relative'>
                                <a href="<?= add_query_arg("remove_id",  $id) ?>">
                                    <i class="icon-close-box1 text-[20px] text-[#f23248] absolute left-6 top-6 a-md:top-1 a-md:left-1"></i>
                                </a>
                                <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'max-w-[50px] max-h-[50px] object-contain']) ?>
                                <a href="<?= get_the_permalink($id) ?>" class='title-product-compare text-[14px] text-[#233564] font-bold line-clamp-2 text-center'>
                                    <?= get_the_title($id) ?>
                                </a>
                            </div>
                            <div class="item border-b border-[#e2efef] line-clamp-1">
                                <?php if ($get_price_change_info->latest_price != 0) { ?>
                                    <div class="flex items-center gap-1">
                                        <span><?= @number_format($get_price_change_info->latest_price) ?></span>
                                        <span>تومان</span>
                                    </div>
                                <?php } else { ?>
                                    <span class='text-[13px] text-[#7f92ab] whitespace-nowrap'>تماس بگیرید</span>
                                <?php } ?>
                            </div>
                            <div class="item border-b border-[#e2efef] line-clamp-1">
                                <div class="flex items-center gap-4">
                                    <?php if ($get_price_change_info->latest_date) { ?>
                                        <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('H:i', $get_price_change_info->latest_date) : "" ?></span>
                                        <span><?= $get_price_change_info->latest_date ? @get_persian_post_date('d . m . Y', $get_price_change_info->latest_date) : "" ?></span>
                                    <?php } else { ?>
                                        ---
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="item border-b border-[#e2efef] line-clamp-1 <?= @$get_price_change_info->price_change ?>">
                                <div class="flex items-center gap-1">
                                    <i class="icon-plus-box text-[20px] text-[#07c97e] a-md:text-[15px]"></i>
                                    <span><?= @$get_price_change_info->price_difference ?></span>
                                    <span>تومان</span>
                                </div>
                            </div>
                            <?php foreach ($list_tax_head_table as $key => $value) {
                                $found_key = array_search($value['taxonomy'], array_column($list_tax_content_table, 'taxonomy'));
                                $meta = '';
                                if ($value['status'] == 1) {
                                    $meta = get_term_meta($list_tax_content_table[$found_key]['term_taxonomy_id'], 'tag_h1', true);
                                }
                            ?>
                                <div class="item border-b border-[#e2efef] line-clamp-1">
                                    <span class="line-clamp-1"><?= $found_key !== false ? !empty($meta) ? $meta : $list_tax_content_table[$found_key]['name'] : '---' ?></span>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (count($_SESSION['compare']) < 4) { ?>
                        <div class="box-main box-main-item border-l border-[#e2efef]">
                            <div class='item-title border-b border-[#e2efef] flex flex-col items-center gap-6 relative'>
                                <input type="text" class='input-search-compare-focus text-[14px] text-[#233564] font-bold bg-[#f6fafb] border border-[#e7f2f2] px-5 py-4 w-full rounded-[8px] focus:outline-none a-md:text-[12px] a-md:px-2' placeholder="انتخاب محصول ...">
                            </div>
                            <div class="item border-b border-[#e2efef] line-clamp-1">
                                ---
                            </div>
                            <div class="item border-b border-[#e2efef] line-clamp-1">
                                ---
                            </div>
                            <div class="item border-b border-[#e2efef] line-clamp-1 <?= @$get_price_change_info->price_change ?>">
                                ---
                            </div>
                            <?php
                            if ($list_tax_head_table) {
                                foreach ($list_tax_head_table as $key => $value) {
                                    $found_key = array_search($value['taxonomy'], array_column($list_tax_content_table, 'taxonomy'));
                                    $meta = '';
                                    if ($value['status'] == 1) {
                                        $meta = get_term_meta($list_tax_content_table[$found_key]['term_taxonomy_id'], 'tag_h1', true);
                                    }
                            ?>
                                    <div class="item border-b border-[#e2efef] line-clamp-1">
                                        ---
                                    </div>
                            <?php }
                            } ?>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="box-main box-main-item border-l border-[#e2efef]">
                        <div class='item-title border-b border-[#e2efef] flex flex-col items-center gap-6 relative'>
                            <div type="text" class='input-search-compare-focus text-[14px] text-[#233564] font-bold bg-[#f6fafb] border border-[#e7f2f2] px-5 py-4 w-full rounded-[8px] focus:outline-none a-md:text-[12px] a-md:px-2'>
                                جست و جو کنید
                            </div>
                        </div>
                        <div class="item border-b border-[#e2efef] line-clamp-1">
                            ---
                        </div>
                        <div class="item border-b border-[#e2efef] line-clamp-1">
                            ---
                        </div>
                        <div class="item border-b border-[#e2efef] line-clamp-1 <?= @$get_price_change_info->price_change ?>">
                            ---
                        </div>
                        <?php
                        if ($list_tax_head_table) {
                            foreach ($list_tax_head_table as $key => $value) {
                                $found_key = array_search($value['taxonomy'], array_column($list_tax_content_table, 'taxonomy'));
                                $meta = '';
                                if ($value['status'] == 1) {
                                    $meta = get_term_meta($list_tax_content_table[$found_key]['term_taxonomy_id'], 'tag_h1', true);
                                }
                        ?>
                                <div class="item border-b border-[#e2efef] line-clamp-1">
                                    ---
                                </div>
                        <?php }
                        } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </main>
    <?php
    if (!empty($list)) {
        $terms = wp_get_post_terms(reset($list), 'product_category');
        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => 8,
            'meta_key'       => 'sales_number',
            'orderby'        => 'meta_value_num',
            'order'          => 'DESC',
            'tax_query'      => array(),
        );
        if (!empty($terms)) {
            foreach ($terms as $key => $value) {
                $args['tax_query'][] = array(
                    'taxonomy' => $value->taxonomy,
                    'field'    => 'term_id',
                    'terms'    => $value->term_id,
                );
            }
        }
        $products_query = new WP_Query($args);
    ?>
        <?php if ($products_query->have_posts()) { ?>
            <div class="overflow-hidden mb-11">
                <main class="container 2xl m-auto">
                    <div class="">
                        <span class='text-[14px] text-[#233564] font-bold mb-5 flex a-md:mb-2'>
                            برخی از محصولات پیشنهادی نسبت به مقایسه های شما</span>
                        <div class="swiper SwiperPopularProduct py-3">
                            <div class="swiper-wrapper">
                                <?php while ($products_query->have_posts()) {
                                    $products_query->the_post();
                                ?>
                                    <?php get_template_part('template-parts/cards/card', 'related-compare') ?>
                                <?php } ?>
                            </div>
                            <div class="swiper-button-prev"><i class="icon-arrrow-right  text-[19px] text-[#a2bcbc]"></i>
                            </div>
                            <div class="swiper-button-next"><i class="icon-arrrow-left text-[19px] text-[#a2bcbc]"></i>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        <?php
            wp_reset_query();
            wp_reset_postdata();
        } ?>
    <?php } ?>


    <?php
    $taxonomy_related_product_2 = get_field("taxonomy_related_product_2", 'option');
    if (!empty($list) && isset($taxonomy_related_product_2) && !empty($taxonomy_related_product_2)) {
        $title_related_product_2 = get_field("title_related_product_2", 'option');
        $terms = wp_get_post_terms(reset($list), $taxonomy_related_product_2);
        $get_first_taxonomy_term = get_first_taxonomy_term(reset($list), 'product_category');
        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => 8,
            'order'          => 'DESC',
            'tax_query'      => array(),
        );
        if (!empty($terms)) {
            foreach ($terms as $key => $value) {
                $args['tax_query'][] = array(
                    'taxonomy' => $value->taxonomy,
                    'field'    => 'term_id',
                    'terms'    => $value->term_id,
                );
            }
        }
        if (isset($get_first_taxonomy_term) && !empty($get_first_taxonomy_term)) {
            $args['tax_query'][] = array(
                'taxonomy' => $get_first_taxonomy_term->taxonomy,
                'field'    => 'term_id',
                'terms'    => $get_first_taxonomy_term->term_id,
            );
        }
        $products_query = new WP_Query($args);
    ?>
        <?php if ($products_query->have_posts()) { ?>
            <div class="overflow-hidden">
                <main class="container 2xl m-auto">
                    <div class="">
                        <?php if (isset($title_related_product_2) && !empty($title_related_product_2)) { ?>
                            <span class='text-[14px] text-[#233564] font-bold mb-5 flex a-md:mb-2'><?= @esc_attr($title_related_product_2) ?></span>
                        <?php } ?>
                        <div class="swiper SwiperPopularProduct py-3">
                            <div class="swiper-wrapper">
                                <?php while ($products_query->have_posts()) {
                                    $products_query->the_post();
                                ?>
                                    <?php get_template_part('template-parts/cards/card', 'related-compare') ?>
                                <?php } ?>
                            </div>
                            <div class="swiper-button-prev"><i class="icon-arrrow-right  text-[19px] text-[#a2bcbc]"></i>
                            </div>
                            <div class="swiper-button-next"><i class="icon-arrrow-left text-[19px] text-[#a2bcbc]"></i>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        <?php } ?>
    <?php } ?>
</div>
<div class="relative box-all-compare-search box-poupup">
    <div class="flex items-center gap-3 pt-4 pb-7 close-box cursor-pointer a-md:pb-5">
        <i class="icon-close-box1 text-[20px] text-[#f23248]"></i>
        <span class="text-[17px] text-[#233564] font-bold">بستن</span>
    </div>
    <form action="" class="box-form-search rounded-xl min-w-[400px] flex items-center justify-between box-search-header pl-3 lx:min-w-0 mb-5">
        <input type="text" class='text-[14px] text-[#a7c1c1] font-bold pr-6 py-4 bg-transparent grow focus:outline-none lx:max-w-[250px] lx:min-w-[250px]' placeholder="جهت افزودن محصول برای مقایسه جست و جو کنید">
        <i class="search-loading"></i>
        <button type="submit" class="w-9 h-9 rounded-lg flex items-center justify-center mr-3"><i class="icon-search text-[13px] text-[#233564]"></i></button>
    </form>
    <div class="box-search-append">
    </div>
</div>
<?php get_footer() ?>