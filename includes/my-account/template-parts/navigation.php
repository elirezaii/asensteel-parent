<?php
$request_uri = esc_url_raw($_SERVER['REQUEST_URI']);
$list_navigation = [
    'dashboard' => [
        'title' => 'پیشخوان',
        'icon' => 'icon-menu'
    ],
    'orders' => [
        'title' => 'سفارشات',
        'icon' => 'icon-bag'
    ],
    'wishlist' => [
        'title' => 'علاقه مندی ها',
        'icon' => 'icon-favorites '
    ],
    'address' => [
        'title' => 'آدرس های من',
        'icon' => 'icon-addresses'
    ],
    'price-notification' => [
        'title' => 'اعلان کاهش قیمت',
        'icon' => 'icon-notfication '
    ],
    // 'tickets' => [
    //     'title' => 'تیکت های پشتیبانی',
    //     'icon' => 'icon-tickets'
    // ],
    'edit-account' => [
        'title' => 'تنظیمات حساب کاربری',
        'icon' => 'icon-setting'
    ],
];
$user_phone_number = get_user_meta(get_current_user_id(), USER_PHONE_NUMBER, true);
?>
<div class="min-w-[245px] max-w-[245px] lg:max-w-full sidebar xl:max-w-full">
    <div class="flex flex-col sticky top-2">
        <?php get_template_part('template-parts/sidebar/widget', 'access-main') ?>
        <div class="bg-white rounded-xl pt-11 pb-6 px-7 shadow-[0px_2px_0px_0px_#DDE4ED80] mb-8">
            <div class="pb-9 mb-10 boxInfoUserPanel">
                <div class="flex justify-between items-center mb-7">
                    <a href="<?= wp_logout_url(home_url()) ?>"><i class="icon-exit text-[#bcc5d3] text-[17px]"></i></a>
                    <i class="icon-user text-[24px] text-[#f35769] bg-[#f7f7f7] rounded-2xl w-14 h-14 flex items-center justify-center"></i>
                    <a href="<?= home_url() . "/my-account/price-notification/" ?>"><i class="icon-signal text-[#bcc5d3] text-[17px]"></i></a>
                </div>
                <span class='text-[16px] text-[#636f81] font-bold mb-3 text-center block'><?= DISPLAY_NAME ?></span>
                <?php if (isset($user_phone_number) && !empty($user_phone_number)) { ?>
                    <span class='text-[13px] text-[#8e9cb1] font-bold text-center  block'><?= @$user_phone_number ?></span>
                <?php } ?>
            </div>
            <?php if (isset($list_navigation) && !empty($list_navigation)) { ?>
                <ul class="ListPanel">
                    <?php foreach ($list_navigation as $key => $item) {
                    ?>
                        <li>
                            <a href="<?= home_url() ?>/my-account/<?= @$key ?>" class="text-[13px] text-[#8e9cb1] font-bold py-4 my-4 flex items-center justify-between <?= strpos($request_uri, $key) !== false ? 'active' : '' ?>">
                                <?= @$item['title'] ?>
                                <i class="<?= @$item['icon'] ?> text-[#bcc5d3] text-[17px]"></i>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>
        <?php include_once __DIR__ . "/slider-product.php" ?>
    </div>
</div>