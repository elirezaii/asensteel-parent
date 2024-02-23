<?php
$errors = [];
$success = [];
$email = get_user_meta($user_id, "email", true);
$mobile = get_user_meta($user_id, "mobile", true);
$state = get_user_meta($user_id, "state", true);
$city = get_user_meta($user_id, "city", true);
$postal_code = get_user_meta($user_id, "postal_code", true);
$address = get_user_meta($user_id, "address", true);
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


    if (isset($_POST['address']) && !empty($_POST['address'])) {
        $data = $_POST['address'];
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
<div class="bg-white rounded-xl py-10 mb-10 shadow-[0px_2px_0px_0px_#DDE4ED7F]">
    <div class="px-12 pb-10 mb-12 border-b border-[#e9edf3] sm:mb-6 sm:pb-6 sm:px-6">
        <span class="text-[16px] text-[#6b798d] font-bold">تنظیمات حساب کاربری</span>
    </div>
    <div class="px-12 sm:px-6">
        <form method="post" action="" class="pb-12 mb-12 border-b border-[#e9edf3] sm:pb-6 sm:mb-6">
            <div class="grid grid-cols-3 gap-7 mb-7 md:grid-cols-2 md:gap-3">
                <input name="displayname" type="text" value="<?= DISPLAY_NAME ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="نام و نام خانوادگی">
                <input name="email" type="text" value="<?= @esc_attr($email) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="ایمیل">
                <input name="mobile" type="text" value="<?= @esc_attr($mobile) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="شماره همراه">
                <input name="state" type="text" value="<?= @esc_attr($state) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="استان ">
                <input name="city" type="text" value="<?= @esc_attr($city) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="شهر">
                <input name="postal_code" type="text" value="<?= @esc_attr($postal_code) ?>" class="border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="کد پستی">
            </div>
            <input name="address" type="text" value="<?= @esc_attr($address) ?>" class="w-full mb-7 border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold focus:outline-none" placeholder="آدرس">
            <?= csrf_field() ?>
            <button type="submit" name="submit_edit_account" class='text-[15px] text-[#ffffff] font-bold bg-[#2b4e85] rounded-xl px-9 py-5 shadow-[0px_3px_8px_0px_#2b4e8559]'>ذخیره</button>
        </form>
        <form action="" method="post">
            <div class="grid grid-cols-3 gap-7 mb-8 md:gap-3 md:grid-cols-1">
                <div class="box-password border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold relative">
                    <input type="text" class="focus:outline-none w-full" placeholder="پسورد فعلی" value="*********" disabled>
                    <i class="icon-eyes text-[#7c899c] text-[13px] absolute top-1/2 left-6 -translate-y-1/2- leading-[0] cursor-pointer"></i>
                </div>
                <div class="box-password border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold relative">
                    <input name="new_password" type="text" class="focus:outline-none w-full" placeholder="رمز عبور جدید">
                    <i class="icon-eyes text-[#7c899c] text-[13px] absolute top-1/2 left-6 -translate-y-1/2- leading-[0] cursor-pointer"></i>
                </div>
                <div class="box-password border border-[#e5e8f0] rounded-xl px-7 py-6 text-[12px] text-[#8e99a8] font-bold relative">
                    <input name="repetition_new_password" type="text" class="focus:outline-none w-full" placeholder="تکرار رمز عبور جدید">
                    <i class="icon-eyes text-[#7c899c] text-[13px] absolute top-1/2 left-6 -translate-y-1/2- leading-[0] cursor-pointer"></i>
                </div>
            </div>
            <?= csrf_field() ?>
            <button type="submit" name="change_password" class="text-[15px] text-[#ffffff] font-bold bg-[#2b4e85] rounded-xl px-9 py-5 shadow-[0px_3px_8px_0px_#2b4e8559]">ذخیره</button>
        </form>
    </div>
</div>