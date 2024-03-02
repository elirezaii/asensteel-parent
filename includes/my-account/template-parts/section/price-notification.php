<?php
if (isset($_GET['add']) && !empty($_GET['add'])) {
    generate_list_item_user($_GET['add'], $type = 'post', $type_click = 'save');
    wp_redirect(home_url() . "/my-account/price-notification/");
}
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    generate_list_item_user($_GET['delete'], $type = 'post', $type_click = 'save');
    wp_redirect(home_url() . "/my-account/price-notification/");
}
$list_save = get_user_meta($user_id, "wp_list_save_product", true);
$list_save = json_decode($list_save);
$args_list_save = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'orderby' => 'post__in',
    'nopaging' => true,
    'post__in' => empty($list_save) ? [0] : $list_save
);
$the_query = new WP_Query($args_list_save);
?>

<div class="drop-shadow-content-sidebar px-11 py-12 mb-9 tab:px-4 tab:py-7">
    <div class="flex items-center gap-9 mb-11 a-md:flex-col a-md:gap-3 tab:mb-3">
        <span class='text-[17px] text-[#6d8c8c] font-bold a-md:text-[14px]'>ویجت اعلان کاهش قیمت</span>
        <div class="select-vip panel-select">
            <div class="select-onclick hidden flex items-center justify-between text-[13px] px-5 py-5 border rounded-lg">
                <span class="text text-[13px] text-[#6c8c8c] font-bold">همه</span>
                <i class="icon-arrow-btn text-[7px] text-[#233564]"></i>
            </div>
            <ul class="tab-title-select panel-order flex items-center">
                <li class="item text-[13px] text-[#86a4a4] font-bold px-[10px] cursor-pointer active">
                    میلگرد
                </li>
                <li class="item text-[13px] text-[#86a4a4] font-bold px-[10px] cursor-pointer">تیرآهن
                </li>
                <li class="item text-[13px] text-[#86a4a4] font-bold px-[10px] cursor-pointer">نبشی و
                    ورق
                </li>
            </ul>
        </div>
    </div>
    <div class="drop-shadow-box-search-panel relative z-10 rounded-[15px] border border-[#e7f2f2] bg-white py-4 pl-4 flex items-center justify-between mb-10 a-md:mb-4 tab:py-2">
        <input type="text" class='text-[13px] text-[#233564] font-bold bg-transparent focus:outline-none px-4 py-[10px] grow tab:text-[12px]' placeholder="نام محصول مورد نظرتان را جهت افزودن به لیست وارد و سپس بر روی دکمه افزودن کلیک نمایید ...">
        <a href="" class="AddPriceDropWidgetDashbord text-[13px] text-[#ffffff] font-bold rounded-[9px] border border-[#13b16c] bg-[#0cc574] flex items-center gap-4 px-[10px] py-[10px] mr-4 ta">
            افزودن
            <i class="icon-positive text-[9px]"></i>
        </a>
        <div class="box-list-product-price-notification  w-full absolute -bottom-3 right-[0] bg-[#fff] translate-y-full z-30 rounded-[15px] border border-[#e7f2f2] px-7 py-9 active tab:py-4 tab:px-4">
            <ul class="list-product-price-notification overflow-y-scroll max-h-[170px] grid grid-cols-2 gap-x-3 gap-y-4 lx:grid-cols-1 tab:overflow-auto">
                <li class='relative text-[14px] text-[#233564] font-bold bg-[#eaf3f3] rounded-[23px] flex items-center gap-7 py-[9px] pr-5 pl-2 tab:gap-2 tab:text-[13px]'>
                    <a class="absolute top-0 bottom-0 left-0 right-0 w-full h-full" href="http://localhost/ahanlist/my-account/price-notification/?add=14085"></a>
                    <span class="hover:text-[#e82537] transition-s whitespace-nowrap">تیرآهن 22
                        فایکو</span>
                    <ul class="flex items-center gap-2 tab:gap-1">
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1 whitespace-nowrap">
                            14</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1 whitespace-nowrap">
                            22</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1 whitespace-nowrap">
                            305</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1 whitespace-nowrap">
                            بنگاه تهران
                        </li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">شاخه</li>
                    </ul>
                    <i class="icon-positive min-w-[28px] h-7 bg-[#0cc574] flex items-center justify-center rounded-[14px] border border-[#13b16c] text-[11px] text-white mr-auto"></i>
                </li>
                <li class='text-[14px] text-[#233564] font-bold bg-[#eaf3f3] rounded-[23px] flex items-center gap-7 py-[9px] pr-5 pl-2 tab:gap-2 tab:text-[13px]'>
                    <a class="absolute top-0 bottom-0 left-0 right-0 w-full h-full" href="http://localhost/ahanlist/my-account/price-notification/?add=14085"></a>
                    <span class="hover:text-[#e82537] transition-s">تیرآهن 22 فایکو</span>
                    <ul class="flex items-center gap-2 tab:gap-1">
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">14</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">22</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">305</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">بنگاه تهران
                        </li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">شاخه</li>
                    </ul>
                    <i class="icon-positive w-7 h-7 bg-[#0cc574] flex items-center justify-center rounded-[14px] border border-[#13b16c] text-[11px] text-white mr-auto"></i>
                </li>
                <li class='text-[14px] text-[#233564] font-bold bg-[#eaf3f3] rounded-[23px] flex items-center gap-7 py-[9px] pr-5 pl-2 tab:gap-2 tab:text-[13px]'>
                    <a class="absolute top-0 bottom-0 left-0 right-0 w-full h-full" href="http://localhost/ahanlist/my-account/price-notification/?add=14085"></a>
                    <span class="hover:text-[#e82537] transition-s">تیرآهن 22 فایکو</span>
                    <ul class="flex items-center gap-2 tab:gap-1">
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">14</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">22</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">305</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">بنگاه تهران
                        </li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">شاخه</li>
                    </ul>
                    <i class="icon-positive w-7 h-7 bg-[#0cc574] flex items-center justify-center rounded-[14px] border border-[#13b16c] text-[11px] text-white mr-auto"></i>
                </li>
                <li class='text-[14px] text-[#233564] font-bold bg-[#eaf3f3] rounded-[23px] flex items-center gap-7 py-[9px] pr-5 pl-2 tab:gap-2 tab:text-[13px]'>
                    <a class="absolute top-0 bottom-0 left-0 right-0 w-full h-full" href="http://localhost/ahanlist/my-account/price-notification/?add=14085"></a>
                    <span class="hover:text-[#e82537] transition-s">تیرآهن 22 فایکو</span>
                    <ul class="flex items-center gap-2 tab:gap-1">
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">14</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">22</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">305</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">بنگاه تهران
                        </li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">شاخه</li>
                    </ul>
                    <i class="icon-positive w-7 h-7 bg-[#0cc574] flex items-center justify-center rounded-[14px] border border-[#13b16c] text-[11px] text-white mr-auto"></i>
                </li>
                <li class='text-[14px] text-[#233564] font-bold bg-[#eaf3f3] rounded-[23px] flex items-center gap-7 py-[9px] pr-5 pl-2 tab:gap-2 tab:text-[13px]'>
                    <a class="absolute top-0 bottom-0 left-0 right-0 w-full h-full" href="http://localhost/ahanlist/my-account/price-notification/?add=14085"></a>
                    <span class="hover:text-[#e82537] transition-s">تیرآهن 22 فایکو</span>
                    <ul class="flex items-center gap-2 tab:gap-1">
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">14</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">22</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">305</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">بنگاه تهران
                        </li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">شاخه</li>
                    </ul>
                    <i class="icon-positive w-7 h-7 bg-[#0cc574] flex items-center justify-center rounded-[14px] border border-[#13b16c] text-[11px] text-white mr-auto"></i>
                </li>
                <li class='text-[14px] text-[#233564] font-bold bg-[#eaf3f3] rounded-[23px] flex items-center gap-7 py-[9px] pr-5 pl-2 tab:gap-2 tab:text-[13px]'>
                    <a class="absolute top-0 bottom-0 left-0 right-0 w-full h-full" href="http://localhost/ahanlist/my-account/price-notification/?add=14085"></a>
                    <span class="hover:text-[#e82537] transition-s">تیرآهن 22 فایکو</span>
                    <ul class="flex items-center gap-2 tab:gap-1">
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">14</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">22</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">305</li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">بنگاه تهران
                        </li>
                        <li class="bg-[#fff] rounded-full text-[12px] px-2 py-1 tab:px-1">شاخه</li>
                    </ul>
                    <i class="icon-positive w-7 h-7 bg-[#0cc574] flex items-center justify-center rounded-[14px] border border-[#13b16c] text-[11px] text-white mr-auto"></i>
                </li>

            </ul>
        </div>
    </div>
    <div class="grid grid-cols-3 gap-7 lx:gap-3 a-lg:grid-cols-2 a-md:grid-cols-1">
        <div class="PriceDropWidgetDashbordItem rounded-[12px] border border-[#ddecec] bg-white px-5 pt-6 pb-5 item-navasan decrease">
            <span class='text-[14px] text-[#233564] font-bold line-clamp-1 mb-4'>میلگرد
                آجدار
                شاخه 12 متری فولاد هیربد
                یزد</span>
            <div class="flex items-center gap-7 leading-[1.2]">
                <div class="color">
                    <div>
                        <ins class="text-[17px] font-bold no-underline">25</ins>
                        <i class="text-[9px]">%</i>
                        <i class="icon-arrow-btn-s text-[6px]"></i>
                    </div>
                    <div class="flex items-center gap-1">
                        <ins class='text-[17px] font-bold no-underline'>530</ins>
                        <span class='text-[11px] font-bold'>تومان</span>
                    </div>
                </div>
                <div>
                    <span class='text-[11px] text-[#8fafaf] font-bold'>قیمت خرید
                        کنونی</span>
                    <div>
                        <span class='text-[19px] text-[#233564] font-bold'>56,300</span>
                        <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                    </div>
                </div>
                <i class="icon-delete text-[#a0baba] text-[16px] mr-auto"></i>
            </div>
        </div>
        <div class="PriceDropWidgetDashbordItem rounded-[12px] border border-[#ddecec] bg-white px-5 pt-6 pb-5 item-navasan decrease">
            <span class='text-[14px] text-[#233564] font-bold line-clamp-1 mb-4'>میلگرد
                آجدار
                شاخه 12 متری فولاد هیربد
                یزد</span>
            <div class="flex items-center gap-7 leading-[1.2]">
                <div class="color">
                    <div>
                        <ins class="text-[17px] font-bold no-underline">25</ins>
                        <i class="text-[9px]">%</i>
                        <i class="icon-arrow-btn-s text-[6px]"></i>
                    </div>
                    <div class="flex items-center gap-1">
                        <ins class='text-[17px] font-bold no-underline'>530</ins>
                        <span class='text-[11px] font-bold'>تومان</span>
                    </div>
                </div>
                <div>
                    <span class='text-[11px] text-[#8fafaf] font-bold'>قیمت خرید
                        کنونی</span>
                    <div>
                        <span class='text-[19px] text-[#233564] font-bold'>56,300</span>
                        <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                    </div>
                </div>
                <i class="icon-delete text-[#a0baba] text-[16px] mr-auto"></i>
            </div>
        </div>
        <div class="PriceDropWidgetDashbordItem rounded-[12px] border border-[#ddecec] bg-white px-5 pt-6 pb-5 item-navasan decrease">
            <span class='text-[14px] text-[#233564] font-bold line-clamp-1 mb-4'>میلگرد
                آجدار
                شاخه 12 متری فولاد هیربد
                یزد</span>
            <div class="flex items-center gap-7 leading-[1.2]">
                <div class="color">
                    <div>
                        <ins class="text-[17px] font-bold no-underline">25</ins>
                        <i class="text-[9px]">%</i>
                        <i class="icon-arrow-btn-s text-[6px]"></i>
                    </div>
                    <div class="flex items-center gap-1">
                        <ins class='text-[17px] font-bold no-underline'>530</ins>
                        <span class='text-[11px] font-bold'>تومان</span>
                    </div>
                </div>
                <div>
                    <span class='text-[11px] text-[#8fafaf] font-bold'>قیمت خرید
                        کنونی</span>
                    <div>
                        <span class='text-[19px] text-[#233564] font-bold'>56,300</span>
                        <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                    </div>
                </div>
                <i class="icon-delete text-[#a0baba] text-[16px] mr-auto"></i>
            </div>
        </div>
        <div class="PriceDropWidgetDashbordItem rounded-[12px] border border-[#ddecec] bg-white px-5 pt-6 pb-5 item-navasan decrease">
            <span class='text-[14px] text-[#233564] font-bold line-clamp-1 mb-4'>میلگرد
                آجدار
                شاخه 12 متری فولاد هیربد
                یزد</span>
            <div class="flex items-center gap-7 leading-[1.2]">
                <div class="color">
                    <div>
                        <ins class="text-[17px] font-bold no-underline">25</ins>
                        <i class="text-[9px]">%</i>
                        <i class="icon-arrow-btn-s text-[6px]"></i>
                    </div>
                    <div class="flex items-center gap-1">
                        <ins class='text-[17px] font-bold no-underline'>530</ins>
                        <span class='text-[11px] font-bold'>تومان</span>
                    </div>
                </div>
                <div>
                    <span class='text-[11px] text-[#8fafaf] font-bold'>قیمت خرید
                        کنونی</span>
                    <div>
                        <span class='text-[19px] text-[#233564] font-bold'>56,300</span>
                        <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                    </div>
                </div>
                <i class="icon-delete text-[#a0baba] text-[16px] mr-auto"></i>
            </div>
        </div>
        <div class="PriceDropWidgetDashbordItem rounded-[12px] border border-[#ddecec] bg-white px-5 pt-6 pb-5 item-navasan decrease">
            <span class='text-[14px] text-[#233564] font-bold line-clamp-1 mb-4'>میلگرد
                آجدار
                شاخه 12 متری فولاد هیربد
                یزد</span>
            <div class="flex items-center gap-7 leading-[1.2]">
                <div class="color">
                    <div>
                        <ins class="text-[17px] font-bold no-underline">25</ins>
                        <i class="text-[9px]">%</i>
                        <i class="icon-arrow-btn-s text-[6px]"></i>
                    </div>
                    <div class="flex items-center gap-1">
                        <ins class='text-[17px] font-bold no-underline'>530</ins>
                        <span class='text-[11px] font-bold'>تومان</span>
                    </div>
                </div>
                <div>
                    <span class='text-[11px] text-[#8fafaf] font-bold'>قیمت خرید
                        کنونی</span>
                    <div>
                        <span class='text-[19px] text-[#233564] font-bold'>56,300</span>
                        <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                    </div>
                </div>
                <i class="icon-delete text-[#a0baba] text-[16px] mr-auto"></i>
            </div>
        </div>
        <div class="PriceDropWidgetDashbordItem rounded-[12px] border border-[#ddecec] bg-white px-5 pt-6 pb-5 item-navasan decrease">
            <span class='text-[14px] text-[#233564] font-bold line-clamp-1 mb-4'>میلگرد
                آجدار
                شاخه 12 متری فولاد هیربد
                یزد</span>
            <div class="flex items-center gap-7 leading-[1.2]">
                <div class="color">
                    <div>
                        <ins class="text-[17px] font-bold no-underline">25</ins>
                        <i class="text-[9px]">%</i>
                        <i class="icon-arrow-btn-s text-[6px]"></i>
                    </div>
                    <div class="flex items-center gap-1">
                        <ins class='text-[17px] font-bold no-underline'>530</ins>
                        <span class='text-[11px] font-bold'>تومان</span>
                    </div>
                </div>
                <div>
                    <span class='text-[11px] text-[#8fafaf] font-bold'>قیمت خرید
                        کنونی</span>
                    <div>
                        <span class='text-[19px] text-[#233564] font-bold'>56,300</span>
                        <span class='text-[12px] text-[#233564] font-bold'>تومان</span>
                    </div>
                </div>
                <i class="icon-delete text-[#a0baba] text-[16px] mr-auto"></i>
            </div>
        </div>
    </div>
</div>