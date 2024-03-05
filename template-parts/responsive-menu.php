<div class="menu-main-mobile mobile-menu box-poupup-special flex flex-col p-5">
    <div class="action-close-menu-mobile flex items-center justify-between border-b-2 border-[#e9f3f3] pb-5 cursor-pointer">
        <span class='text-[15px] text-[#233564] font-bold'>دسته بندی محصولات</span>
        <i class="icon-close text-[#fff] text-[8px] w-5 h-5 rounded-[6px] bg-[#233564] flex items-center justify-center cursor-pointer"></i>
    </div>
    <div class="main-mobile">
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'mobile_menu',
                'menu_class' => 'mobile_menu_ul_main'
            )
        );
        ?>
    </div>
</div>