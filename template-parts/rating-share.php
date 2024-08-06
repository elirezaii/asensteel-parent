        <div class="border border-[#deecec] rounded-[20px] py-[70px] mb-6 a-xl:p-6 rating-post" id="Box-rating-Share">
            <div class="max-w-[460px] flex flex-col gap-6 m-auto">
                <div class="flex items-end justify-between a-sm:flex-col a-sm:items-center">
                    <span class='text-[14px] text-[#233564] font-bold'>
                        چه امتیازی به این پست و محتوای آن میدهید :
                    </span>
                    <div class="flex flex-col items-end">
                        <div class="leading-[1]">
                            <i class="icon-menu2 text-[18px] text-[#ff6600] pr-2"></i>
                            <ins class='text-[54px] text-[#233564] font-bold no-underline avgRating'><?= avg_rating_post() ?></ins>
                            <span class='text-[19px] text-[#b4bdd4] font-bold'>/</span>
                            <ins class='text-[21px] text-[#233564] font-bold no-underline'>5</ins>
                        </div>
                        <span class='text-[12px] text-[#233564] font-bold flex items-center gap-1'>
                            از رای کاربران
                            <ins class='text-[14px] no-underline countRating'><?= count_rating_post() ?></ins>
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-3 box-list-rating-single a-md:gap-2 rating-list-text" data-id="<?php the_ID() ?>">
                    <span class="item text-[14px] text-[#3e6c6c] font-bold bg-[#f9fafa] grow px-5 py-[14px] rounded-[9px] text-center cursor-pointer a-md:px-2 a-md:py-2" data-count="3">بد
                        بود</span>
                    <span class="item text-[14px] text-[#3e6c6c] font-bold bg-[#f9fafa] grow px-5 py-[14px] rounded-[9px] text-center cursor-pointer a-md:px-2 a-md:py-2" data-count="4">متوسط
                        بود</span>
                    <span class="item text-[14px] text-[#3e6c6c] font-bold bg-[#f9fafa] grow px-5 py-[14px] rounded-[9px] text-center cursor-pointer a-md:px-2 a-md:py-2" data-count="5">عالی
                        بود</span>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between mb-9 gap-4 a-md:flex-col a-sm:mb-6">
            <div class="flex items-center gap-5">
                <span class='text-[13px] text-[#94a8a8] font-bold'>
                    <span class="hidden a-md:inline-block">اشتراک</span>
                    <span class="inline-block a-md:hidden">اشتراک این محتوا با دوستان</span>
                </span>
                <?php
                $title = urlencode(get_the_title());
                $url = urlencode(get_permalink());
                $homeurl = urlencode(get_bloginfo('url'));
                ?>
                <ul class="flex items-center flex-wrap" id="SocialMedia">
                    <li>
                        <a href="whatsapp://send?text=<?= $url  ?>" data-action="share/whatsapp/share" title="whatsapp" rel="noreferrer nofollow noopener" target="_blank" class='text-[13px] text-[#233564] font-bold px-[10px] py-1'>
                            واتساپ
                        </a>
                    </li>
                    <li>
                        <a href="https://telegram.me/share/url?url=<?= $url  ?>&amp;text=<?= $title ?>:<?= $homeurl ?>" title="telegram" rel="noreferrer nofollow noopener" target="_blank" class='text-[13px] text-[#233564] font-bold px-[10px] py-1'>
                            تــلگرام
                        </a>
                    </li>
                    <li>
                        <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url=<?= $url  ?>&amp;title=<?= $title ?>&amp;source=<?= $homeurl ?>" target="_blank" title="Share on LinkedIn" rel="noreferrer nofollow noopener" class='text-[13px] text-[#233564] font-bold px-[10px] py-1'>
                            لینکدین
                        </a>
                    </li>
                    <li>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $url  ?>&amp;t=<?= $title ?>" title="Share on Facebook" target="_blank" rel="noreferrer nofollow noopener" class='text-[13px] text-[#233564] font-bold px-[10px] py-1'>
                            فیسبوک
                        </a>
                    </li>
                    <li>
                        <a href="https://twitter.com/intent/tweet?source=<?= $url  ?>&amp;text=<?= $title ?>:<?= $homeurl ?>" target="_blank" title="Tweet" rel="noreferrer nofollow noopener" class='text-[13px] text-[#233564] font-bold px-[10px] py-1'>
                            توییتر
                        </a>
                    </li>
                </ul>
            </div>
            <div class="flex items-center gap-2 a-md:flex-row-reverse">
                <span class='text-[14px] text-[#233564] font-bold copy-link cursor-pointer' data-url="<?= get_attachment_link(get_the_ID(), true); ?>"><?= get_attachment_link(get_the_ID(), true); ?></span>
                <span class='text-[13px] text-[#94a8a8] font-bold'>آدرس کوتاه اشتراک</span>
            </div>
        </div>