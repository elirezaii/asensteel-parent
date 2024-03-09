<?php
/* template name: حمل و نقل  */
?>
<?php get_header(); ?>
<div class="py-12 ml:py-4 relative box-transport-h">
    <img src="<?= THEME_URL ?>/assets/img/map-transport.jpg" alt="" class="absolute left-0 z-[-1] h-[80vh] top-10 object-cover">
    <main class="container 2xl m-auto">
        <div class="min-w-[760px] max-w-[760px] mt-10 a-md:max-w-full a-md:min-w-full tab:mt-0">
            <div class="flex flex-col mb-12 tab:mb-4">
                <span class='text-[29px] text-[#233564] font-black mb-2 tab:text-[20px] tab:mb-1'>
                    <?php the_title() ?>
                </span>
                <div class='text-[14px] text-[#233564] font-bold tab:text-[13px]'>
                    <?php the_content() ?>
                </div>
            </div>
            <form action="" method="post" class="calculate-transport grid grid-cols-2 gap-7 a-xl:gap-3 a-md:gap-2 tab:grid-cols-1 box-select-transport">
                <div class="relative box-input">
                    <input type="text" class='search drop-shadow-transport-input text-[14px] text-[#233564] font-bold bg-[#f6fafb] border border-[#e7f2f2] rounded-[13px] px-6 py-5 focus:outline-none w-full a-md:py-4' placeholder="مبدا">
                    <input type="hidden" name="originId">
                    <i class="search-loading absolute left-3 mt-6 top-0 hidden"></i>
                    <ul class="tab-title tab-title-select-transport flex items-center absolute bottom-0 left-0 right-0 hidden">
                    </ul>
                </div>
                <div class="relative box-input">
                    <input type="text" class='search drop-shadow-transport-input text-[14px] text-[#233564] font-bold bg-[#f6fafb] border border-[#e7f2f2] rounded-[13px] px-6 py-5 focus:outline-none w-full' placeholder="مقصد">
                    <input type="hidden" name="destinationId">
                    <i class="search-loading absolute left-3 mt-6 top-0 hidden"></i>
                    <ul class="tab-title tab-title-select-transport flex items-center absolute bottom-0 left-0 right-0 hidden">
                    </ul>
                </div>
                <div class="box-input">
                    <select name="taraabarLoaderTypeIds" class="select2">
                        <option value="1">تریلی بغلدار</option>
                        <option value="2">تریلی چادری</option>
                        <option value="4">تریلی کفی</option>
                        <option value="5">تریلی کمپرسی</option>
                        <option value="7">تک روباز</option>
                        <option value="8">تک کمپرسی</option>
                        <option value="9">تک مسقف</option>
                        <option value="10">جفت روباز</option>
                        <option value="11">جفت کمپرسی</option>
                        <option value="12">جفت مسقف</option>
                        <option value="13">خاور روباز</option>
                        <option value="14">خاور کمپرسی</option>
                        <option value="15">خاور مسقف</option>
                        <option value="17">نیسان</option>
                        <option value="19">وانت</option>
                    </select>
                </div>
                <div class="box-input">
                    <div class="g-recaptcha flex items-center justify-center" data-sitekey="6LcDjUoUAAAAAOuismYfnCBMoOGkf9lzthSQgRuK"></div>
                </div>
                <button type="submit" class='text-[18px] text-[#233564] font-bold bg-[#00ff9c] rounded-[13px] border border-[#4fcd9c] text-center py-5 px-3 cursor-pointer drop-shadow-transport-button a-md:text-[15px] tab:py-3 flex items-center justify-center'>محاسبه
                    کرایه حمل</button>
                <div class="border border-[#d8e8e2] rounded-[13px] flex items-center justify-between px-6 py-2 bg-white">
                    <span class='text-[17px] text-[#233564] font-bold a-md:text-[13px]'>قیمت :</span>
                    <div class="flex items-center gap-2 a-md:gap-1">
                        <span class='price-transport text-[36px] text-[#233564] font-bold a-md:text-[20px]'>0</span>
                        <span class='text-[17px] text-[#233564] font-bold a-md:text-[12px]'>تومان</span>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>
<?php get_template_part('template-parts/footers/footer-foot'); ?>