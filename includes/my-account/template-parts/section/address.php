<?php
$get_address_User = get_user_meta(get_current_user_id(), 'list_address', true);
$address_user = json_decode($get_address_User, JSON_UNESCAPED_UNICODE);
$active_address = get_user_meta(get_current_user_id(), 'active_address', true);
?>
<div class="drop-shadow-content-sidebar px-11 py-12 mb-9 tab:px-4 tab:py-7">
    <div class="flex items-center justify-between pb-8 mb-12 border-b border-[#d5e6e6] a-md:mb-4 a-md:pb-4">
        <span class='text-[17px] text-[#6d8c8c] font-bold a-md:text-[15px]'>آدرس های من</span>
        <a href="" class='text-[14px] text-[#233564] font-bold flex items-center gap-6 a-md:gap-3 a-md:text-[14px]'>
            افزودن آدرس
            <i class="icon-positive w-10 h-10 border border-[#e7f2f2] rounded-[9px] flex items-center justify-center text-[#233564] text-[9px]"></i>
        </a>
    </div>
    <ul class="list-adress-panel flex flex-col gap-2">
        <li class="flex items-center justify-between rounded-[16px] border border-[#e7f2f2] pr-12 pl-2 py-3 bg-white a-lg:flex-col-reverse a-lg:px-4 a-lg:items-start">
            <div>
                <span class='text-[18px] text-[#233564] font-bold line-clamp-1 mb-3 a-md:text-[14px]'>تهران
                    , میدان ولی
                    عصر , خیابان
                    شقایق
                    , پلاک 17
                    , واحد 8</span>
                <ul class='flex items-center gap-7 text-[13px] text-[#7b9494] font-bold mb-6'>
                    <li>وحید دانافرد</li>
                    <li class='text-[14px] a-md:text-[13px]'>8198872654</li>
                    <li class='text-[14px] a-md:text-[13px]'>09120242464</li>
                </ul>
                <div class="flex items-center gap-8">
                    <a href="" class='text-[13px] text-[#233564] font-bold flex items-center gap-2'>
                        <i class="icon-close-box text-[17px]"></i>
                        حذف
                    </a>
                    <a href="" class='text-[13px] text-[#233564] font-bold flex items-center gap-2'>
                        <i class="icon-edit text-[17px]"></i>
                        ویرایش
                    </a>
                </div>
            </div>
            <div data-lat="32.675787573106476" data-lng="51.735692024230964" class="map_location w-[375px] h-[174px] lg:w-[240px] md:w-full rounded-[10px] bg-[#233564] a-lg:w-full a-lg:mb-5">
            </div>
        </li>
        <li class="flex items-center justify-between rounded-[16px] border border-[#e7f2f2] pr-12 pl-2 py-3 bg-white a-lg:flex-col-reverse a-lg:px-4 a-lg:items-start">
            <div>
                <span class='text-[18px] text-[#233564] font-bold line-clamp-1 mb-3 a-md:text-[14px]'>تهران
                    , میدان ولی
                    عصر , خیابان
                    شقایق
                    , پلاک 17
                    , واحد 8</span>
                <ul class='flex items-center gap-7 text-[13px] text-[#7b9494] font-bold mb-6'>
                    <li>وحید دانافرد</li>
                    <li class='text-[14px] a-md:text-[13px]'>8198872654</li>
                    <li class='text-[14px] a-md:text-[13px]'>09120242464</li>
                </ul>
                <div class="flex items-center gap-8">
                    <a href="" class='text-[13px] text-[#233564] font-bold flex items-center gap-2'>
                        <i class="icon-close-box text-[17px]"></i>
                        حذف
                    </a>
                    <a href="" class='text-[13px] text-[#233564] font-bold flex items-center gap-2'>
                        <i class="icon-edit text-[17px]"></i>
                        ویرایش
                    </a>
                </div>
            </div>
            <div data-lat="32.675787573106476" data-lng="51.735692024230964" class="map_location w-[375px] h-[174px] lg:w-[240px] md:w-full rounded-[10px] bg-[#233564] a-lg:w-full a-lg:mb-5">
            </div>
        </li>
    </ul>
</div>