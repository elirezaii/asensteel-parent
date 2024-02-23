<?php
$address_id = get_address_uniq_id();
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

        //redirect
        wp_redirect(home_url() . "/my-account/address/" . $key_special);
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
<div class="bg-white rounded-xl mb-10 overflow-hidden shadow-[0px_2px_0px_0px_#DDE4ED7F] sm:pb-5">
    <div class="flex items-center justify-between px-12 border-b border-[#e9edf3] py-12 sm:p-6">
        <span class='text-[16px] text-[#6b798d] font-bold'>افزودن آدرس</span>
    </div>
    <form method="post" action="" class="p-12 sm:p-6">
        <div class="flex items-start gap-4 mb-11 md:flex-col">
            <div class="w-[355px] flex flex-col gap-4 lg:w-[250px] md:w-full AddAdressPanel">
                <input name="state" type="text" value="<?= @esc_attr($current_address['state']) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-7 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="استان">
                <input name="city" type="text" value="<?= @esc_attr($current_address['city']) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-7 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="شهر">
                <input name="receiver" type="text" value="<?= @esc_attr($current_address['receiver']) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-7 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="نام گیرنده ">
                <input name="mobile" type="text" value="<?= @esc_attr($current_address['mobile']) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-7 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="شماره همراه ">
                <input name="postal_code" type="text" value="<?= @esc_attr($current_address['postal_code']) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-7 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="کد پستی ">
                <input name="lat" type="hidden" value="<?= @esc_attr($current_address['lat']) ?>" class="lat border border-[#e5e8f0] rounded-xl px-7 py-7 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="lat">
                <input name="lng" type="hidden" value="<?= @esc_attr($current_address['lng']) ?>" class="lng border border-[#e5e8f0] rounded-xl px-7 py-7 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="lng">
            </div>
            <div class="grow flex flex-col gap-4 md:w-full">
                <input name="address" type="text" value="<?= @esc_attr($current_address['address']) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-7 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="آدرس">
                <div class="relative">
                    <div data-pic="<?= THEME_URL ?>/assets/img/location-pin.png" data-lat="<?= @esc_attr($current_address['lat']) ?>" data-lng="<?= @esc_attr($current_address['lng']) ?>" class="map_location w-full min-h-[300px] rounded-xl">
                    </div>
                    <span class="current_location absolute bottom-6 right-6 z-[999] text-[15px] text-[#ffffff] font-bold bg-[#2b4e85] rounded-xl px-5 py-4 shadow-[0px_3px_8px_0px_#2b4e8559] cursor-pointer">موقعیت اکنون</span>
                </div>
            </div>
        </div>
        <?= csrf_field() ?>
        <button type="submit" class="text-[15px] text-[#ffffff] font-bold bg-[#2b4e85] rounded-xl px-9 py-5 shadow-[0px_3px_8px_0px_#2b4e8559]">ثبت
            آدرس</button>
    </form>
</div>