<?php
$call_mobile = get_field("call_mobile", 'option');
?>
<div class="access-mobile border border-[#e1ebebb3] rounded-[10px] fixed bottom-3 mx-[15px] left-0 right-0 z-[999] py-[10px] hidden ml:grid">
    <div class="grid grid-cols-3">
        <div class="quick-inquiry-js flex flex-col gap-3 items-center justify-center cursor-pointer">
            <i class="icon-plus-box text-[17px] text-[#233564]"></i>
            <span class='text-[10px] text-[#233564] font-bold'>ثبت درخواست</span>
        </div>
        <?php if (isset($call_mobile['call']['url']) && !empty($call_mobile['call']['url'])) { ?>
            <a href="<?= @esc_attr($call_mobile['call']['url']) ?>" rel="noreferrer nofollow noopener" target="_blank" class="flex flex-col items-center justify-center">
                <?php if (isset($call_mobile['pic']) && !empty($call_mobile['pic'])) { ?>
                    <span class="w-9 h-9 pic-user-call-header-top flex absolute top-0 -translate-y-1/2">
                        <?= @wp_get_attachment_image($call_mobile['pic'], 'full', false, ['class' => 'object-contain rounded-full not-lazy-load-vip']) ?>
                    </span>
                <?php } ?>
                <span class='text-[11px] text-[#233564] font-bold mt-auto leading-[1]'><?= @esc_attr($call_mobile['title']) ?></span>
                <span class='text-[12px] text-[#233564] font-bold leading-[1]'><?= @esc_attr($call_mobile['call']['title']) ?></span>
            </a>
        <?php } ?>
        <a href="<?= home_url() . "/my-account" ?>" class="flex flex-col gap-3 items-center justify-center cursor-pointer">
            <i class="icon-user text-[17px] text-[#233564]"></i>
            <span class='text-[10px] text-[#233564] font-bold'>حساب کاربری</span>
        </a>
    </div>
</div>