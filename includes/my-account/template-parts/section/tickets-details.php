<div class="bg-white rounded-xl py-10 mb-10 shadow-[0px_2px_0px_0px_#DDE4ED7F] sm:pt-0 sm:pb-7">
    <div class="px-12 pb-10 mb-12 border-b border-[#e9edf3] flex items-center justify-between xl:flex-col xl:gap-7 sm:p-6 sm:mb-5 sm:items-start">
        <span class="text-[16px] text-[#6b798d] font-bold flex items-center gap-7 sm:flex-wrap">ارسال تیکت
            جدید
            <span class='text-[13px] text-[#6b798d] font-bold'>مشکل در خرید و پرداخت فاکتور سفارش
                اخیرمون</span>
        </span>
        <ul class="flex items-center gap-10 flex-wrap md:grid md:grid-cols-2 md:gap-4">
            <li class="flex items-center gap-1">
                <span class='text-[13px] text-[#8e9cb1] font-bold'>دپارتمان :</span>
                <span class='text-[13px] text-[#47566b] font-bold'>پشتیبانی</span>
            </li>
            <li class="flex items-center gap-1">
                <span class='text-[13px] text-[#8e9cb1] font-bold'>وضعیت :</span>
                <span class='text-[13px] text-[#47566b] font-bold flex gap-2 items-center'>در حال بررسی
                    <em class="w-[14px] h-[6px] bg-[#e3a614] inline-flex rounded-xl"></em>
                </span>
            </li>
            <li class="flex items-center gap-1">
                <span class='text-[13px] text-[#8e9cb1] font-bold'>تاریخ ثبت :</span>
                <span class='text-[13px] text-[#47566b] font-bold'>30 . 12 . 1402</span>
            </li>
            <li class="flex items-center gap-1">
                <span class='text-[13px] text-[#8e9cb1] font-bold'>تاریخ بروزرسانی :</span>
                <span class='text-[13px] text-[#47566b] font-bold'>30 . 12 . 1402</span>
            </li>
        </ul>
    </div>
    <div class="px-12 sm:px-6">
        <div class="flex items-stretch gap-7 mb-5 sm:flex-col">
            <input type="text" placeholder="عنوان تیکت" class="border border-[#e5e8f0] rounded-xl px-7 py-6 text-[13px] text-[#9ea9b8] font-bold focus:outline-none grow">
            <div class="box-select-tickt w-[30%] h-[64px] sm:w-full">
                <select name="" id="" class="select2">
                    <option value="">سفارشات</option>
                    <option value="">فنی</option>
                    <option value="">مشکل</option>
                </select>
            </div>
        </div>
        <div class="border border-[#f4f0e7] rounded-xl flex items-stretch px-6 mb-5 shadow-[0px_0px_1px_0px_#b6c1d640]">
            <span class='text-[13px] text-[#968970] font-bold grow py-5'>تیکت بسته است ، با ارسال پاسخ جدید
                تیکت
                به
                طور اتوخماتیک باز می شود</span>
            <span class='text-[13px] text-[#23457c] font-bold pr-7 border-r border-[#f1ede3] flex items-center'>ارسال
                پاسخ
                جدید</span>
        </div>
        <textarea class="w-full border border-[#e5e8f0] p-8 text-[14px] text-[#95a3b7] font-bold rounded-xl mb-8 focus:outline-none" rows="11" placeholder="متن تیکت خود را اینجا وارد نمایید ..">
                                                                            </textarea>
        <div class="flex justify-between items-start md:flex-col md:gap-4">
            <div class="flex items-start gap-3 md:w-full">
                <div class="flex items-center flex-col gap-3 md:grow ListTicktFile">
                    <label for="file-tickt-1" class="item-file flex items-center justify-between gap-1 p-7 border border-[#e5e8f0] rounded-xl min-w-[300px] cursor-pointer md:w-full md:min-w-0">
                        <span class='text-[13px] text-[#92a3ba] font-bold'>انتخاب فایل</span>
                        <i class="icon-folder text-[#2b4e85] text-[19px]"></i>
                        <input id="file-tickt-1" type="file" class="hidden" name="file-tickt[]">
                    </label>
                </div>
                <i class="copy-add-file-upload border border-[#e5e8f0] icon-plus text-[#2b4e85] text-[16px] rounded-xl p-7 bg-white flex cursor-pointer"></i>
            </div>
            <button class="text-[15px] text-[#ffffff] font-bold bg-[#2b4e85] rounded-xl px-9 py-6 shadow-[0px_3px_8px_0px_#2b4e8559] md:w-full">ارسال</button>
        </div>
        <ul class="pt-12 mt-12 border-t border-[#e9edf3] flex flex-col gap-9 list-tickt">
            <li class="max-w-[700px] flex items-start gap-7">
                <div class="min-w-[47px] min-h-[47px] max-w-[47px] max-h-[47px] object-cover rounded-2xl overflow-hidden sm:hidden">
                    <img src="<?= THEME_URL ?>/assets/img/PIC_PANEL.png" alt="" class="object-cover w-full h-full">
                </div>
                <div class="info">
                    <span class='text-[15px] text-[#5c6a80] font-bold mb-3 flex'>وحید دانافرد</span>
                    <div class='des text-[12px] text-[#9aa7bb] font-bold mb-6 leading-[2]'>
                        لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان
                        گرافیک است. چاپگرها و متون بلکه روزنامه
                        و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و
                        کاربردهای متنوع با هدف بهبود ابزارهای
                        کاربردی می باشد. طراحان رایانه ای علی الخصوص طراحان خلاقی و فرهنگ پیشرو در زبان
                        فارسی ایجاد کرد. در این صورت می توان
                        امید داشت که تمام و دشواری موجود در ارائه راهکارها و شرایط سخت تایپ به پایان رسد
                        وزمان مورد نیاز شاملوابگوی سوالات
                        پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.
                    </div>
                    <div class="sub_items flex items-center gap-5">
                        <a href="#" class='file-attachment text-[12px] text-[#2b4e85] font-bold flex gap-3'>
                            <i class="icon-document text-[19px] text-[#f03147]"></i>
                            فایل ضمیمه
                        </a>
                        <span class='text-[12px] text-[#a5b2c6] font-bold'>30 . 12 . 1402</span>
                    </div>
                </div>
            </li>
            <li class="max-w-[700px] flex items-start gap-7 support">
                <div class="min-w-[47px] min-h-[47px] max-w-[47px] max-h-[47px] object-cover rounded-2xl overflow-hidden sm:hidden">
                    <img src="<?= THEME_URL ?>/assets/img/PIC_PANEL.png" alt="" class="object-cover w-full h-full">
                </div>
                <div class="info">
                    <span class='text-[15px] text-[#5c6a80] font-bold mb-3 flex'>وحید دانافرد</span>
                    <div class='des text-[12px] text-[#9aa7bb] font-bold mb-6 leading-[2]'>
                        لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان
                        گرافیک است. چاپگرها و متون بلکه روزنامه
                        و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و
                        کاربردهای متنوع با هدف بهبود ابزارهای
                        کاربردی می باشد. طراحان رایانه ای علی الخصوص طراحان خلاقی و فرهنگ پیشرو در زبان
                        فارسی ایجاد کرد. در این صورت می توان
                        امید داشت که تمام و دشواری موجود در ارائه راهکارها و شرایط سخت تایپ به پایان رسد
                        وزمان مورد نیاز شاملوابگوی سوالات
                        پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.
                    </div>
                    <div class="sub_items flex items-center gap-5">
                        <a href="#" class='file-attachment text-[12px] text-[#2b4e85] font-bold flex gap-3'>
                            <i class="icon-document text-[19px] text-[#f03147]"></i>
                            فایل ضمیمه
                        </a>
                        <span class='text-[12px] text-[#a5b2c6] font-bold'>30 . 12 . 1402</span>
                    </div>
                </div>
            </li>
            <li class="max-w-[700px] flex items-start gap-7">
                <div class="min-w-[47px] min-h-[47px] max-w-[47px] max-h-[47px] object-cover rounded-2xl overflow-hidden sm:hidden">
                    <img src="<?= THEME_URL ?>/assets/img/PIC_PANEL.png" alt="" class="object-cover w-full h-full">
                </div>
                <div class="info">
                    <span class='text-[15px] text-[#5c6a80] font-bold mb-3 flex'>وحید دانافرد</span>
                    <div class='des text-[12px] text-[#9aa7bb] font-bold mb-6 leading-[2]'>
                        لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان
                        گرافیک است. چاپگرها و متون بلکه روزنامه
                        و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و
                        کاربردهای متنوع با هدف بهبود ابزارهای
                        کاربردی می باشد. طراحان رایانه ای علی الخصوص طراحان خلاقی و فرهنگ پیشرو در زبان
                        فارسی ایجاد کرد. در این صورت می توان
                        امید داشت که تمام و دشواری موجود در ارائه راهکارها و شرایط سخت تایپ به پایان رسد
                        وزمان مورد نیاز شاملوابگوی سوالات
                        پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.
                    </div>
                    <div class="sub_items flex items-center gap-5">
                        <a href="#" class='file-attachment text-[12px] text-[#2b4e85] font-bold flex gap-3'>
                            <i class="icon-document text-[19px] text-[#f03147]"></i>
                            فایل ضمیمه
                        </a>
                        <span class='text-[12px] text-[#a5b2c6] font-bold'>30 . 12 . 1402</span>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>