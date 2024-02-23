<?php
$banners = get_sub_field("banners");
?>
<?php if (isset($banners) && !empty($banners)) { ?>
    <section class="section-base section-banners">
        <div class="grid grid-cols-3 gap-10 ml:grid-cols-1 ml:gap-3">
            <?php foreach ($banners as $key => $value) { ?>
                <a href="<?= !empty($value['link']['url']) ? @esc_attr($value['link']['url']) : '#' ?>" target="<?= !empty($value['link']['target']) ? @esc_attr($value['link']['target']) : '' ?>" title="<?= !empty($value['link']['title']) ? @esc_attr($value['link']['title']) : '' ?>" class="bg-[#f6fafa] overflow-hidden rounded-[22px] flex">
                    <?= @wp_get_attachment_image($value['banner'], 'full', false, ['class' => 'w-full h-full object-cover']) ?>
                </a>
            <?php } ?>
        </div>
    </section>
<?php } ?>