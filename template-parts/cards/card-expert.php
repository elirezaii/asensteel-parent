<?php
$value = $args['id'];
$user = get_userdata($value);
$internal_number = get_field('internal_number', 'user_' . $value);
$phone_number = get_field('phone_number', 'user_' . $value);
$button_call_number = get_field('button_call_number', 'user_' . $value);
$first_communication = get_field('first_communication', 'user_' . $value);
$two_communication = get_field('two_communication', 'user_' . $value);
$pic = get_field('pic', 'user_' . $value);
$categories = get_field('categories', 'user_' . $value);
$expert_post_type = get_field('expert_post_type', 'user_' . $value);
?>
<div class="ml-[4px] border border-[#e8f1f1] rounded-[22px] px-4 py-9 flex items-stretch justify-between gap-1 item-expert-archive tab:py-6 <?= is_singular() ? "px-6 ml-[0px]" : "px-4" ?>">
    <div class="flex flex-col items-start">
        <a href="<?= $expert_post_type ? get_the_permalink($expert_post_type) : "#" ?>" class="text-[16px] text-[#6f9292] font-bold mb-1 line-clamp-1">
            <?= @esc_attr($user->display_name) ?>
        </a>
        <?php if (isset($categories) && !empty($categories)) { ?>
            <ul class="flex items-center gap-2">
                <?php foreach ($categories as $key => $item) {
                    $term = get_term($item);
                    if ($term->name && $key < 1) {
                ?>
                        <li>
                            <a href="<?= get_term_link($item) ?>" class='text-[13px] text-[#839f9f] font-bold line-clamp-1'><?= @esc_attr($term->name); ?></a>
                        </li>
                <?php }
                } ?>
            </ul>
        <?php } ?>
        <a href="<?= @esc_attr($phone_number['url']) ?>" rel="nofollow" class='text-[19px] text-[#6f9292] font-bold mt-auto'>
            <?= @title_generator($phone_number['title']) ?>
        </a>
        <a href="<?= @esc_attr($internal_number['url']) ?>" rel="nofollow" class='text-[17px] text-[#ffffff] font-bold bg-[#29cd8d] rounded-md flex items-center justify-between px-1 min-w-[83px] leading-[1] pt-[3px] pb-[2px] shadow-[0px_11px_11px_-9px_#29cd8d] <?= is_singular() ? "bg-[#0af399]" : "bg-[#29cd8d]" ?>'>
            <span class='text-[12px]'>داخلی</span>
            <span><?= @esc_attr($internal_number['title']) ?></span>
        </a>
    </div>
    <?php if (isset($pic) && !empty($pic)) { ?>
        <div class="min-w-[100px] max-w-[100px] max-h-[120px]">
            <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'mix-blend-darken object-contain h-full']) ?>
        </div>
    <?php } ?>

    <div class="flex flex-col gap-3">
        <a href="<?= @esc_attr($button_call_number['url']) ?>" rel="nofollow" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-10 transition-3s text-[#bed8d8] hover:text-[#233564]"><i class="icon-call1 text-[15px]"></i></a>
        <a href="<?= @esc_attr($two_communication['url']) ?>" rel="nofollow" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-7 transition-3s text-[#bed8d8] hover:text-[#28ce8e]"><i class="icon-whatsapp1 text-[15px]"></i></a>
        <a href="<?= @esc_attr($first_communication['url']) ?>" rel="nofollow" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-7 transition-3s text-[#bed8d8] hover:text-[#23c6cf]"><i class="icon-telegram1 text-[15px]"></i></a>

    </div>
</div>