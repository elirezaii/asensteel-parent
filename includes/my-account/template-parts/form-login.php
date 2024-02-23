<?php get_header() ?>
<?php
$pic_logo_login = get_field("pic_logo_login", 'option');
$special_text_user_account = get_field("special_text_user_account", 'option');
?>
<div class="min-h-[100vh] flex items-center justify-center login-info">
    <div class="flex flex-col items-center max-w-[360px] min-w-[360px] tab:min-w-[90%]">
        <div class="w-[62px] h-[62px] p-3 relative bg-[#f03147] relative flex items-center justify-center rounded-xl shadow-[0px_2px_0px_0px_#dde4ed80] mb-12">
            <?= @wp_get_attachment_image($pic_logo_login, 'full', false, ['class' => 'w-full h-full object-contain']) ?>
            <svg class="absolute right-[5px] bottom-0 translate-y-[77%]" xmlns="http://www.w3.org/2000/svg" width="26" height="16" viewBox="0 0 26 16">
                <g>
                    <g>
                        <path fill="#f03147" d="M1.75.481l22.184 1.053c1.031.049 1.764.812 1.126 1.502-.51.552-10.809 11.595-11.69 12.537-.578.62-1.884.546-2.403-.114C10.39 14.723 1.135 2.71.493 1.84.023 1.204.613.427 1.75.481z"></path>
                    </g>
                </g>
            </svg>
        </div>
        <div class="flex flex-col items-center login w-full">
            <span class="text-[23px] text-[#5c6a80] font-bold mb-6">سلام ...</span>
            <p class="text-[13px] text-[#9aa6b8] font-bold text-center mb-8 leading-[2]">
                برای ورود و یا ثبت نام ، شماره همراه را وارد نمایید
            </p>
            <form class="mb-16 w-full">
                <div class="h-[62px] flex items-stretch gap-3 mb-14 flex-row-reverse">
                    <input type="text" name="mobile" class="mobile w-full text-[13px] text-[#b0bdd1] font-bold border border-[#e2e8f0] rounded-xl p-3 px-6 flex items-center justify-center focus:outline-none" placeholder="شماره همراه">
                </div>
                <div class="w-full flex gap-5">
                    <button type="submit" class="text-[22px] text-white font-bold rounded-xl bg-[#f03147] flex items-center justify-center py-6 px-5 leading-none w-full">
                        ادامه
                    </button>
                </div>
            </form>
        </div>
        <div class="flex flex-col items-center login-code w-full hidden">
            <span class="text-[23px] text-[#5c6a80] font-bold mb-6">خوش آمدید</span>
            <p class="text-[13px] text-[#9aa6b8] font-bold text-center mb-8 leading-[2]">
                شماره همراه شما <span class="text-[16px] text-[#f03147] font-bold px-3 mobile-number">09120242464</span>
                و برای شما کد تایید ارسال شد
            </p>
            <form class="mb-16">
                <div class="h-[62px] flex items-stretch gap-3 mb-14 flex-row-reverse list-code">
                    <input type="number" class="numeric-input max-w-[82px] text-[23px] text-[#5c6a80] font-bold border border-[#e2e8f0] rounded-xl p-3 flex items-center justify-center text-center focus:outline-none" maxlength="1">
                    <input type="number" class="numeric-input max-w-[82px] text-[23px] text-[#5c6a80] font-bold border border-[#e2e8f0] rounded-xl p-3 flex items-center justify-center text-center focus:outline-none" maxlength="1">
                    <input type="number" class="numeric-input max-w-[82px] text-[23px] text-[#5c6a80] font-bold border border-[#e2e8f0] rounded-xl p-3 flex items-center justify-center text-center focus:outline-none" maxlength="1">
                    <input type="number" class="numeric-input max-w-[82px] text-[23px] text-[#5c6a80] font-bold border border-[#e2e8f0] rounded-xl p-3 flex items-center justify-center text-center focus:outline-none" maxlength="1">
                </div>
                <div class="w-full flex gap-5">
                    <div class="border border-[#e2e8f0] flex gap-4 rounded-xl min-w-[185px] flex items-center justify-center">
                        <span class="text-[17px] text-[#f03147] font-bold countdown ltr">55 : 01</span>
                        <span class="text-[11px] text-[#96a4b9] font-bold send_code_again cursor-pointer">تا ارسال مجدد کد</span>
                    </div>
                    <button class="text-[22px] text-white font-bold rounded-xl bg-[#f03147] flex items-center justify-center py-6 px-5 leading-none w-full">
                        ادامه
                    </button>
                </div>
            </form>
        </div>
        <div class="flex flex-col items-center login-password w-full hidden">
            <span class="text-[23px] text-[#5c6a80] font-bold mb-6">پســــورد</span>
            <p class="text-[13px] text-[#9aa6b8] font-bold text-center mb-8 leading-[2]">
                در صورتی که پسوردتان را فراموش کردید ، از کد یکبار مصرف استفاده نمایید
            </p>
            <form class="mb-16 w-full">
                <div class="h-[62px] flex items-stretch gap-3 mb-14 flex-row-reverse">
                    <input name="password" type="text" class="w-full text-[13px] text-[#b0bdd1] font-bold border border-[#e2e8f0] rounded-xl p-3 px-6 flex items-center justify-center focus:outline-none" placeholder="پسورد">
                </div>
                <div class="w-full flex gap-5">
                    <span class="send-code cursor-pointer text-[13px] text-[#5c6a80] font-bold rounded-xl border border-[#e2e8f0] flex items-center justify-center gap-4 min-w-[185px] ">
                        <i class="icon-mobail text-[#f03147] text-[20px]"></i>
                        ارسال کد یکبار مصرف
                    </span>
                    <button type="submit" class="text-[22px] text-white font-bold rounded-xl bg-[#f03147] flex items-center justify-center py-6 px-5 leading-none w-full">
                        ادامه
                    </button>
                </div>
            </form>
        </div>
        <div class="flex flex-col items-center justify-center">
            <svg class="mb-5" xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21">
                <defs>
                    <clipPath id="vrfza">
                        <path d="M14.08 20.5a2.549 2.549 0 0 1-2.54-2.557v-3.412a2.543 2.543 0 0 1 2.525-2.561h3.396A2.549 2.549 0 0 1 20 14.529v3.41a2.554 2.554 0 0 1-2.54 2.56zm-11.54 0A2.555 2.555 0 0 1 0 17.939v-3.408a2.55 2.55 0 0 1 2.537-2.561H5.92a2.543 2.543 0 0 1 2.54 2.546v3.423a2.548 2.548 0 0 1-2.535 2.56H2.54zM14.08 9.03a2.542 2.542 0 0 1-2.54-2.543V3.061A2.55 2.55 0 0 1 14.077.5h3.384A2.554 2.554 0 0 1 20 3.061V6.47a2.548 2.548 0 0 1-2.536 2.56H14.08zm-11.54 0A2.548 2.548 0 0 1 0 6.474V3.061A2.555 2.555 0 0 1 2.54.5h3.38a2.549 2.549 0 0 1 2.54 2.558V6.47a2.542 2.542 0 0 1-2.524 2.56H5.92z"></path>
                    </clipPath>
                </defs>
                <g>
                    <g>
                        <path fill="#8491a7" d="M14.08 20.5a2.549 2.549 0 0 1-2.54-2.557v-3.412a2.543 2.543 0 0 1 2.525-2.561h3.396A2.549 2.549 0 0 1 20 14.529v3.41a2.554 2.554 0 0 1-2.54 2.56zm-11.54 0A2.555 2.555 0 0 1 0 17.939v-3.408a2.55 2.55 0 0 1 2.537-2.561H5.92a2.543 2.543 0 0 1 2.54 2.546v3.423a2.548 2.548 0 0 1-2.535 2.56H2.54zM14.08 9.03a2.542 2.542 0 0 1-2.54-2.543V3.061A2.55 2.55 0 0 1 14.077.5h3.384A2.554 2.554 0 0 1 20 3.061V6.47a2.548 2.548 0 0 1-2.536 2.56H14.08zm-11.54 0A2.548 2.548 0 0 1 0 6.474V3.061A2.555 2.555 0 0 1 2.54.5h3.38a2.549 2.549 0 0 1 2.54 2.558V6.47a2.542 2.542 0 0 1-2.524 2.56H5.92z"></path>
                    </g>
                    <g clip-path="url(#vrfza)">
                        <path fill="#f03147" d="M9.75-1.625H21.5v12.25H9.75z"></path>
                    </g>
                </g>
            </svg>
            <?php if (isset($special_text_user_account) && !empty($special_text_user_account)) { ?>
                <span class="text-[12px] text-[#9fb1cd] font-bold mb-5">با داشتن حساب کاربری</span>
                <p class="text-[13px] text-[#a9b5c9] font-bold"><?= @esc_attr($special_text_user_account) ?></p>
            <?php } ?>
        </div>
    </div>
</div>
<?php get_template_part('template-parts/footers/footer-foot'); ?>