<?php
$slider = get_sub_field("slider");
?>
<?php if (isset($slider) && !empty($slider)) {
    $i = 1;  ?>
    <section class="section-slider">
        <div class="swiper SwiperSliderHome h-[400px] rounded-3xl overflow-hidden tab:h-48 bg-[#bed7d7] a-md:rounded-[10px]">
            <div class="swiper-wrapper h-full">
                <?php foreach ($slider as $key => $value) {
                    $class = $i == 1 ? 'object-cover h-full w-full not-lazy-load-vip' : 'object-cover h-full w-full';
                    $pic_res = $value['pic_res'];
                    if (wp_is_mobile() && $pic_res) {
                        $pic = $pic_res;
                    } else {
                        $pic = $value['pic'];
                    }
                ?>
                    <div class="swiper-slide h-full">
                        <a href="<?= !empty($value['link']['url']) ? @esc_attr($value['link']['url']) : "#" ?>">
                            <?php if ($i == 1) { ?>
                                <?= @wp_get_attachment_image($pic, 'full', false, ['class' => $class]) ?>
                            <?php } else { ?>
                                <?= @wp_get_attachment_image($value['pic'], 'full', false, ['class' => $class]) ?>
                            <?php } ?>
                        </a>
                    </div>
                <?php $i++;
                } ?>
            </div>
            <div class="swiper-button-prev swiper-button-disabled"><i class="icon-arrrow-left"></i></div>
            <div class="swiper-button-next"><i class="icon-arrrow-left"></i></div>
        </div>
    </section>
<?php } ?>