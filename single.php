<?php
$term_first = get_first_taxonomy_term(get_the_ID(), 'category');
$get_the_author = get_the_author();
$terms = wp_get_post_terms(get_the_ID(), 'category');
$args = array(
    'post_type' => get_post_type(),
    'category__in' => $term_ids,
    'posts_per_page' => 6,
    'post__not_in' => [get_the_ID()]
);
$related_posts = new WP_Query($args);
$banner_single_blog = get_field("banner_single_blog", 'option');
$banner_single_blog_2 = get_field("banner_single_blog_2", 'option');
if (!is_singular('video')) {
    $related_post_single_blog = get_field("related_post_single_blog", 'option');
} else {
    $related_post_single_blog = get_field("related_post_single_video", 'option');
}
?>
<?php get_header() ?>
<main class="container 2xl m-auto ">
    <div class="max-w-[830px] min-w-[830px] m-auto py-12 2xl:m-0 2xl:mr-36 2xl:max-w-[65%] 2xl:min-w-[65%] a-xl:max-w-full a-xl:min-w-full a-xl:mr-0 a-md:py-8 a-md:pt-6">
        <nav aria-label="breadcrumbs" class="rank-math-breadcrumb">
            <?= custom_display_breadcrumb() ?>
        </nav>
        <span class='text-[30px] text-[#213770] font-black mb-12 line-clamp-1 a-xl:mb-4 a-md:text-[20px]'>
            <?php the_title() ?>
        </span>
        <?php if (!is_singular('video')) { ?>
            <?= get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'mb-14 rounded-[25px] h-[470px] w-full object-cover overflow-hidden a-xl:mb-5 tab:h-48']) ?>
        <?php } else {
            $video_media = get_field("video_media");
        ?>
            <div class="box-video-index single-video mb-14 a-xl:mb-5 rounded-[25px] overflow-hidden">
                <video class="player-video h-[470px] w-full object-cover tab:h-48" controls poster="<?= get_the_post_thumbnail_url() ?>" preload="none">
                    <source src="<?= @$video_media['url'] ?>" type="<?= @$video_media['mime_type'] ?>" />
                </video>
            </div>
        <?php } ?>
        <div class="flex items-center gap-7 mb-14 a-xl:mb-3 flex-wrap a-md:grid a-md:grid-cols-2 a-md:gap-2">
            <?php if (isset($term_first) && !empty($term_first)) { ?>
                <a href="<?= get_term_link($term_first) ?>" class='text-[13px] text-[#7d9e9e] font-bold flex items-center gap-3 a-md:rounded-[7px] a-md:bg-[#fafafa] a-md:px-4 a-md:py-2'>
                    <i class="icon-folder1 text-[15px] text-[#a3c0c0]"></i>
                    <?= @esc_attr($term_first->name) ?>
                </a>
            <?php } ?>
            <span class='text-[13px] text-[#7d9e9e] font-bold flex items-center gap-3 a-md:rounded-[7px] a-md:bg-[#fafafa] a-md:px-4 a-md:py-2'>
                <i class="icon-user text-[15px] text-[#a3c0c0]"></i>
                <?= @esc_attr($get_the_author) ?>
            </span>
            <span class='text-[13px] text-[#7d9e9e] font-bold flex items-center gap-3 a-md:rounded-[7px] a-md:bg-[#fafafa] a-md:px-4 a-md:py-2'>
                <i class="icon-calendar text-[15px] text-[#a3c0c0]"></i>
                <?= get_the_date('d . m . Y', get_the_ID()) ?>
            </span>
            <span class='text-[13px] text-[#7d9e9e] font-bold flex items-center gap-3 a-md:rounded-[7px] a-md:bg-[#fafafa] a-md:px-4 a-md:py-2'>
                <i class="icon-chat1 text-[15px] text-[#a3c0c0]"></i>

                <?= get_comments_number() == 0 ? 'بدون دیدگاه' : 'دیدگاه' . get_comments_number() ?>
            </span>
            <?php if (!is_singular('video')) { ?>
                <span class='text-[13px] text-[#92acac] font-bold flex items-center gap-3 mr-auto a-md:hidden'>
                    تایم مطالعه
                    <ins class='text-[19px] text-[#7d9e9e] font-bold'><?= reading_time(get_the_ID()) ?></ins>
                </span>
                <?php } else {
                $time = get_field("time");
                if (!empty($time)) {
                ?>
                    <span class='text-[13px] text-[#92acac] font-bold flex items-center gap-3 mr-auto a-md:hidden'>
                        زمان ویدیو
                        <ins class='text-[15px] text-[#7d9e9e] font-bold'><?= @esc_attr($time) ?></ins>
                    </span>
            <?php }
            } ?>
        </div>
        <div class="flex flex-col relative">
            <div class="sticky top-3 a-xl:relative a-xl:top-0">
                <div class="pl-11 absolute box-table-contents-sticky right-0 translate-x-full a-xl:relative a-xl:translate-x-0 a-xl:p-0 a-xl:m-0 a-xl:hidden">
                    <div class="list-access-single-blog flex flex-col items-end mb-10 a-xl:flex-row">
                        <a href="#CommentTop" class="item flex items-center gap-5 text-[14px] text-[#233564] cursor-pointer">
                            <span class="title">دیدگاه ها</span>
                            <i class='icon-chat2 text-[17px]'></i>
                        </a>
                        <a href="#SocialMedia" class="item flex items-center gap-5 text-[14px] text-[#233564] cursor-pointer">
                            <span class="title">اشتراک گذاری</span>
                            <i class='icon-share text-[17px]'></i>
                        </a>
                        <span class="item flex items-center gap-5 text-[14px] text-[#233564] cursor-pointer favorites-event-post" data-id="<?php the_ID() ?>">
                            <span class="title">علاقه مندی ها</span>
                            <i class='icon-bookmark text-[17px]'></i>
                        </span>
                        <span class="item flex items-center gap-5 text-[14px] text-[#233564] cursor-pointer PrintContentPost">
                            <span class="title">چاپ مقاله</span>
                            <i class='icon-save text-[17px]'></i>
                        </span>
                    </div>
                    <div class="flex flex-col gap-4 items-end increace_font_size_post">
                        <i class="icon-plus-circle text-[19px] text-[#233564] cursor-pointer plus" onclick="this.parentNode.querySelector('input[type=number]').stepUp(1)"></i>
                        <input class="quantity hidden" min="10" max="19" name="quantity" value="14" type="number">
                        <i class="icon-minus-circle text-[19px] text-[#233564] cursor-pointer minus" onclick="this.parentNode.querySelector('input[type=number]').stepDown(1)"></i>
                    </div>
                </div>
                <?php do_action('single_help_post_2'); ?>
            </div>
            <div class="content-post" id="mySection">
                <?= get_the_excerpt() ?>
            </div>
            <?php do_action('single_help_post'); ?>
            <div class="content-post content-post-main">
                <?php the_content() ?>
            </div>
        </div>
        <?php get_template_part('template-parts/rating-share') ?>
        <?php if (isset($terms) && !empty($terms)) { ?>
            <div class="mb-12 flex items-start gap-7 a-sm:gap-3 a-sm:mb-6">
                <div class="hot-box mt-[2px]">
                    <i class="icon-hot text-[17px] text-white"></i>
                </div>
                <ul class="flex flex-wrap items-center gap-4 a-md:gap-1">
                    <?php foreach ($terms as $key => $value) { ?>
                        <li>
                            <a href="<?= @get_term_link($value) ?>" class='text-[13px] text-[#233564] font-bold bg-[#e8f2f2] rounded-[9px] flex items-center gap-[6px] px-[10px] py-[7px] whitespace-nowrap'>
                                <i class='icon-hashtag text-[17px] a-sm:text-[12px]'></i>
                                <?= @esc_attr($value->name) ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
        <?php if (!is_singular('video') && isset($banner_single_blog) && !empty($banner_single_blog)) { ?>
            <div class="banner mb-20 a-xl:mb-9">
                <?= @wp_get_attachment_image($banner_single_blog, 'full', false, ['class' => 'rounded-[22px] w-full']) ?>
            </div>
        <?php } ?>
        <?php if ($related_posts->have_posts()) { ?>
            <div class="mb-20 a-sm:mb-10">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-8 a-sm:mb-4">
                    <?php if (isset($related_post_single_blog['title']) && !empty($related_post_single_blog['title'])) { ?>
                        <span class='text-[16px] text-[#233564] font-bold a-sm:text-[14px]'>
                            <?= @esc_attr($related_post_single_blog['title']) ?>
                        </span>
                    <?php } ?>
                    <?php if (!empty($related_post_single_blog['link']['url']) && !empty($related_post_single_blog['link']['title'])) { ?>
                        <a href="<?= @esc_attr($related_post_single_blog['link']['url']) ?>" target="<?= @esc_attr($related_post_single_blog['link']['target']) ?>" class="text-[14px] text-[#233564] font-bold flex items-center gap-3">
                            <?= @esc_attr($related_post_single_blog['link']['title']) ?>
                            <svg width="26" height="15">
                                <use xlink:href="#arrow-ic"></use>
                            </svg>
                        </a>
                    <?php } ?>
                </div>
                <div class="swiper swiperRelatedPost">
                    <div class="swiper-wrapper">
                        <?php while ($related_posts->have_posts()) {
                            $related_posts->the_post();
                            $term_first_r = get_first_taxonomy_term(get_the_ID(), 'category');
                        ?>
                            <div class="swiper-slide w-max pl-[22px] border-l border-[#deecec] ">
                                <div class="items w-[245px]">
                                    <a href="<?php the_permalink() ?>" class="rounded-[15px] bg-[#f6fafa] overflow-hidden relative h-[150px] mb-9 flex">
                                        <?= get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'w-full h-full object-cover']) ?>
                                    </a>
                                    <?php if (isset($term_first_r->name) && !empty($term_first_r->name)) { ?>
                                        <a href="<?= @get_term_link($term_first_r) ?>" class="flex items-center gap-3 text-[13px] text-[#7d9e9e] mb-3">
                                            <i class="icon-folder1 text-[15px] text-[#c2dada]"></i>
                                            <?= @esc_attr($term_first_r->name) ?>
                                        </a>
                                    <?php } ?>
                                    <a href="#" class='title transition-3s text-[15px] text-[#4e6b6b] font-bold line-clamp-1 mb-6'>نوسانات
                                        <?php the_title() ?>
                                    </a>
                                    <div class='content transition-3s text-[13px] text-[#8ba5a5] font-bold line-clamp-4 leading-[2.1] text-justify'>
                                        <?= get_the_excerpt() ?>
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
        <?php if (!is_singular('video') && isset($banner_single_blog_2) && !empty($banner_single_blog_2)) { ?>
            <div class="banner mb-20 a-xl:mb-9">
                <?= @wp_get_attachment_image($banner_single_blog_2, 'full', false, ['class' => 'rounded-[22px] w-full']) ?>
            </div>
        <?php } ?>
        <div id="CommentTop">
            <?= comments_template() ?>
        </div>
    </div>
</main>
<?php get_footer() ?>