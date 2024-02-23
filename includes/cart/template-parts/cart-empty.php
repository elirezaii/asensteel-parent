<?php
$pic_cart_empty = get_field("pic_cart_empty", "option");
$title_cart_empty = get_field("title_cart_empty", "option");
$link_cart_empty = get_field("link_cart_empty", "option");
?>
<div class="bg-white rounded-xl shadow-[0px_2px_0px_0px_#DDE4ED80]">
    <div class="flex items-center justify-center p-7 min-h-[550px] tab:min-h-0">
        <div class="flex items-center justify-center flex-col gap-14">
            <img src="<?= THEME_URL ?>/assets/img/cart-empty.png" alt="" class="max-h-52">
            <?= @wp_get_attachment_image($pic_cart_empty, 'full') ?>
            <div class="flex flex-col items-end gap-7">
                <?php if (isset($title_cart_empty) && !empty($title_cart_empty)) { ?>
                    <span class='text-[33px] text-[#d0d9e5] font-bold tab:text-[22px]'>
                        <?= @esc_attr($title_cart_empty) ?>
                    </span>
                <?php } ?>
                <?= generate_link($link_cart_empty, 'text-[14px] text-[#2a5caa] font-bold flex items-center gap-4', 'icon-arrow-s-l text-[#f03147] text-[20px]') ?>
            </div>
        </div>
    </div>
</div>