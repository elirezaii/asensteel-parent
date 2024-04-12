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
        'require' => false
    ],
    'city' => [
        'name' => 'شهر',
        'require' => false
    ],
    'receiver' => [
        'name' => 'نام گیرنده ',
        'require' => false
    ],
    'mobile' => [
        'name' => 'شماره همراه ',
        'require' => false
    ],
    'postal_code' => [
        'name' => 'کد پستی ',
        'require' => false
    ],
    'lat' => [
        'name' => 'نقشه نمی تواند انتخاب نشده باشد',
        'require' => false
    ],
    'lng' => [
        'name' => 'نقشه نمی تواند انتخاب نشده باشد',
        'require' => false
    ],
    'token' => [
        'name' => 'token',
        'require' => false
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
        if (empty($value) && $list[$key_name]['require']) {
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
        regenerate_csrf_token();
    }
}
$get_address_User = get_user_meta(get_current_user_id(), 'list_address', true);
$address_user = json_decode($get_address_User, JSON_UNESCAPED_UNICODE);
$current_address = $address_user["$address_id"];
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

<div>
</div>


<div class="drop-shadow-content-sidebar px-11 py-12 mb-9 tab:px-4 tab:py-7">
    <div class="flex items-center gap-5 border-b border-[#d5e6e6] pb-10 mb-10 a-md:pb-4 a-md:mb-4">
        <span class='text-[17px] text-[#6d8c8c] font-bold a-md:text-[14px]'>آدرس های من</span>
    </div>
    <form action="" method="post">
        <div class="grid grid-cols-3 gap-6 mb-10 ml:mb-4 ml:flex ml:flex-col">
            <div class="relative col-span-2">
                <div class="box-map-address-desult overflow-hidden w-full h-[473px] rounded-2xl ml:h-[300px]">
                    <div class="container search-box">
                        <div class="container search-box__item  flex-row">
                            <input autocomplete="off" type="text" id="search" placeholder="دنبال کجا می&zwnj;گردید..." /><span class="clear-seach">&#10006;</span>
                            <div class="btn-seach">
                                <span>برو</span>
                            </div>
                        </div>
                        <div class="container search-box__item search-results">
                            <div class="search-result-item"></div>
                        </div>
                    </div>
                    <div id="app" data-lat="<?= @esc_attr($current_address['lat']) ?>" data-lng="<?= @esc_attr($current_address['lng']) ?>"></div>
                </div>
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