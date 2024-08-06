<?php get_header(); ?>
<?php
$args = array(
    'meta_key'     => 'expert_post_type',
    'meta_value'   => get_the_ID(),
    'meta_compare' => '=',
    'number'       => 1,
);
$user_query = new WP_User_Query($args);
$user = $user_query->get_results()[0]->data;
if (empty($user_query->get_results()[0])) {
    wp_redirect(home_url());
}
$user_id = $user->ID;
$internal_number = get_field('internal_number', 'user_' . $user_id);
$phone_number = get_field('phone_number', 'user_' . $user_id);
$button_call_number = get_field('button_call_number', 'user_' . $user_id);
$first_communication = get_field('first_communication', 'user_' . $user_id);
$two_communication = get_field('two_communication', 'user_' . $user_id);
$pic = get_field('pic', 'user_' . $user_id);
$categories = get_field('categories', 'user_' . $user_id);
$job_position = get_field('job_position', 'user_' . $user_id);
$experience = get_field('experience', 'user_' . $user_id);
$successful_sale = get_field('successful_sale', 'user_' . $user_id);
$pic_larg = get_field('pic_larg', 'user_' . $user_id);
$barcode = get_field('barcode', 'user_' . $user_id);
$banner = get_field('banner', 'user_' . $user_id);
?>
<div class="py-20 ml:py-4">
    <main class="container 2xl m-auto">
        <div class="grid grid-cols-3 gap-3 tab:flex">
            <div class="tab:absolute">
                <ul class="flex flex-col gap-8 tab:gap-4">
                    <li>
                        <a href="<?= @esc_attr($phone_number['url']) ?>" rel="nofollow"><i class="icon-call1 text-[21px] text-[#29cd8d] tab:text-[15px]"></i></a>
                    </li>
                    <?php if (isset($barcode) && !empty($barcode)) { ?>
                        <li class="open_barcode_poupup cursor-pointer" data-img="<?= @wp_get_attachment_image_url($barcode, 'full', false) ?>">
                            <?= wp_get_attachment_image($barcode, 'full', false, ['class' => 'w-6 h-6 object-contain tab:w-4 tab:h-4']) ?>
                        </li>
                    <?php } ?>
                    <li class="share-single-event cursor-pointer" data-title="<?= @esc_attr($user->display_name) ?>" data-url="<?= get_the_permalink(get_the_ID()) ?>" data-homeurl="<?php home_url() ?>">
                        <i class="icon-share text-[23px] text-[#29cd8d] tab:text-[15px]"></i>
                    </li>
                </ul>
            </div>
            <div class="max-w-[320px] min-w-[320px] m-auto flex flex-col items-center justify-center mb-16 tab:max-w-full tab:min-w-full tab:mb-5">
                <?php if (isset($pic_larg) && !empty($pic_larg)) { ?>
                    <?= @wp_get_attachment_image($pic_larg, 'full', false, ['class' => 'max-w-[100px] object-contain mb-4']) ?>
                <?php } ?>
                <?php ?>
                <div class=" mb-7 flex flex-col tab:mb-5">
                    <span class='text-[40px] text-[#233564] font-black text-center relative tab:text-[30px]'>
                        <?= @esc_attr($user->display_name) ?>
                        <span class='text-[23px] text-[#ffffff] font-bold bg-[#ff6600] rounded-[6px] flex flex-col py-2 px-[7px] absolute -right-4 bottom-4 leading-[1] translate-x-full rating-expert-avg'>
                            <?= @round(get_average_comment_post(get_the_ID())->avg) ?>
                            <i class="icon-menu2 text-[13px]"></i>
                        </span>
                    </span>
                    <?php if (isset($job_position) && !empty($job_position)) { ?>
                        <span class='text-[14px] text-[#81a7a7] font-bold text-center'>
                            <?= @esc_attr($job_position) ?>
                        </span>
                    <?php } ?>
                </div>
                <div class="flex items-stretch mb-10 tab:mb-5">
                    <?php foreach ($categories as $key => $item) {
                        $term = get_term($item);
                        if ($term->name && $key <= 4) {
                            $pic = get_info_shop_page($term->term_id, 'compare_pic', '');
                    ?>
                            <a href="#" class='text-[14px] text-[#233564] font-bold flex flex-col items-center justify-end gap-3 px-5 border-l border-[#e3eded] last:border-l-0'>
                                <?= @wp_get_attachment_image($pic, 'full', false, ['class' => 'max-w-[50px] max-h-[50px] object-contain']) ?>
                                <?= @esc_attr($term->name) ?>
                            </a>
                    <?php }
                    } ?>
                </div>
                <?php if (isset($categories) && !empty($categories)) { ?>
                    <ul class="text-[14px] text-[#457272] font-bold w-full flex flex-col gap-3 mb-5 tab:gap-2">
                        <li class="flex items-center justify-between">
                            <span>
                                عامل فروش محصولات
                            </span>
                            <ul class="list-cat-quick flex items-center">
                                <?php foreach ($categories as $key => $item) {
                                    $term = get_term($item);
                                    if ($term->name && $key <= 4) {
                                ?>
                                        <li>
                                            <a href="<?= get_term_link($item) ?>" class=''><?= @esc_attr($term->name); ?></a>
                                        </li>
                                <?php }
                                } ?>
                            </ul>
                        <?php } ?>

                        </li>
                        <?php if (isset($experience) && !empty($experience)) { ?>
                            <li class="flex items-center justify-between">
                                <span>سابقه فعالیت</span>
                                <div>
                                    <ins class="text-[17px]"><?= @esc_attr($experience) ?></ins>
                                    <span>سال</span>
                                </div>
                            </li>
                        <?php } ?>
                        <?php if (isset($successful_sale) && !empty($successful_sale)) { ?>
                            <li class="flex items-center justify-between">
                                <span>فروش موفق</span>
                                <div class="text-[21px] leading-[0]">
                                    <ins><?= @esc_attr($successful_sale) ?></ins>
                                    <span>+</span>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                    <div class="flex justify-between w-full mb-11 tab:mb-5">
                        <span class='text-[14px] text-[#264747] font-bold'>
                            شماره تماس
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="<?= @esc_attr($internal_number['url']) ?>" rel="nofollow" class='flex items-center gap-1 text-[12px] text-[#ffffff] font-bold bg-[#06db88] rounded-[5px] px-1 leading-[0.9] pt-[2px] '>
                                داخلی
                                <span class='text-[22px] tab:text-[18px]'><?= @esc_attr($internal_number['title']) ?></span>
                            </a>
                            <a href="<?= @esc_attr($phone_number['url']) ?>" rel="nofollow" class='text-[30px] text-[#233564] font-bold  flex items-center flex-row-reverse leading-[0.7] gap-1 tab:text-[25px]'>
                                <?= @title_generator($phone_number['title'], 'text-[20px]') ?>
                            </a>
                        </div>
                    </div>
                    <a href="<?= @esc_attr($button_call_number['url']) ?>" rel="nofollow" class='text-[21px] text-[#ffffff] font-black rounded-[32px] bg-[#233564] w-full flex items-center justify-between py-4 px-8 call-to-expert-single mb-8 tab:mb-5 tab:text-[18px]'>
                        تماس با کارشناس
                        <i class="icon-call1 text-[20px] text-[#22e498] "></i>
                    </a>
                    <div class="flex items-stretch gap-4">
                        <a href="<?= @esc_attr($two_communication['url']) ?>" rel="nofollow" class="connect-social-single-expert flex items-center gap-6 px-4 py-[14px] text-[14px] text-[#4e6b6b] rounded-[9px] border border-[#e7f2f2]">
                            ارسال پیام در واتساپ
                            <i class="icon-whatsapp1 text-[20px] text-[#06db88]"></i>
                        </a>
                        <a href="<?= @esc_attr($first_communication['url']) ?>" rel="nofollow" class="connect-social-single-expert flex items-center gap-6 px-4 py-[14px] text-[14px] text-[#4e6b6b] rounded-[9px] border border-[#e7f2f2]">
                            در تلگرام
                            <i class="icon-telegram1 text-[17px] text-[#21c5cf]"></i>
                        </a>
                    </div>
            </div>
            <div class="tab:hidden">
                <div class="flex justify-end items-center gap-3">
                    <span class='text-[12px] text-[#75a1a1] font-bold'>کارشناس فروش</span>
                    <span class='text-[15px] text-[#75a1a1] font-bold'><?= @$user_id ?></span>
                </div>
            </div>
        </div>
        <div class="max-w-[1170px] min-w-[1170px] m-auto lx:min-w-full lx:max-w-full">
            <?php if (isset($banner) && !empty($banner)) { ?>
                <div class="mb-16 ml:mb-8 tab:mb-5">
                    <?= wp_get_attachment_image($banner, 'full', false, ['class' => 'w-full object-cover']) ?>
                </div>
            <?php } ?>
            <div class="flex items-center gap-4 mb-20 ml:mb-8 tab:mb-5 ml:flex-wrap tab:gap-2">
                <span class='text-[24px] text-[#233564] font-black ml:text-[15px] tab:text-[14px] ml:font-bold'>دیدگاه مشتریان آسن استیل در خصوص تجربه خرید
                    از</span>
                <span class='text-[14px] text-[#233564] font-bold bg-[#e1f4ec] rounded-[14px] px-4 py-1 tab:text-[14px] tab:px-2'>
                    <?= @esc_attr($user->display_name) ?>
                </span>
                <div class="mr-auto">
                    <span class='text-[14px] text-[#7b9e9e] font-bold ml:text-[14px]'>شما از این کارشناس خرید داشتید ،</span>
                    <span class='text-[14px] text-[#233564] font-bold ml:text-[14px]'>دیدگاه خود را ارسال کنید</span>
                </div>
            </div>
            <?php comments_template() ?>
        </div>

    </main>
</div>
<?php get_footer() ?>