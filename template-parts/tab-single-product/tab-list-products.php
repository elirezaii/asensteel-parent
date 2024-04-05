<?php
$terms = wp_get_post_terms(get_the_ID(), 'product_category');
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
<?php
    wp_reset_query();
    wp_reset_postdata();
} ?>