<?php
$errors = [];
$success = [];
$list_social_connect = ['telegram', 'whatsapp'];

if (isset($_POST["submit_edit_account"]) && isset($_POST["token"]) && get_csrf_token() == $_POST["token"]) {
    if (isset($_POST['displayname']) && !empty($_POST['displayname'])) {
        $data = $_POST['displayname'];
        $len = mb_strlen($data, 'utf-8');
        if ($len > 4 && $len < 100) {
            if (DISPLAY_NAME != $data) {
                wp_update_user(array('ID' => $user_id, 'display_name' => $data));
                $success[] = ' نام نمایشی بروزرسانی شد ';
            }
        } else {
            $errors[] = 'نام نمایشی شما باید بیشتر از 4 کاراکتر و کمتر از 100 کاراکتر باشد';
        }
    }

    if (isset($_POST['email']) && !empty($_POST['email'])) {
        $email = get_user_meta($user_id, "email", true);
        $data = $_POST['email'];
        if (is_email($data)) {
            if ($email != $data) {
                update_user_meta($user_id, 'email', $data);
                $success[] = ' ایمیل بروزرسانی شد ';
            }
        } else {
            $errors[] = 'فرمت ایمیل وارد شده اشتباه است';
        }
    }

    if (isset($_POST['mobile']) && !empty($_POST['mobile'])) {
        $mobile = get_user_meta($user_id, "mobile", true);
        $data = $_POST['mobile'];
        if (validatePhoneNumber($data)) {
            if ($mobile != $data) {
                update_user_meta($user_id, 'mobile', $data);
                $success[] = ' شماره همراه بروزرسانی شد ';
            }
        } else {
            $errors[] = 'فرمت شماره همراه وارد شده اشتباه است';
        }
    }

    if (isset($_POST['state']) && !empty($_POST['state'])) {
        $data = $_POST['state'];
        $state = get_user_meta($user_id, "state", true);
        $len = mb_strlen($data, 'utf-8');
        if ($len > 3 && $len < 100) {
            if ($state != $data) {
                update_user_meta($user_id, 'state', $data);
                $success[] = ' استان بروزرسانی شد ';
            }
        } else {
            $errors[] = 'استان شما باید بیشتر از 3 کاراکتر و کمتر از 100 کاراکتر باشد';
        }
    }

    if (isset($_POST['city']) && !empty($_POST['city'])) {
        $data = $_POST['city'];
        $city = get_user_meta($user_id, "city", true);
        $len = mb_strlen($data, 'utf-8');
        if ($len > 3 && $len < 100) {
            if ($city != $data) {
                update_user_meta($user_id, 'city', $data);
                $success[] = ' شهر بروزرسانی شد ';
            }
        } else {
            $errors[] = 'شهر شما باید بیشتر از 3 کاراکتر و کمتر از 100 کاراکتر باشد';
        }
    }

    if (isset($_POST['postal_code']) && !empty($_POST['postal_code'])) {
        $data = $_POST['postal_code'];
        $postal_code = get_user_meta($user_id, "postal_code", true);
        $len = mb_strlen($data, 'utf-8');
        if ($len == 10) {
            if ($postal_code != $data) {
                update_user_meta($user_id, 'postal_code', $data);
                $success[] = ' کد پستی بروزرسانی شد ';
            }
        } else {
            $errors[] = 'کد پستی باید 10 رقمی باشد';
        }
    }

    if (isset($_POST['social_connect']) && !empty($_POST['social_connect'])) {
        $data = $_POST['social_connect'];
        $filtered_data = array_intersect($data, $list_social_connect);
        if (!empty($filtered_data)) {
            update_user_meta($user_id, 'social_connect', json_encode($filtered_data));
            $success[] = ' دریافت اعلانات از طریق بروزرسانی شد ';
        }
    }


    if (isset($_POST['address']) && !empty($_POST['address'])) {
        $data = $_POST['address'];
        $address = get_user_meta($user_id, "address", true);
        $len = mb_strlen($data, 'utf-8');
        if ($len > 4 && $len < 200) {
            if ($address != $data) {
                update_user_meta($user_id, 'address', $data);
                $success[] = ' ادرس بروزرسانی شد ';
            }
        } else {
            $errors[] = 'ادرس شما باید بیشتر از 4 کاراکتر و کمتر از 200 کاراکتر باشد';
        }
    }

    regenerate_csrf_token();
}

if (isset($_POST["change_password"]) && isset($_POST["token"]) && get_csrf_token() == $_POST["token"]) {
    $new_password = $_POST["new_password"];
    $repetition_new_password = $_POST["repetition_new_password"];
    if (!empty($new_password) && !empty($repetition_new_password)) {
        if ($new_password != $repetition_new_password) {
            $errors[] = "رمز عبور جدید وارد شده یکسان نمی باشد";
        } elseif (!validatePassword($new_password) && !validatePassword($repetition_new_password)) {
            $errors[] = "رمز عبور باید شامل حداقل یک عدد و حداقل یک کاراکتر با حروف بزرگ (A-Z) باشد.";
        } elseif ($new_password == $repetition_new_password) {
            wp_set_password($new_password, $user_id);
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);
            $success[] = "رمز عبور شما تغییر کرد";
        }
    } else {
        $errors[] = "فیلد پسورد خالی است";
    }
    regenerate_csrf_token();
}

