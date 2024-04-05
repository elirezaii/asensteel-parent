<?php
$term_first_category = get_first_taxonomy_term(get_the_ID(), 'product_category');
$list_experts_swiper = get_info_shop_page($term_first_category->term_id, 'list_experts', 'list_experts_default_shop');
?>
<?php if (isset($list_experts_swiper) && !empty($list_experts_swiper)) { ?>
    <div class="swiper SwiperPopularProduct py-3">
        <div class="swiper-wrapper">
            <?php foreach ($list_experts_swiper as $key => $value) { ?>
                <div class="swiper-slide min-w-[331px] max-w-[331px] ">
                    <?php get_template_part('template-parts/cards/card', 'expert', ['id' => $value]) ?>
                </div>
            <?php } ?>
        </div>
        <div class="swiper-button-prev"><i class="icon-arrrow-right  text-[19px] text-[#a2bcbc]"></i>
        </div>
        <div class="swiper-button-next"><i class="icon-arrrow-left text-[19px] text-[#a2bcbc]"></i>
        </div>
    </div>
<?php
} ?>