<?php
$login_logo = get_field("login_logo", 'option');
$key = "transient_login_" . $_SESSION[MOBILE_SEND_CODE];
?>
<?php get_template_part('template-parts/headers/header-head'); ?>
<div class="min-h-[100vh] flex items-center justify-center login-info">
    <div class="flex flex-col items-center max-w-[426px] min-w-[426px] py-4 tab:min-w-[90%] tab:px-3 ">
        <?php if (isset($login_logo) && !empty($login_logo)) { ?>
            <a href="<?= home_url() ?>" class="max-w-[150px] max-h-[150px] mb-36 a-md:mb-12 logo-login">
                <?= @wp_get_attachment_image($login_logo, 'full', false, ['class' => 'w-full h-full object-contain']) ?>
            </a>
        <?php } ?>
        <div class="flex flex-col login w-full">
            <p class='text-[13px] text-[#7d9898] font-bold mb-[43px] a-md:mb-4'>شماره همراه خود را وارد
                نمایید</p>
            <form action="" class="flex flex-col">
                <div class="mb-10 flex flex-col gap-4 a-md:gap-2 a-md:mb-4">
                    <input type="text" name="mobile" class='drop-shadow-input-login text-[15px] text-[#3c5858] font-bold rounded-[20px] b border border-[#e5f1f1] w-full px-6 py-5 focus:outline-none placeholder:text-[13px] placeholder:text-[#6c8c8c] tab:text-[13px]' placeholder="شماره همراه یا ایمیل">
                </div>
                <button type="submit" class="text-[19px] text-[#ffffff] font-bold bg-[#19d08a] rounded-[20px] px-[49px] py-[22px] drop-shadow-button-cart self-end a-md:py-3 a-md:text-[17px] a-md:rounded-xl a-md:px-9">
                    ادامه</button>
            </form>
        </div>
        <div class="flex flex-col login-password w-full hidden">
            <div class="flex items-center gap-5 mb-11 a-md:mb-6">
                <span class="shadow-back-login w-8 h-8 cursor-pointer border border-[#eff7f7] flex items-center justify-center rounded-[13px] drop-shadow-back-login"><i class="icon-arrow-right text-[10px] text-[#1cc886]"></i></span>
                <p class='text-[13px] text-[#7d9898] font-bold'>
                    برای ورود به حساب کاربری پسورد خود را وارد نمایید
                </p>
            </div>
            <form action="" class="flex flex-col">
                <div class="mb-10 flex flex-col gap-4 a-md:gap-2 a-md:mb-7">
                    <input name="password" type="text" class="drop-shadow-input-login text-[15px] text-[#3c5858] font-bold rounded-[20px] b border border-[#e5f1f1] w-full px-6 py-5 focus:outline-none placeholder:text-[13px] placeholder:text-[#6c8c8c] tab:text-[13px]" placeholder="پسورد را وارد نمایید ...">
                </div>
                <div class="flex items-center gap-7">
                    <span class='send-code cursor-pointer text-[12px] text-[#233564] font-bold rounded-xl bg-[#edf4f4] px-7 py-7 send-code-again a-md:py-4'>
                        ورود با کد یکبار مصرف
                    </span>
                    <button type="submit" class="text-[19px] text-[#ffffff] font-bold bg-[#19d08a] rounded-[20px] px-[49px] py-[22px] drop-shadow-button-cart mr-auto a-md:py-3 a-md:text-[17px] a-md:rounded-xl a-md:px-9">
                        ادامه
                    </button>
                </div>
            </form>
        </div>
        <div class="flex flex-col login-code w-full hidden">
            <div class="flex items-center gap-5 mb-11 a-md:mb-6">
                <span class="shadow-back-login w-8 h-8 cursor-pointer border border-[#eff7f7] flex items-center justify-center rounded-[13px] drop-shadow-back-login"><i class="icon-arrow-right text-[10px] text-[#1cc886]"></i></span>
                <p class='text-[13px] text-[#7d9898] font-bold'>
                    کد تایید به شماره موبایل
                    <span class="mx-2 mobile-number"></span>
                    ارسال شده است
                </p>
            </div>
            <form action="" class="flex flex-col">
                <div class="mb-10 grid grid-cols-4 ltr gap-3 h-24 box-code-login tab:h-[75px] tab:mb-5 list-code">
                    <input type="number" maxlength="1" class='numeric-input text-[33px] text-[#08c07a] font-bold border border-[#e5f1f1] rounded-[20px] flex items-center justify-center focus:outline-none text-center focus:border-[#38d69a]'>
                    <input type="number" class='numeric-input text-[33px] text-[#08c07a] font-bold border border-[#e5f1f1] rounded-[20px] flex items-center justify-center focus:outline-none text-center focus:border-[#38d69a]' maxlength="1">
                    <input type="number" class='numeric-input text-[33px] text-[#08c07a] font-bold border border-[#e5f1f1] rounded-[20px] flex items-center justify-center focus:outline-none text-center focus:border-[#38d69a]' maxlength="1">
                    <input type="number" class='numeric-input text-[33px] text-[#08c07a] font-bold border border-[#e5f1f1] rounded-[20px] flex items-center justify-center focus:outline-none text-center focus:border-[#38d69a]' maxlength="1">
                </div>
                <div class="flex items-center gap-7">
                    <span class='send_code_again cursor-pointer text-[12px] text-[#233564] font-bold rounded-xl bg-[#edf4f4] px-7 py-7 send-code-again a-md:py-4'>
                        ارسال مجدد کد
                    </span>
                    <span class="countdown text-[20px] text-[#f23248] font-bold ltr a-md:text-[15px]" data-time="<?= get_remaining_time($key) ?>">00 : 00</span>
                    <button type="submit" class="text-[19px] text-[#ffffff] font-bold bg-[#19d08a] rounded-[20px] px-[49px] py-[22px] drop-shadow-button-cart mr-auto a-md:py-3 a-md:text-[17px] a-md:rounded-xl a-md:px-9">
                        ادامه
                    </button>
                </div>
            </form>
        </div>
        <div class="flex flex-col w-full login-password-name hidden">
            <div class="flex items-center gap-5 mb-11 a-md:mb-6">
                <span class="shadow-back-login min-w-[32px] h-8 cursor-pointer border border-[#eff7f7] flex items-center justify-center rounded-[13px] drop-shadow-back-login"><i class="icon-arrow-right text-[10px] text-[#1cc886]"></i></span>
                <p class='text-[13px] text-[#7d9898] font-bold'>
                    شماره
                    <span class="mx-2 mobile-number"></span>
                    در سیستم ثبت نشده است ، شما در حال ثبت نام هستید
                </p>
            </div>
            <form action="" class="flex flex-col" method="post">
                <div class="mb-10 flex flex-col gap-4 a-md:gap-2 a-md:mb-7">
                    <input name="displayname" type="text" class='drop-shadow-input-login text-[15px] text-[#3c5858] font-bold rounded-[20px] b border border-[#e5f1f1] w-full px-6 py-5 focus:outline-none placeholder:text-[13px] placeholder:text-[#6c8c8c] tab:text-[13px]' placeholder="نام و نام خانوادگی">
                    <input name="password" type="text" class='passwordInput drop-shadow-input-login text-[15px] text-[#3c5858] font-bold rounded-[20px] b border border-[#e5f1f1] w-full px-6 py-5 focus:outline-none placeholder:text-[13px] placeholder:text-[#6c8c8c] tab:text-[13px]' placeholder="پسورد دلخواهتان را وارد نمایید">
                </div>
                <div class="mb-10 relative a-md:mb-4">
                    <div class="flex items-center justify-between mb-1">
                        <span class='text-[12px] text-[#233564] font-bold'>قوی بودن پسورد</span>
                        <span class='status-password text-[15px] text-[#233564] font-bold'>قوی</span>
                    </div>
                    <div class="grid grid-cols-4 ltr gap-[5px] h-2 rounded-lg overflow-hidden color-status-password">
                        <span class="bg-[#eee]"></span>
                        <span class="bg-[#eee]"></span>
                        <span class="bg-[#eee]"></span>
                        <span class="bg-[#eee]"></span>
                    </div>
                    <ul class="flex flex-col gap-3 absolute -left-8 -translate-x-full bottom-0 pr-8 border-r border-[#e2ecec] check-list-password a-md:relative a-md:translate-x-0 a-md:border-0 a-md:p-0 a-md:left-0 a-md:grid a-md:grid-cols-2 a-md:mt-4">
                        <li class='lengthRegex flex items-center gap-3 text-[12px] text-[#577676] font-bold'>
                            <i class="icon-close text-[8px] text-[#6c8c8c]"></i>
                            کاراکتر 8 الی 20
                        </li>
                        <li class='numberRegex flex items-center gap-3 text-[12px] text-[#577676] font-bold'>
                            <i class="icon-close text-[8px] text-[#6c8c8c]"></i>
                            قــــرار دادن عــدد
                        </li>
                        <li class='lowercaseRegex flex items-center gap-3 text-[12px] text-[#577676] font-bold'>
                            <i class="icon-close text-[8px] text-[#6c8c8c]"></i>
                            حــروف کـوچــــک
                        </li>
                        <li class='uppercaseRegex flex items-center gap-3 text-[12px] text-[#577676] font-bold'>
                            <i class="icon-close text-[8px] text-[#6c8c8c]"></i>
                            حــــروف بــــــــزرگ
                        </li>
                    </ul>
                </div>
                <button type="submit" class="text-[19px] text-[#ffffff] font-bold bg-[#19d08a] rounded-[20px] px-[49px] py-[22px] drop-shadow-button-cart self-end a-md:py-3 a-md:text-[17px] a-md:rounded-xl a-md:px-9">
                    ادامه</button>
            </form>
        </div>
    </div>
</div>
<?php get_template_part('template-parts/footers/footer-foot'); ?>