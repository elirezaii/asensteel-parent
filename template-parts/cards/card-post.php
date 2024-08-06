<?php
$term = get_first_taxonomy_term(get_the_ID(), 'category');
?>
<div class="item-post-blog py-[22px] px-5">
    <a href="<?php the_permalink() ?>" class="pic bg-[#eee] rounded-[15px] h-[180px] overflow-hidden mb-7 flex">
        <?= get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'object-cover h-full w-full']) ?>
    </a>
    <a href="<?php the_permalink() ?>" class='text-[18px] text-[#233564] font-bold mb-8 line-clamp-1 a-lg:text-[15px] a-md:mb-4'>
        <?php the_title() ?>
    </a>
    <div class="flex items-stretch gap-2">
        <span data-id="<?php the_ID() ?>" class="favorites-event-post  shadow-bookmark-item-blog bg-[#fff] rounded-lg border border-[#e1efef] flex items-center justify-center h-8 w-9 cursor-pointer">
            <i class="icon-bookmark text-[14px] text-[#233564]"></i>
        </span>
        <?php if (isset($term) && !empty($term)) { ?>
            <a href="<?= get_term_link($term) ?>" class="flex items-center gap-2 bg-[#dcf0e8] rounded-lg text-[13px] text-[#2a5243] px-3">
                <i class="icon-folder1"></i>
                <span class="line-clamp-1"><?= @esc_attr($term->name) ?></span>
            </a>
        <?php } ?>
        <span class='text-[17px] text-[#233564] font-bold gap-2 flex items-center mr-auto ml-3'>
            <?= get_comments_number() ?>
            <i class=" icon-chat3 text-[15px] text-[#233564]"></i>
        </span>
        <span class='text-[17px] text-[#233564] font-bold gap-2 flex items-center'>
            <?= reading_time(get_the_ID()) ?>
            <i class="icon-plus-circle text-[16px] text-[#06e38d]"></i>
        </span>
    </div>
</div>