$email = get_user_meta($user_id, "email", true);
$mobile = get_user_meta($user_id, "mobile", true);
$state = get_user_meta($user_id, "state", true);
$city = get_user_meta($user_id, "city", true);
$postal_code = get_user_meta($user_id, "postal_code", true);
$address = get_user_meta($user_id, "address", true);
$social_connect = get_user_meta($user_id, "social_connect", true) ? json_decode(get_user_meta($user_id, "social_connect", true)) : '';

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
    <span class='text-[17px] text-[#6d8c8c] font-bold border-b border-[#d5e6e6] flex pb-9 mb-9 tab:pb-4 tab:mb-4'>تنظیمات
        حساب
        کاربری</span>
    <form method="post" action="" class="mb-20 ml:mb-10">
        <div class="grid grid-cols-3 gap-x-5 gap-y-7 mb-12 ml:mb-4 ml:gap-y-3 ml:gap-x-3 ml:grid-cols-2">
            <input name="displayname" type="text" value="<?= DISPLAY_NAME ?>" placeholder="نام و نام خانوادگی" class='drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none'>
            <input name="mobile" type="text" value="<?= @esc_attr($mobile) ?>" placeholder="شماره همراه" class='drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none'>
            <input name="email" type="text" value="<?= @esc_attr($email) ?>" placeholder="ایمیل" class='drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none'>
            <input name="state" type="text" value="<?= @esc_attr($state) ?>" placeholder="استان" class='drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none'>
            <input name="city" type="text" value="<?= @esc_attr($city) ?>" placeholder="شهــــر" class='drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none'>
            <input name="postal_code" type="text" value="<?= @esc_attr($postal_code) ?>" placeholder="کدپستی" class='drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none'>
            <input name="address" type="text" value="<?= @esc_attr($address) ?>" placeholder="آدرس" class='drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] px-[22px] py-5 rounded-[16px] focus:outline-none col-span-2'>
            <div class="bg-[#eff6f6] rounded-[16px] border border-[#eff6f6] text-[14px] text-[#6c8c8c] px-5 flex items-center gap-7 tab:col-span-2 tab:py-3">
                دریافت اعلانات از طریق
                <ul class="list-filter-item panel-f flex items-center gap-6">
                    <li>
                        <input name="social_connect[]" type="checkbox" id="telegram" class="hidden" value="telegram" <?= in_array('telegram', $social_connect) ? "checked" : '' ?>>
                        <label for="telegram" class="item line-clamp-1 flex items-center">
                            <span class="line-clamp-1 text-[14px] text-[#435c5c]">تلگرام</span>
                        </label>
                    </li>
                    <li>
                        <input name="social_connect[]" type="checkbox" id="whatsapp" class="hidden" value="whatsapp" <?= in_array('whatsapp', $social_connect) ? "checked" : '' ?>>
                        <label for="whatsapp" class="item line-clamp-1 flex items-center">
                            <span class="line-clamp-1 text-[14px] text-[#435c5c]">واتساپ</span>
                        </label>
                    </li>
                </ul>
            </div>
        </div>
        <?= csrf_field() ?>
        <button type="submit" name="submit_edit_account" class='drop-shadow-submit-panel text-[15px] text-[#ffffff] font-bold bg-[#233564] rounded-[16px] px-9 py-5 tab:py-4'>ذخیــره</button>
    </form>
    <span class='text-[17px] text-[#6d8c8c] font-bold border-b border-[#d5e6e6] flex pb-7 mb-9 tab:pb-4 tab:mb-4'>تنظیمات
        پسورد</span>
    <form method="post" action="">
        <div class="grid grid-cols-3 gap-x-5 gap-y-7 mb-14 ml:mb-4 ml:gap-y-3 ml:gap-x-3 ml:grid-cols-1">
            <div class="box-password drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] rounded-[16px] bg-white flex items-center">
                <input type="text" placeholder="پسورد فعلی" value="*********" class="px-[22px] py-5 focus:outline-none bg-transparent grow" disabled="">
                <i class="icon-eye text-[15px] text-[#29c086] pl-[22px] cursor-pointer"></i>
            </div>
            <div class="box-password drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] rounded-[16px] bg-white flex items-center">
                <input name="new_password" type="text" placeholder="پسورد جدید" class="px-[22px] py-5 focus:outline-none bg-transparent grow">
                <i class="icon-eye text-[15px] text-[#29c086] pl-[22px] cursor-pointer"></i>
            </div>
            <div class="box-password drop-shadow-input-panel text-[14px] text-[#6c8c8c] font-bold border border-[#e7f2f2] rounded-[16px] bg-white flex items-center">
                <input name="repetition_new_password" type="text" placeholder="تکـــرار پسورد جدید" class="px-[22px] py-5 focus:outline-none bg-transparent grow">
                <i class="icon-eye text-[15px] text-[#29c086] pl-[22px] cursor-pointer"></i>
            </div>
        </div>
        <?= csrf_field() ?>
        <button type="submit" name="change_password" class='drop-shadow-submit-panel text-[15px] text-[#ffffff] font-bold bg-[#233564] rounded-[16px] px-9 py-5 tab:py-4'>ذخیــره</button>
    </form>
</div>