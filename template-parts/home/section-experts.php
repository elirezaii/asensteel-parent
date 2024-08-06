<?php
$title = get_sub_field("title");
$count_expert = get_sub_field("count_expert");
$list_tab = get_sub_field("list_tab");
?>
<?php if (isset($list_tab) && !empty($list_tab)) { ?>
    <section class="section-base section-experts" data-tabindex="expert-tab">
        <div class="flex items-center mb-7 a-md:flex-wrap a-md:gap-4 a-md:mb-3">
            <?php if (isset($title) && !empty($title)) { ?>
                <span class="flex items-center gap-5 a-md:gap-3">
                    <i class="icon-heart text-[#233564] text-[16px]"></i>
                    <span class="text-[15px] text-[#233564] font-bold tab:text-[14px]"><?= @esc_attr($title) ?></span>
                </span>
            <?php } ?>
            <div class="border-r border-[#dbeded] pr-4 mr-7 a-md:w-full a-md:pr-0 a-md:mr-0 a-md:border-0 a-md:order-3">
                <div class="select-vip home">
                    <div class="select-onclick hidden flex items-center justify-between text-[14px] px-5 py-5 border rounded-lg">
                        <span class="text text-[14px] text-[#6c8c8c] font-bold"></span>
                        <i class="icon-arrow-btn text-[7px] text-[#233564]"></i>
                    </div>
                    <ul class="tab-title tab-title-select home flex items-center">
                        <?php foreach ($list_tab as $key => $value) { ?>
                            <li class='item tab item-css text-[14px] text-[#233564] font-bold px-4 cursor-pointer <?= $key == 0 ? 'active' : '' ?>' data-tab="experts_<?= @$key ?>" data-parent="expert-tab">
                                <?= @esc_attr($value['tab']) ?>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
            <?php if (isset($count_expert) && !empty($count_expert)) { ?>
                <span class='text-[13px] text-[#233564] font-bold mr-auto flex items-center gap-2 a-md:order-2'>
                    کارشناس
                    <ins class='text-[18px] text-[#233564] font-bold no-underline'><?= @esc_attr($count_expert) ?></ins>
                </span>
            <?php } ?>
        </div>
        <div class="tab-content">
            <?php foreach ($list_tab as $key => $value) { ?>
                <div class="items-tab-content hidden <?= $key == 0 ? 'active' : '' ?>" data-tabc="experts_<?= @$key ?>" data-parent="expert-tab">
                    <div class="swiper SwiperProducerHome py-4">
                        <div class="swiper-wrapper">
                            <?php foreach ($value['experts'] as $key => $value) {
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
                                <div class="swiper-slide w-max">
                                    <div class="item-expert-home rounded-[22px] px-8 py-9 flex items-stretch justify-between gap-5 w-[350px] a-mob:w-full">
                                        <div class="flex flex-col items-start">
                                            <a href="<?= $expert_post_type ? get_the_permalink($expert_post_type) : "#" ?>" class='text-[16px] text-[#233564] font-bold mb-1 line-clamp-1'>
                                                <?= @$user->display_name ?>
                                            </a>
                                            <?php if (isset($categories) && !empty($categories)) { ?>
                                                <ul class="flex items-center gap-2">
                                                    <?php foreach ($categories as $key => $item) {
                                                        $term = get_term($item);
                                                        if ($term->name && $key <= 2) {
                                                    ?>
                                                            <li>
                                                                <a href="<?= get_term_link($item) ?>" class='text-[13px] text-[#839f9f] font-bold line-clamp-1'><?= @esc_attr($term->name); ?></a>
                                                            </li>
                                                    <?php }
                                                    } ?>
                                                </ul>
                                            <?php } ?>
                                            <a href="<?= @esc_attr($phone_number['url']) ?>" rel="nofollow" class='text-[22px] text-[#233564] font-bold mt-auto'>
                                                <?= @title_generator($phone_number['title']) ?>
                                            </a>
                                            <a href="<?= @esc_attr($internal_number['url']) ?>" rel="nofollow" class='text-[17px] text-[#ffffff] font-bold bg-[#29cd8d] rounded-md flex items-center justify-between px-1 min-w-[83px] leading-[1] pt-[3px] pb-[2px]'>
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
                                            <a href="<?= @esc_attr($button_call_number['url']) ?>" rel="nofollow" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-10"><i class="icon-call1 text-[#233564] text-[15px]"></i></a>
                                            <a href="<?= @esc_attr($two_communication['url']) ?>" rel="nofollow" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-7"><i class="icon-whatsapp1 text-[#29cd8d] text-[15px]"></i></a>
                                            <a href="<?= @esc_attr($first_communication['url']) ?>" rel="nofollow" class="bg-white flex items-center justify-center border border-[#e7f2f2] rounded-lg w-10 h-7"><i class="icon-telegram1 text-[#21c5d1] text-[15px]"></i></a>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
<?php } ?>