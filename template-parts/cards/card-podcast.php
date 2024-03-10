<?php
$parts = get_field("parts", get_the_ID());
?>
<li class="item rounded-[16px] border border-[#e7f2f2] bg-white p-5 pl-10 flex items-stretch gap-9 ml:px-4 ml:py-4 ml:gap-3 <?= $_GET['post_id'] == get_the_ID() ? 'active' : '' ?>">
    <div class="w-[51px] h-[51px] bg-[#93adad] rounded-[9px] overflow-hidden">
        <?= get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'object-cover w-full h-full']) ?>
    </div>
    <div class="flex flex-col justify-between">
        <div class="flex items-center gap-8 ml:gap-4">
            <?php if (isset($parts) && !empty($parts)) { ?>
                <span class='text-[12px] text-[#97b6b6] font-bold'>پادکست شماره
                    <?= @esc_attr($parts) ?></span>
            <?php } ?>
            <span class='text-[12px] text-[#97b6b6] font-bold'><?= get_the_date('d . m . Y', get_the_ID()) ?></span>
        </div>
        <a href="<?php the_permalink() ?>" class='text-[16px] text-[#233564] font-bold line-clamp-1 ml:text-[13px]'>
            <?php the_title() ?>
        </a>
    </div>
    <a href="<?= add_query_arg('post_id', get_the_ID()) ?>" class="mr-auto text-[14px] text-[#9eb6b6] flex items-center gap-6 cursor-pointer ml:text-[13px]">
        <span class="ml:hidden">پخش پادکست</span>
        <i class="icon-play text-[17px] text-[#c2d8d8]"></i>
    </a>
</li>