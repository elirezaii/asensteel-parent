<?php
$get_address_User = get_user_meta(get_current_user_id(), 'list_address', true);
$address_user = json_decode($get_address_User, JSON_UNESCAPED_UNICODE);
$active_address = get_user_meta(get_current_user_id(), 'active_address', true);
?>
<div class="bg-white rounded-xl mb-10 overflow-hidden shadow-[0px_2px_0px_0px_#DDE4ED7F] sm:pb-5">
    <div class="flex items-center justify-between px-12 border-b border-[#e9edf3] flex-wrap md:flex-col md:gap-3 py-10 sm:px-6 sm:py-5">
        <div class="flex items-center gap-7 md:flex-col md:gap-3 md:w-full">
            <span class="text-[16px] text-[#6b798d] font-bold">آدرس های من</span>
        </div>
        <a href="<?= home_url() . "/my-account/address/00" ?>" class="flex items-center gap-4">
            <span class="text-[13px] text-[#9199a4] font-bold">افزودن آدرس</span>
            <i class="icon-plus text-[12px] text-[#04aa5e] p-4 border border-[#e5e8f0] rounded-lg shadow-[0px_0px_1px_0px_#b6c1d640]">
            </i>
        </a>
    </div>
    <div class="p-12 flex flex-col gap-5 sm:p-6 list">
        <?php if ($address_user) { ?>
            <?php foreach ($address_user as $key => $item) { ?>
                <div class="flex overflow-hidden rounded-[15px] border border-[#e5e8f0] md:flex-col item-address-panel item-address-panel-css <?= !empty($active_address) && $active_address == $key ? 'active' : '' ?>" data-key="<?= @$key ?>">
                    <div class="grow p-9 flex flex-col md:gap-4">
                        <span class='text-[14px] text-[#123c7e] font-bold'><?= @esc_attr($item['address']) ?></span>
                        <div class="flex items-center justify-between mt-auto">
                            <div class="flex items-center gap-8 ">
                                <div class="flex flex-col items-start gap-2">
                                    <span class='text-[12px] text-[#8e9cb1] font-bold'>گیرنده بار</span>
                                    <span class='text-[14px] text-[#47566b] font-bold'><?= @esc_attr($item['receiver']) ?></span>
                                </div>
                                <div class="flex flex-col items-start gap-2">
                                    <span class='text-[12px] text-[#8e9cb1] font-bold'>شماره تماس</span>
                                    <span class='text-[14px] text-[#47566b] font-bold'><?= @esc_attr($item['mobile']) ?></span>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <a href="<?= home_url() . "/my-account/address/" . $key ?>" class='text-[16px] text-[#bcc5d3] font-bold px-5 py-2 cursor-pointer flex items-center justify-center'><i class="icon-edit"></i></a>
                                <span class='delete text-[16px] text-[#bcc5d3] font-bold px-5 py-2 cursor-pointer border-r border-[#e8ecf1] flex items-center justify-center'><i class="icon-delete1"></i></span>
                            </div>
                        </div>
                    </div>
                    <div data-pic="<?= THEME_URL ?>/assets/img/location-pin.png" data-lat="<?= @esc_attr($item['lat']) ?>" data-lng="<?= @esc_attr($item['lng']) ?>" class="map_location w-[375px] h-[180px] lg:w-[240px] md:w-full"></div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <?php print_msg('هیچ ادرسی ثبت نشده است', 'success'); ?>
        <?php } ?>
    </div>
</div>