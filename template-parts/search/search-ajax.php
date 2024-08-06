<?php
if (!isset($args['search']) && empty($args['search']))
    return;
$search = $args['search'];

/* $args_term = array(
    'taxonomy' => 'product_category',
    'orderby' => 'name',
    'order' => 'ASC',
    'hide_empty' => false,
    'search' => sanitize_text_field($search),
    'number' => 7,
);
$term_query = new WP_Term_Query($args_term);
*/

$args_product = [
    'post_type' => 'product',
    'post_status' => 'publish',
    'posts_per_page' => 5,
    'order' => 'DESC',
    'orderby' => 'date',
    's' => sanitize_text_field($search),
];
$query_product = new WP_Query($args_product);

$args_producer = array(
    'taxonomy' => array('product_producer', 'product_category'),
    'orderby' => 'name',
    'order' => 'ASC',
    'hide_empty' => false,
    'search' => sanitize_text_field($search),
    'number' => 8,
);
$query_producer = new WP_Term_Query($args_producer);
?>
<?php
if ($query_producer->get_terms()) {
?>
    <div class="mb-8">
        <div class="title-special-content overflow-hidden flex items-center mb-4">
            <span class='text-[14px] text-[#618989] font-bold bg-white z-10 pl-4'>دسته بندی
                ها</span>
        </div>
        <div class="grid grid-cols-2 gap-x-1 gap-y-2">
            <?php foreach ($query_producer->get_terms() as $term) {
            ?>
                <a href="<?= get_term_link($term->term_id) ?>" class='text-[14px] text-[#233564] font-bold px-4 py-2 bg-[#f4f8f8] rounded-[10px] text-center'>
                    <span class="line-clamp-1"><?= @esc_attr($term->name) ?></span>
                </a>
            <?php } ?>
        </div>
    </div>
<?php } ?>
<?php if ($query_product->have_posts()) { ?>
    <div class="mb-8">
        <div class="title-special-content overflow-hidden flex items-center mb-4">
            <span class='text-[14px] text-[#618989] font-bold bg-white z-10 pl-4'>
                محصولات
            </span>
        </div>
        <ul class="list-product-search">
            <?php while ($query_product->have_posts()) {
                $query_product->the_post(); ?>
                <li>
                    <a href="<?php the_permalink() ?>" class='text-[14px] text-[#233564] font-bold py-[10px] border-b border-[#e5f1f1] flex items-center justify-between'>
                        <span class="line-clamp-1"><?php the_title() ?></span>
                        <i class="icon-arrrow-left text-[7px] text-[#b8cece] transition-3s"></i>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>
<?php
    wp_reset_postdata();
    wp_reset_query();
}
?>