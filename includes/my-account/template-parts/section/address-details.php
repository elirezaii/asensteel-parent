<?php
$address_id = extract_unique_param_id();
$get_address_User = get_user_meta(get_current_user_id(), 'list_address', true);
$address_user = json_decode($get_address_User, JSON_UNESCAPED_UNICODE);
$current_address = $address_user["$address_id"];
if (!((isset($address_user[$address_id]) && !empty($address_user[$address_id])) || $address_id == 0)) {
    wp_redirect(home_url() . "/my-account/address");
}
$list = [
    'state' => [
        'name' => 'استان',
        'require' => true
    ],
    'city' => [
        'name' => 'شهر',
        'require' => true
    ],
    'receiver' => [
        'name' => 'نام گیرنده ',
        'require' => true
    ],
    'mobile' => [
        'name' => 'شماره همراه ',
        'require' => true
    ],
    'postal_code' => [
        'name' => 'کد پستی ',
        'require' => true
    ],
    'lat' => [
        'name' => 'نقشه نمی تواند انتخاب نشده باشد',
        'require' => true
    ],
    'lng' => [
        'name' => 'نقشه نمی تواند انتخاب نشده باشد',
        'require' => true
    ],
    'token' => [
        'name' => 'token',
        'require' => true
    ],
    'address' => [
        'name' => 'آدرس',
        'require' => true
    ],
];
$errors = [];
$success = [];
if (isset($_POST) && isset($_POST["token"]) && get_csrf_token() == $_POST["token"]) {
    $data = $_POST;
    $address_User = get_user_meta(get_current_user_id(), 'list_address', true);
    $value_decode = json_decode($address_User, JSON_UNESCAPED_UNICODE);

    if (!empty($value_decode) && array_key_exists($address_id, $value_decode)) {
        $key_special =  $address_id;
    } else {
        $key_special = uniqid();
    }

    $status = true;
    foreach ($data as $key_name => $value) {
        if (empty($value)) {
            $status = false;
            $errors[] = $list[$key_name]['name'] . " نمی تواند خالی باشد";
        }
    }

    if ($status) {
        foreach ($data as $key_name => $value) {
            if (isset($value) && !empty($value) && array_key_exists($key_name, $list)) {
                $value_decode[$key_special][$key_name] = sanitize_text_field($value);
            }
        }
    }

    if ($status) {
        update_user_meta(get_current_user_id(), 'list_address', json_encode($value_decode, JSON_UNESCAPED_UNICODE));
        update_user_meta(get_current_user_id(), 'active_address', sanitize_text_field($key_special));
        $success[] = "با موفقیت ثبت شد";
    }
}
?>
<?php if (isset($errors) && !empty($errors)) { ?>
    <?php foreach ($errors as $key => $value) {
        print_msg($value);
    ?>
<?php }
} ?>
<?php if (isset($success) && !empty($success)) { ?>
    <?php foreach ($success as $key => $value) {
        print_msg($value, 'success');
    ?>
<?php }
} ?>
<div class="drop-shadow-content-sidebar px-11 py-12 mb-9 tab:px-4 tab:py-7">
    <div class="flex items-center gap-5 border-b border-[#d5e6e6] pb-10 mb-10 a-md:pb-4 a-md:mb-4">
        <span class='text-[17px] text-[#6d8c8c] font-bold a-md:text-[14px]'>آدرس های من</span>
    </div>
    <form action="" method="post">
        <div class="grid grid-cols-3 gap-6 mb-10 ml:mb-4 ml:flex ml:flex-col">
            <div class="relative col-span-2">
                <div data-pic="<?= THEME_URL ?>/assets/img/map.png" data-lat="<?= @esc_attr($current_address['lat']) ?>" data-lng="<?= @esc_attr($current_address['lng']) ?>" class="map_location w-full min-h-[473px] rounded-2xl ml:min-h-[300px]">
                </div>
                <span class="current_location absolute bottom-6 right-6 z-[999] text-[15px] text-[#ffffff] font-bold bg-[#2b4e85] rounded-xl px-5 py-4 shadow-[0px_3px_8px_0px_#2b4e8559] cursor-pointer">موقعیت
                    اکنون</span>
            </div>
            <div class="grid grid-cols-2 gap-y-5 gap-x-3 ml:gap-y-3 AddAdressPanel">
                <textarea name="address" type="text" placeholder="نشانی پستی" class="drop-shadow-input-panel min-h-[141px] col-span-2 text-[13px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none w-full"><?= @esc_attr($current_address['address']) ?></textarea>
                <input name="state" value="<?= @esc_attr($current_address['state']) ?>" type="text" placeholder="استــــــان" class="drop-shadow-input-panel col-span-2 text-[13px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none w-full">
                <input name="city" value="<?= @esc_attr($current_address['city']) ?>" type="text" placeholder="شهر" class="drop-shadow-input-panel col-span-2 text-[13px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none w-full">
                <input name="postal_code" value="<?= @esc_attr($current_address['postal_code']) ?>" type="text" placeholder="کدپستی" class="drop-shadow-input-panel col-span-2 text-[13px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none w-full">
                <input name="receiver" value="<?= @esc_attr($current_address['receiver']) ?>" type="text" placeholder="نام گیرنده" class="drop-shadow-input-panel col-span-1 text-[13px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none w-full">
                <input name="mobile" value="<?= @esc_attr($current_address['mobile']) ?>" type="text" placeholder="شماره همراه" class="drop-shadow-input-panel col-span-1 text-[13px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none w-full">
                <input name="lat" value="<?= @esc_attr($current_address['lat']) ?>" type="hidden" value="<?= @esc_attr($current_address['lat']) ?>" class="lat" placeholder="lat">
                <input name="lng" value="<?= @esc_attr($current_address['lng']) ?>" type="hidden" class="lng" placeholder="lng">
            </div>
        </div>
        <?= csrf_field() ?>
        <button type="submit" class="drop-shadow-submit-panel text-[15px] text-[#ffffff] font-bold bg-[#233564] rounded-[16px] px-6 py-4">ذخیره
            آدرس</button>
    </form>
</div>