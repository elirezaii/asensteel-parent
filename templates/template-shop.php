<?php
$current_term = get_queried_object();
if ($current_term) {
    $faqs = get_field("faqs", "term_" . $current_term->term_id);
    if ($current_term->taxonomy == 'product_category') {
        $list_producer = get_product_producer_category($current_term->term_id);
        $term_head_name = $current_term->name;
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
?>
<?php get_header(); ?>
<div class="bg-[#f7f8fa]">
    <div class="container 2xl flex gap-8 py-12 lg:flex-col 2xl:flex-wrap ">
        <div class="min-w-[245px] max-w-[245px] flex flex-col lg:max-w-full sidebar">
            <div class="sticky top-2 flex flex-col">
                <?php get_template_part('template-parts/sidebar/widget', 'access-main') ?>
                <?php get_template_part('template-parts/sidebar/widget', 'fillter-archive', ['list_producer' => $list_producer]) ?>
            </div>
        </div>
        <div class="flex-grow overflow-hidden md:grow-0 md:w-full lg:max-w-full 2xl:max-w-[70%]">
            <div class="bg-[#b7bfcd1a] p-5 Breadcrumb rounded-xl mb-8 flex items-center justify-between lg:flex-col lg:gap-4">
                <nav class="woocommerce-breadcrumb whitespace-nowrap tab:overflow-auto tab:pb-4">
                    <?= custom_display_breadcrumb() ?>
                </nav>
                <div class="box-search-archive">
                    <input name="search" value="<?= @esc_attr($search)  ?>" type="text" placeholder="نام محصول ، کارخانه و یا دسته بندی را جستجو کنید ..." class='text-[12px] text-[#98a5b8] font-bold bg-transparent border-r border-[#e3e7ed] focus:outline-none min-w-[250px] pr-6 lg:border-none lg:pr-0'>
                </div>
            </div>
            <?php if (isset($list_producer) && !empty($list_producer) && count($list_producer) > 1) { ?>
                <div class="bg-[#ffffff] rounded-xl shadow-[0px_2px_0px_0px_#DDE4ED80] border-b border-[#e9edf3] p-7 pt-2 pb-0 mb-8 sticky top-0">
                    <div class="swiper swiperCatProductTab SwiperAccessTableCatLevel">
                        <div class="swiper-wrapper">
                            <?php foreach ($list_producer as $key => $value) { ?>
                                <div class="swiper-slide w-max">
                                    <span class='text-[13px] text-[#9ba5b4] font-bold flex py-5 cursor-pointer item <?= $key == 0 ? 'active' : '' ?>' data-id="<?= @$value->producer_id ?>">
                                        <?= @$value->producer_name ?>
                                    </span>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="flex items-center justify-center gap-1 absolute left-0 top-1/2 -translate-y-1/2 z-20 bg-[#fff] pr-5 border-r border-[#e9edf3] shadow-[0px_0px_13px_12px_#fff] leading-none">
                            <div class="swiper-button-next "><i class="icon-arrow-s-l text-[21px] text-[#f03147]"></i>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <div class="AllListPriceCatLevel" data-categoryid="<?= $current_term->term_id ?>">
                <?php foreach ($list_producer as $key => $item_producer) { ?>

                    <div class="ItemTableCatLevel mb-10" data-name="<?= @$item_producer->producer_name ?>" data-producerid="<?= @$item_producer->producer_id ?>">
                        <?php
                        if ($key <= 8) {
                        ?>
                            <?php get_template_part('template-parts/cards/card', 'table', array(
                                'current_term'     => $current_term,
                                'item_producer'    =>    $item_producer
                            )) ?>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>

            <?php if ($current_term && $current_term->description !== '') { ?>
                <div class="border border-[#e0e5ed] bg-[#f7f8fa] rounded-2xl px-7 py-10 box-des-footer-js">
                    <span class='text-[13px] text-[#6f7d91] font-bold flex mb-6'><?= single_term_title() ?></span>
                    <div class='content-post text-[12px] text-[#a9b2bf] font-bold leading-[2] text-justify mb-7 des-js overflow-hidden transition-s' data-height="120">
                        <?= term_description() ?>
                    </div>
                    <span class="flex items-center gap-3 text-[12px] text-[#6f7d91] font-bold cursor-pointer show-more-js">
                        <span>مشاهده بیشتر</span>
                        <i class="icon-arrow-btn-s text-[#f03147] text-[8px]"></i>
                    </span>
                </div>
            <?php } ?>
        </div>
        <div class="min-w-[380px] max-w-[380px] lg:max-w-full 2xl:min-w-full 2xl:max-w-full">
            <div class="sticky top-2 flex flex-col">
                <?php get_template_part('template-parts/sidebar/widget', 'chart'); ?>
                <?php get_template_part('template-parts/sidebar/widget', 'cart'); ?>
                <?php get_template_part('template-parts/sidebar/widget', 'experts-red'); ?>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>