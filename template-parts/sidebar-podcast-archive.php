<?php
$data = $args;
$post_id = $data['post_id'];
$prev_post_id_passed = $data['prev_post_special'];
$next_post_id_passed = $data['next_post_special'];
$parts_post_first = get_field("parts", $post_id);
$podcast_media = get_field("podcast_media", $post_id);
?>
<div class="flex items-center justify-center gap-12 mb-20 ml:mb-3 ">
    <a href="<?= $prev_post_id_passed ? add_query_arg('post_id', $prev_post_id_passed) : "#" ?>" class="<?= $prev_post_id_passed ? 'text-[#4e6b6b]' : "text-[#d0e3e3] cursor-default" ?>"><i class="icon-return-right text-[20px]"></i></a>
    <div class="w-[72px] h-[72px] bg-[#eee] rounded-xl overflow-hidden">
        <?= get_the_post_thumbnail($post_id, 'full', ['class' => 'object-cover w-full h-full']) ?>
    </div>
    <a href="<?= $next_post_id_passed ? add_query_arg('post_id', $next_post_id_passed) : "#" ?>" class="<?= $next_post_id_passed ? 'text-[#4e6b6b]' : "text-[#d0e3e3] cursor-default" ?>"><i class="icon-return-left text-[20px]"></i></a>
</div>
<div class="box-audio-index archive relative mb-12 ml:mb-3">
    <div class="flex flex-col absolute -top-[3px] z-10">
        <?php if (isset($parts_post_first) && !empty($parts_post_first)) { ?>
            <span class='text-[13px] text-[#4e6b6b] font-bold'>پادکست شماره
                <?= @esc_attr($parts_post_first) ?></span>
        <?php } ?>
        <span class='text-[16px] text-[#4e6b6b] font-bold line-clamp-1 ml:text-[14px]'>
            <?= get_the_title($post_id) ?>
        </span>
    </div>
    <audio class="player" controls preload="none" <?= $_GET['post_id'] ? 'autoplay' : '' ?>>
        <source src="<?= @$podcast_media['url'] ?>" type="<?= @$podcast_media['mime_type'] ?>" />
    </audio>
</div>
<div class='text-[13px] text-[#4f7272] font-bold leading-[2.1] text-justify mb-12 ml:mb-3 ml:line-clamp-4 ml:leading-[1.8]'>
    <?= get_the_excerpt($post_id) ?>
</div>
<div class="rating-post">
    <div class="flex items-center gap-7 mb-11 ml:mb-3">
        <span class='share-single-event text-[13px] text-[#233564] font-bold flex items-center gap-2 cursor-pointer' data-title="<?= @get_the_title($post_id) ?>" data-url="<?= get_the_permalink($post_id) ?>" data-homeurl="<?php home_url() ?>">
            <i class="icon-share text-[15px]"></i>
            اشتراک
        </span>
        <a href="<?= @esc_attr($podcast_media['url']) ?>" class='text-[13px] text-[#233564] font-bold flex items-center gap-2' rel="noreferrer nofollow noopener" download="">
            <i class="icon-save text-[15px]"></i>
            دانلود
        </a>
        <div class="leading-[1] mr-auto">
            <i class="icon-menu2 text-[18px] text-[#ff6600] pr-2"></i>
            <ins class="text-[40px] text-[#233564] font-bold no-underline avgRating"><?= avg_rating_post($post_id) ?></ins>
            <span class="text-[14px] text-[#b4bdd4] font-bold">/</span>
            <ins class="text-[16px] text-[#233564] font-bold no-underline">5</ins>
        </div>
    </div>
    <div>
        <span class="title-contact text-[14px] text-[#6e8d8d] flex mb-8 ml:mb-3">
            <span>چه امتیازی به این پست و محتوای آن میدهید</span>
        </span>
        <div class="grid grid-cols-3 gap-4 list-item-rating-podcast ml:gap-2 rating-list-text" data-id="<?= @esc_attr($post_id) ?>">
            <span class='item text-[14px] text-[#3e6c6c] font-bold grow py-2 px-1 border border-[#e7f2f2] bg-[#f9fafa] rounded-[9px] text-center cursor-pointer' data-count="5">
                عالی بود
            </span>
            <span class='item text-[14px] text-[#3e6c6c] font-bold grow py-2 px-1 border border-[#e7f2f2] bg-[#f9fafa] rounded-[9px] text-center cursor-pointer' data-count="4">
                متوسط بود
            </span>
            <span class='item text-[14px] text-[#3e6c6c] font-bold grow py-2 px-1 border border-[#e7f2f2] bg-[#f9fafa] rounded-[9px] text-center cursor-pointer' data-count="3">بد
                بود</span>
        </div>
    </div>
</div>