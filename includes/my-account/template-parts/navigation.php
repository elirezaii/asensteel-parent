<?php
$request_uri = esc_url_raw($_SERVER['REQUEST_URI']);
$list_navigation = [
    'dashboard' => [
        'title' => 'پیشخوان',
        'icon' => 'icon-menu  text-[15px]'
    ],
    'orders' => [
        'title' => 'سفارشات',
        'icon' => 'icon-document text-[16px]'
    ],
    // 'wishlist' => [
    //     'title' => 'علاقه مندی ها',
    //     'icon' => 'icon-favorites '
    // ],
    'address' => [
        'title' => 'لیست محصولات پرخرید من',
        'icon' => 'icon-statistics text-[10px]'
    ],
    'address' => [
        'title' => 'آدرس های من',
        'icon' => 'icon-map text-[17px]'
    ],
    'price-notification' => [
        'title' => 'ویجت اعلان کاهش قیمت',
        'icon' => 'icon-statistics text-[10px] '
    ],
    // 'tickets' => [
    //     'title' => 'تیکت های پشتیبانی',
    //     'icon' => 'icon-chat2 text-[15px]'
    // ],
    'edit-account' => [
        'title' => 'تنظیمات حساب کاربری',
        'icon' => 'icon-setting text-[17px]'
    ],
];
$user_phone_number = get_user_meta(get_current_user_id(), USER_PHONE_NUMBER, true);
?>
<div class="sticky top-2 sidebar-panel max-w-[297px] min-w-[297px] bg-white border border-[#dcebeb] rounded-[25px] py-12 px-9 lx:max-w-full lx:min-w-full tab:py-5 tab:px-4">
    <div class="flex items-center justify-between pb-8 mb-8 border-b border-[#dcebeb] tab:pb-4 tab:mb-4">
        <div class="flex flex-col">
            <?php if (isset($user_phone_number) && !empty($user_phone_number)) { ?>
                <span class='text-[14px] text-[#849e9e] font-bold'><?= @$user_phone_number ?></span>
            <?php } ?>
            <span class="text-[16px] text-[#3b5757] font-bold"><?= @DISPLAY_NAME ?></span>
        </div>
        <i class="bg-[#233564] rounded-[15px] w-10 h-10 icon-user flex items-center justify-center text-white"></i>
    </div>
    <?php if (isset($list_navigation) && !empty($list_navigation)) { ?>
        <ul class="menu-sidebar-panel lx:grid lx:grid-cols-4 lx:gap-x-16 ml:grid-cols-2 ml:gap-x-10 a-sm:grid-cols-1">
            <?php foreach ($list_navigation as $key => $item) {
            ?>
                <li>
                    <a href="<?= home_url() ?>/my-account/<?= @$key ?>" class="flex items-center text-[13px] text-[#749797] font-bold py-3 <?= strpos($request_uri, $key) !== false ? 'active' : '' ?>">
                        <?= @$item['title'] ?>
                        <i class="<?= @$item['icon'] ?> text-[#b4c9c9] mr-auto transition-3s"></i>
                    </a>
                </li>
            <?php } ?>
            <li>
                <a href="<?= wp_logout_url(home_url()) ?>" class="flex items-center text-[13px] text-[#749797] font-bold py-3">
                    خروج از حساب
                    <i class="icon-power text-[#b4c9c9] text-[16px] mr-auto transition-3s"></i>
                </a>
            </li>
        </ul>
    <?php } ?>
</div>