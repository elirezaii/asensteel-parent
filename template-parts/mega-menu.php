<?php
$main_menu = get_field("main_menu", 'option');
$list_link_bottom_main_menu = get_field("list_link_bottom_main_menu", 'option');
?>
<div class="absolute right-0 top-full z-50 translate-y-[10px] min-w-[806px] box-menu-absolute hidden">
    <div class="box-menu-shadow rounded-[10px]">
        <div class="py-8 px-7">
            <div class="flex items-start box-start-menu-swich gap-10 item-special-menu min-h-[350px]">
                <ul class="min-w-[175px] max-w-[175px] menu-tab-list">
                    <?php foreach ($main_menu as $key => $value) { ?>
                        <li data-item="<?= $key ?>">
                            <a href="<?= @esc_attr($value['link']['url']) ?>" class='text-[13px] text-[#233564] font-bold py-[10px] flex items-center gap-3 rounded-[8px] transition-3s'>
                                <?= @wp_get_attachment_image($value['pic'], 'full', false, ['class' => 'w-3 h-3 object-contain mix-blend-darken']) ?>
                                <span class="line-clamp-1 grow"><?= @esc_attr($value['link']['title']) ?></span>
                                <i class="icon-arrrow-left text-[7px] text-[#b8cece] transition-3s"></i>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
                <div class="grow list-tabs-menu">
                    <?php foreach ($main_menu as $key => $item) { ?>
                        <div class="grow flex items-start gap-12 item-tab-menu <?= $key == 0 ? "active" : '' ?>" data-item="<?= @$key ?>">
                            <?php if (isset($item['list']) && !empty($item['list'])) { ?>
                                <ul class="ListMegaMenu flex flex-col flex-wrap gap-x-12 grow min-h-[350px]">
                                    <?php foreach ($item['list'] as $key => $value) { ?>
                                        <li class="<?= $value['main'] == true ? "active" : '' ?>">
                                            <a href="<?= @esc_attr($value['link']['url']) ?>" target="<?= @esc_attr($value['link']['target']) ?>" class='text-[13px] text-[#233564] font-bold py-[7px] line-clamp-1'>
                                                <?= @esc_attr($value['link']['title']) ?>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            <?php } ?>
                            <div class="min-w-[155px]">
                                <?php if (isset($item['list_size']) && !empty($item['list_size'])) { ?>
                                    <div class="mb-9">
                                        <span class='text-[13px] text-[#233564] font-bold mb-4 flex'><?= @esc_attr($item['title_size']) ?></span>
                                        <div class="grid grid-cols-4 gap-2">
                                            <?php foreach ($item['list_size'] as $key => $value) {
                                            ?>
                                                <a href="<?= @esc_attr($value['link']['url']) ?>" target="<?= @esc_attr($value['link']['target']) ?>" class='text-[16px] text-[#233564] font-bold bg-[#eaf4f4] rounded-[8px] flex items-center justify-center py-1'>
                                                    <?= @esc_attr($value['link']['title']) ?>
                                                </a>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } ?>
                                <?php if (isset($item['expert']) && !empty($item['expert'])) {
                                    $id_expert = $item['expert'];
                                    $user = get_userdata($id_expert);
                                    $position = get_field('position', 'user_' . $id_expert);
                                    $pic = get_field('pic', 'user_' . $id_expert);
                                    $internal_number = get_field('internal_number', 'user_' . $id_expert);
                                    $phone_number = get_field('phone_number', 'user_' . $id_expert);
                                ?>
                                    <div>
                                        <?php if (isset($item['title_expert']) && !empty($item['title_expert'])) { ?>
                                            <span class='text-[13px] text-[#233564] font-bold mb-4 flex'>
                                                <?= @esc_attr($item['title_expert']) ?>
                                            </span>
                                        <?php } ?>
                                        <div class="bg-white border border-[#dceded] rounded-[11px] p-5 pt-0 mt-6 flex flex-col items-center justify-center">
                                            <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'object-contain max-w-[70px] mb-4 -mt-3 mix-blend-darken']) ?>
                                            <span class='text-[15px] text-[#233564] font-bold text-center line-clamp-1 mb-1'>
                                                <?= @$user->display_name ?>
                                            </span>
                                            <div class="flex items-center gap-[5px]">
                                                <a href="<?= @esc_attr($internal_number['url']) ?>" class="text-[17px] text-[#ffffff] font-bold rounded-[5px] bg-[#29cd8d] px-1 leading-[1] pt-[2px]" rel="nofollow">
                                                    <?= @esc_attr($internal_number['title']) ?>
                                                </a>
                                                <a href="<?= @esc_attr($phone_number['url']) ?>" class="text-[20px] text-[#233564] font-bold" rel="nofollow">
                                                    <?= @esc_attr($phone_number['title']) ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php if (isset($list_link_bottom_main_menu) && !empty($list_link_bottom_main_menu)) { ?>
            <div class="px-7 border-t border-[#e3efef] overflow-hidden ">
                <div class="swiper SwiperProducerMenu py-9 w-full max-w-[806px]">
                    <div class="swiper-wrapper">
                        <?php foreach ($list_link_bottom_main_menu as $key => $value) {
                        ?>
                            <div class="swiper-slide w-max">
                                <a href="<?= $value['link']['url'] ? esc_attr($value['link']['url']) : "#" ?>" target="<?= $value['link']['target'] ? esc_attr($value['link']['target']) : "#" ?>" class='text-[13px] text-[#233564] font-bold flex items-center gap-3'>
                                    <?= @wp_get_attachment_image($value['pic'], 'full', false, ['class' => 'w-6 h-6 object-contain']) ?>
                                    <span><?= @esc_attr($value['link']['title']) ?></span>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>