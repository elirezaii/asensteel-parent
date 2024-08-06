<?php
$term = get_first_taxonomy_term(get_the_ID(), 'video_category');
$time = get_field("time");
?>
<div class="">
    <a href="<?php the_permalink() ?>" class="bg-[#f6fafa] rounded-[22px] h-[303px] overflow-hidden relative mb-6 flex a-md:h-[220px] a-md:mb-2">
        <?= the_post_thumbnail('full', ['class' => 'w-full h-full object-cover']) ?>
        <?php if (isset($time) && !empty($time)) { ?>
            <span class="absolute right-2 bottom-4 bg-[#030b1f] bg-opacity-70 rounded-[9px] text-[13px] text-[#ffffff]  min-w-[48px] px-1 py-1 text-center">
                <?= @esc_attr($time) ?>
            </span>
        <?php } ?>
    </a>
    <a href="<?php the_permalink() ?>" class='text-[19px] text-[#233564] font-bold mb-2 line-clamp-1 a-md:text-[16px] a-md:mb-1'><?php the_title() ?></a>
    <div class="flex items-center gap-[26px]">
        <div class="flex items-center gap-1">
            <ins class='text-[15px] text-[#7d9e9e] font-bold'><?= count_post_views(get_the_ID()); ?></ins>
            <span class='text-[13px] text-[#7d9e9e] font-bold'>بازدید</span>
        </div>
        <?php if (isset($term->term_id) && !empty($term->term_id)) { ?>
            <a href="<?= get_term_link($term) ?>" class='text-[13px] text-[#7d9e9e] font-bold'><?= @$term->name ?></a>
        <?php } ?>
        <span class='text-[14px] text-[#7d9e9e] font-bold'><?= get_the_date('d . m . Y', get_the_ID()) ?></span>
    </div>
</div>