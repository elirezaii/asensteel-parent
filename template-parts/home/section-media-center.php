<?php
$blog = get_sub_field("blog");
$podcast = get_sub_field("podcast");
$video = get_sub_field("video");
$args  = array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'order'          => 'DESC',
    'post_status'    => 'publish',
);
if ($blog['type'] == 'selected') {
    $args['post__in'] = $blog['selected'];
}
if ($blog['type'] == 'category') {
    $args['cat'] = $blog['category'];
}
$the_query_post = new WP_Query($args);

//podcast
$args_podcast  = array(
    'post_type'      => 'podcast',
    'posts_per_page' => 3,
    'order'          => 'DESC',
    'post_status'    => 'publish',
);
if ($podcast['type'] == 'selected') {
    $args_podcast['post__in'] = $podcast['selected'];
}
if ($podcast['type'] == 'category') {
    $args_podcast['cat'] = $podcast['category'];
}
$the_query_podcast = new WP_Query($args_podcast);


//video
$args_video  = array(
    'post_type'      => 'video',
    'posts_per_page' => 3,
    'order'          => 'DESC',
    'post_status'    => 'publish',
);
if (isset($video['video']) && !empty($video['video'])) {
    $args_video['post__not_in'] = [$video['video']];
}
$the_query_video = new WP_Query($args_video);
?>
<section class="section-base section-media">
    <div class="flex items-stretch gap-7 a-sxl:grid a-sxl:grid-cols-2 a-md:grid-cols-1">
        <?php if ($the_query_post->have_posts()) { ?>
            <div class="min-w-[564px] max-w-[564px] a-sxl:max-w-full a-sxl:min-w-full">
                <div class="flex items-center justify-between mb-7 a-md:mb-4">
                    <?php if (isset($blog['title']) && !empty($blog['title'])) { ?>
                        <span class="flex items-center gap-3 text-[14px] text-[#233564] font-bold">
                            <i class="icon-edit1 text-[#233564] text-[17px]"></i>
                            <?= @esc_attr($blog['title']) ?>
                        </span>
                    <?php } ?>
                    <?php if (!empty($blog['link']['url']) && !empty($blog['link']['title'])) { ?>
                        <a href="<?= @esc_attr($blog['link']['url']) ?>" target="<?= @esc_attr($blog['link']['target']) ?>" class='text-[13px] text-[#233564] font-bold'>
                            <?= @esc_attr($blog['link']['title']) ?>
                        </a>
                    <?php } ?>
                </div>
                <ul class="list-item-blog-index flex flex-col gap-5 a-md:gap-3">
                    <?php while ($the_query_post->have_posts()) {
                        $the_query_post->the_post(); ?>
                        <li class="item-first-blog relative rounded-[14px] overflow-hidden h-[150px]">
                            <a href="<?php the_permalink() ?>" class="absolute left-0 right-0 top-0 bottom-0 opacity-0 z-20"><?php the_title() ?></a>
                            <?= get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'w-full h-full object-cover']) ?>
                            <span class='text-[17px] text-[#ffffff] font-bold absolute left-5 top-4 flex items-center gap-2 leading-[1]'>
                                <?= reading_time(get_the_ID()) ?>
                                <i class="icon-list-check text-[14px] text-[#00ff9c]"></i>
                            </span>
                            <div class="absolute top-1/2 right-1/2 translate-x-1/2 -translate-y-1/2 w-[80%] title">
                                <span class='text-[19px] text-[#ffffff] font-bold line-clamp-1 text-center a-md:text-[16px]'>
                                    <?php the_title() ?>
                                </span>
                                <div class='text-[13px] text-[#a1a4ac] font-bold line-clamp-2 text-center leading-[2] excerpt'>
                                    <?= get_the_excerpt() ?>
                                </div>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        <?php
            wp_reset_postdata();
            wp_reset_query();
        } ?>
        <?php if ($the_query_podcast->have_posts()) {
            $i = 0;
            $j = 0; ?>
            <div class="min-w-[293px] max-w-[293px] flex flex-col a-sxl:max-w-full a-sxl:min-w-full">
                <div class="flex items-center justify-between mb-7 a-md:mb-4">
                    <?php if (isset($podcast['title']) && !empty($podcast['title'])) { ?>
                        <span class="flex items-center gap-3 text-[14px] text-[#233564] font-bold">
                            <i class="icon-podcast text-[#233564] text-[17px]"></i>
                            <?= @esc_attr($podcast['title']) ?>
                        </span>
                    <?php } ?>
                    <?php if (!empty($podcast['link']['url']) && !empty($podcast['link']['title'])) { ?>
                        <a href="<?= @esc_attr($podcast['link']['url']) ?>" target="<?= @esc_attr($podcast['link']['target']) ?>" class='text-[13px] text-[#233564] font-bold'>
                            <?= @esc_attr($podcast['link']['title']) ?>
                        </a>
                    <?php } ?>
                </div>
                <div class="box-podcast bg-white rounded-xl grow py-8 px-6" data-tabindex="podcast">
                    <div class="tab-content overflow-hidden mb-9">
                        <?php while ($the_query_podcast->have_posts()) {
                            $the_query_podcast->the_post();
                            $podcast_media = get_field("podcast_media", get_the_ID());
                            $parts = get_field("parts", get_the_ID());
                        ?>
                            <div class="items-tab-content items-center <?= $i == 0 ? 'active' : '' ?>" data-tabc="podcast_<?= @$i ?>" data-parent="podcast">
                                <div class="w-[72px] h-[72px] bg-[#eee] m-auto rounded-xl mb-12 overflow-hidden">
                                    <?= get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'object-cover w-full h-full']) ?>
                                </div>
                                <div class="box-audio-index relative">
                                    <div class="flex flex-col absolute -top-[3px] z-10">
                                        <?php if (isset($parts) && !empty($parts)) { ?>
                                            <span class='text-[13px] text-[#537272] font-bold'>پادکست شماره
                                                <?= @esc_attr($parts) ?></span>
                                        <?php } ?>
                                        <span class='text-[14px] text-[#233564] font-bold line-clamp-1'>
                                            <?php the_title() ?>
                                        </span>
                                    </div>
                                    <audio class="player" preload="none" controls>
                                        <source src="<?= @$podcast_media['url'] ?>" type="<?= @$podcast_media['mime_type'] ?>" />
                                    </audio>
                                </div>
                            </div>
                        <?php $i++;
                        } ?>
                    </div>
                    <ul class="tab-title flex flex-col gap-3">
                        <?php while ($the_query_podcast->have_posts()) {
                            $the_query_podcast->the_post();
                            $parts = get_field("parts", get_the_ID());
                        ?>
                            <li class="text-[13px] text-[#233564] font-bold flex items-center justify-between gap-4 cursor-pointer tab <?= $j == 0 ? 'active' : '' ?>" data-tab="podcast_<?= @$j ?>" data-parent="podcast">
                                <?php if (isset($parts) && !empty($parts)) { ?>
                                    <span class="whitespace-nowrap">شماره <?= @esc_attr($parts) ?></span>
                                <?php } ?>
                                <span class="line-clamp-1">
                                    <?php the_title() ?>
                                </span>
                            </li>
                        <?php $j++;
                        } ?>
                    </ul>
                </div>
            </div>
        <?php
            wp_reset_postdata();
            wp_reset_query();
        } ?>
        <?php if (isset($video['video']) && !empty($video['video'])) {
            $id_video = $video['video'];
            $video_media = get_field("video_media", $id_video);
        ?>
            <div class="grow box-content flex flex-col col-span-2 a-md:col-span-1">
                <div class="flex items-center justify-between mb-7 a-md:mb-4">
                    <?php if (isset($video['title']) && !empty($video['title'])) { ?>
                        <span class="flex items-center gap-3 text-[14px] text-[#233564] font-bold">
                            <i class="icon-paly-box text-[#233564] text-[17px]"></i>
                            <?= @esc_attr($video['title']) ?>
                        </span>
                    <?php } ?>
                    <?php if (!empty($video['link']['url']) && !empty($video['link']['title'])) { ?>
                        <a href="<?= @esc_attr($video['link']['url']) ?>" target="<?= @esc_attr($video['link']['target']) ?>" class='text-[13px] text-[#233564] font-bold'>
                            <?= @esc_attr($video['link']['title']) ?>
                        </a>
                    <?php } ?>

                </div>
                <div class="box-video-index rounded-xl overflow-hidden grow a-sxl:max-h-[400px]">
                    <video class="player-video w-full h-full object-cover" controls poster="<?= get_the_post_thumbnail_url($id_video) ?>" preload="none">
                        <source src="<?= @$video_media['url'] ?>" type="<?= @$video_media['mime_type'] ?>" />
                    </video>
                    <ul class="list-items flex flex-col gap-6 absolute top-1/2 right-[11%] -translate-y-1/2 max-w-[55%] ml:right-4 ml:gap-3 ml:mt-4">
                        <li class='text-[14px] text-[#b5b8bf] font-bold ml:text-[14px] active'>
                            <a class="line-clamp-1" href="<?php the_permalink() ?>"><?= get_the_title($video['video']) ?></a>
                        </li>
                        <?php if ($the_query_video->have_posts()) {
                            while ($the_query_video->have_posts()) {
                                $the_query_video->the_post(); ?>
                                <li class='text-[14px] text-[#b5b8bf] font-bold ml:text-[14px] active'>
                                    <a class="line-clamp-1" href="<?php the_permalink() ?>"><?= get_the_title() ?></a>
                                </li>
                        <?php }
                            wp_reset_postdata();
                            wp_reset_query();
                        } ?>
                    </ul>
                    <i class="icon-aparat1 aparat-label absolute top-7 right-6 z-10 text-[27px] text-white"></i>
                </div>
            </div>
        <?php } ?>
    </div>
</section>