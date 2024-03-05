<?php
/* template name: تماس با ما */
acf_form_head();
$page_id = find_page_id('templates/template-contact.php');

$title_map = get_field("title_map");
$list_map = get_field("list_map");
$adress = get_field("adress");
$call_center = get_field("call_center");
$email = get_field("email");
$social = get_field("social");
$barcode = get_field("barcode");
$title_contact_form = get_field("title_contact_form");
$banner = get_field("banner");

?>
<?php get_header(); ?>

<main class="container 2xl m-auto py-12 a-md:py-8 a-md:pt-6">
    <div class="flex items-stretch gap-12 a-sxl:gap-5 lx:flex-col">
        <div class="grow">
            <div class="flex flex-col">
                <div class="flex items-stretch gap-12 mb-12 a-sxl:gap-5 a-md:flex-col lx:mb-6">
                    <div class="min-w-[490px] a-md:min-w-full a-md:mb-6 lx:min-w-[550px]">
                        <span class='title-contact text-[24px] text-[#233564] font-black flex mb-8 leading-[1] ml:text-[20px]'>
                            <span><?php the_title() ?></span>
                        </span>
                        <?php if (isset($barcode) && !empty($barcode)) { ?>
                            <div class="flex items-center justify-between gap-1 mb-8">
                                <div class="flex flex-col">
                                    <?php if (isset($barcode['title']) && !empty($barcode['title'])) { ?>
                                        <span class='text-[33px] text-[#233564] font-black ml:text-[25px]'>
                                            <?= @esc_attr($barcode['title']) ?>
                                        </span>
                                    <?php } ?>
                                    <?php if (isset($barcode['des']) && !empty($barcode['des'])) { ?>
                                        <span class='text-[13px] text-[#f23248] font-bold flex items-center gap-2'>
                                            <i class='icon-alert text-[13px]'></i>
                                            <?= @esc_attr($barcode['des']) ?>
                                        </span>
                                    <?php } ?>
                                </div>
                                <?= @wp_get_attachment_image($barcode['pic'], 'full', false, ['class' => '']) ?>
                            </div>
                        <?php } ?>
                        <ul class="flex flex-col gap-5">
                            <li class="flex items-center gap-4 tab:flex-wrap tab:bg-[#fafafa] tab:p-3 tab:rounded-xl">
                                <?php if (isset($adress['title']) && !empty($adress['title'])) { ?>
                                    <span class='text-[12px] text-[#233564] font-bold flex items-center gap-4 grow tab:w-full tab:text-[13px]'>
                                        <i class="icon-map text-[14px] text-[#f23248]"></i>
                                        <?= @esc_attr($adress['title']) ?>
                                    </span>
                                <?php } ?>
                                <?php if (isset($adress['link']) && !empty($adress['link']['url']) && !empty($adress['link']['title'])) { ?>
                                    <a href="<?= @esc_attr($adress['link']['url']) ?>" target="_blank" rel="noreferrer nofollow noopener" class='text-[12px] text-[#233564] font-bold tab:text-[13px]'>
                                        <?= @esc_attr($adress['link']['title']) ?>
                                    </a>
                                <?php } ?>
                            </li>
                            <?php if (isset($call_center['list']) && !empty($call_center['list'])) { ?>
                                <li class="flex items-center gap-4 leading-[1] tab:flex-wrap tab:bg-[#fafafa] tab:p-3 tab:rounded-xl">
                                    <?php if (isset($call_center['title']) && !empty($call_center['title'])) { ?>
                                        <span class='text-[12px] text-[#233564] font-bold flex items-center gap-4 grow tab:w-full tab:text-[13px]'>
                                            <i class="icon-call1 text-[14px] text-[#f23248]"></i>
                                            <?= @esc_attr($call_center['title']) ?>
                                        </span>
                                    <?php } ?>
                                    <?php foreach ($call_center['list'] as $key => $value) {
                                    ?>
                                        <a href="<?= @esc_attr($value['link']['url']) ?>" rel="noreferrer nofollow noopener" class='text-[28px] text-[#233564] font-bold flex flex-row-reverse items-center gap-1 tab:text-[20px]'>
                                            <span><?= @esc_attr($value['link']['title']) ?></span>
                                        </a>
                                    <?php } ?>
                                </li>
                            <?php } ?>
                            <?php if (isset($email['list']) && !empty($email['list'])) { ?>
                                <li class="flex items-center gap-4 tab:flex-wrap tab:bg-[#fafafa] tab:p-3 tab:rounded-xl">
                                    <?php if (isset($email['title']) && !empty($email['title'])) { ?>
                                        <span class='text-[12px] text-[#233564] font-bold flex items-center gap-4 grow tab:w-full tab:text-[13px]'>
                                            <i class="icon-email text-[14px] text-[#f23248]"></i>
                                            <?= @esc_attr($email['title']) ?>
                                        </span>
                                    <?php } ?>
                                    <?php foreach ($email['list'] as $key => $value) {
                                    ?>
                                        <a href="<?= @esc_attr($value['link']['url']) ?>" rel="noreferrer nofollow noopener" class='text-[12px] text-[#233564] font-bold '>
                                            <?= @esc_attr($value['link']['title']) ?>
                                        </a>
                                    <?php } ?>
                                </li>
                            <?php } ?>
                            <?php if (isset($social['list']) && !empty($social['list'])) { ?>
                                <li class="flex items-center gap-4 tab:flex-wrap tab:bg-[#fafafa] tab:p-3 tab:rounded-xl">
                                    <?php if (isset($social['title']) && !empty($social['title'])) { ?>
                                        <span class='text-[12px] text-[#233564] font-bold flex items-center gap-4 grow tab:w-full tab:text-[13px]'>
                                            <i class="icon-chat1 text-[14px] text-[#f23248]"></i>
                                            <?= @esc_attr($social['title']) ?>
                                        </span>
                                    <?php } ?>
                                    <?php foreach ($social['list'] as $key => $value) {
                                    ?>
                                        <a href="<?= @esc_attr($value['link']['url']) ?>" rel="noreferrer nofollow noopener" class='text-[12px] text-[#233564] font-bold'>
                                            <?= @esc_attr($value['link']['title']) ?>
                                        </a>
                                    <?php } ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <div class="grow">
                        <?php if (isset($title_contact_form) && !empty($title_contact_form)) { ?>
                            <span class="title-contact text-[14px] text-[#233564] flex mb-8">
                                <span><?= @esc_attr($title_contact_form) ?></span>
                            </span>
                        <?php } ?>
                        <div class="box-contactus tab:order-2">
                            <?php ft_contact_form(); ?>
                        </div>
                    </div>
                </div>
                <?php if (isset($banner) && !empty($banner)) { ?>
                    <div>
                        <?= @wp_get_attachment_image($banner, 'full', false, ['class' => 'max-h-[240px] w-full object-cover rounded-xl']) ?>
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="min-w-[530px] flex flex-col a-sxl:min-w-[450px] lx:min-w-full">
            <?php if (isset($title_map) && !empty($title_map)) { ?>
                <span class="title-contact text-[14px] text-[#233564] flex mb-8">
                    <span><?= @esc_attr($title_map) ?></span>
                </span>
            <?php } ?>
            <div class="box-map relative rounded-xl overflow-hidden grow">
                <?php if (isset($list_map[0]) && !empty($list_map[0])) { ?>
                    <div id="mapcontact" class="w-full h-full max-h-[600px] min-h-[400px]" data-pic="<?= THEME_URL ?>/assets/img/map.png" data-lat="<?= @$list_map[0]['lat'] ?>" data-lng="<?= @$list_map[0]['lng'] ?>">
                    </div>
                    <div class="h-[53px] flex items-stretch gap-3 absolute left-7 right-7 bottom-7 z-[999] list-direction-map tab:flex-wrap tab:h-max tab:justify-center">
                        <a href="<?= @esc_attr($list_map[0]['balad']) ?>" target="_blank" rel="noreferrer nofollow noopener" class="balad flex items-center justify-center p-2 bg-white rounded-xl shadow-[0px_2px_0px_0px_#DDE4ED80] w-[56px]">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="27" height="27" viewBox="0 0 27 27">
                                <g>
                                    <g>
                                        <image width="27" height="27" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABsAAAAbCAYAAACN1PRVAAAEgUlEQVRIS71Wa2wUVRT+7szszK67pS1Uu21asKW11S1aG0QqgaoR00gqUoJtfSJdTWkT4yNGC8bEiIYfJMZIiCH+KYnaP2Csj4CiYjFQLEKxlYYUcbEPC22ple12d3ZmrmdmKe26XfoIev/N3HPOd79zvnPuZaBVkL2xJqwGt+g6zzS/NS2EdHch7lv1OnRdNX/NaImijO+bt6Gvvw2SpFg+giD0KYq8o/1cw7vswXu3VnSdPtMoCgLAmGVwPcEi8XTccmuul+VlVLbqGl+KCM5/AgZODEW0s9z0iiHOMX9ynq43MzM2Je0Sy0mvvATOk/8XsEUpZUME9C9mQaSlLkPJym0kkPjaEEUdkhimU1OeaE0lkHFvi9na+xspjTwKLBwGsjINlD+kgmo75RoNzENPfx56+3PpQBJsttD0YG88z2NqphJY/uKT2FhRQ1KKSNhapojGVWsAakiGr7sA+5s3wdfjwQ0OPUb6UczqawJDlIQoZmrYjrzsVngfrUdYkyP2IrUGGbK//ECQek+xAclOyEoIwYAdjV+8hl+7VuFIy5tRfTZ7MFEEG/FDajkNoW+QKBEqYRnuBdCW3wYx1Y7gqB27G3fik70fYWDwp6tNPTswbgfzj8H25VGwgSBgEnUmAIHLBEpkk2Woa4qh3AT80lEK78vAwNCxOYIxB6TmUxDbeoAFKcD63UDm3UDfSWDvc8DFPuieNBgP3AE1kIRyrxudZ7uhyFKUsCw1XrNmFVughUTYPj0MdnEMqNoJLK+bCHJiD7DnafD5CsLlK2FzKqjaPA8/HjPgcESL+NpgWcdRXVkPPcAIrBlsmHJW9zWQs3oiyh9HgffuobSKUNeXQE5S8HitA4eOyKTMSO9NWzNNs8F9ow+1T74AUdIgNbVAOD8CFFcRu48nIux7FvjhQ/B0F7RHVsDgAtZ5nejolKAoMwTjnFFLcWx+4kVkZP4Gvf0CbN+1U48RjqcUWFgM9P5MimgCqOm1ElLk0iycPcPx8DMJUCkJZjvOiJlpFFIdKC5qwoY1OxAKu0j2nRBP+WiDNs1Dmw1OytQLMqCtuB2KS8db2x3Y1WCHyxnNypoH8QRibprsDEPAY2vfQeGSgwSeCMF3AcK5P8ECQXCHAuNmN/jiNMguA4cOSvC+4iS/WFZXwbbWqTGzcZx+ZOYFsW71+yhaQuKwiTB0GziNKiYyCNTYdDPiqwMyXn3bgb/9DLL5b4plMXupenCIjhM1riYkxK0hyw0RBXmHUeT5Fqkp5yHLYwiMMXT5BHy2X8bn38hWjU2g2ARGollgnkXVNBvjgF1BNVMapnnJmEGSvkzTQbVEMDwiWFeQKfMrL4qpaY2DZbs3xGcWJaeIMDjJ21IrCWTSsyUuyPhG3Jt6Ws+5GDA2zHLcFb2U8PS5+M/Ghy7ofnZn/qaGkWH/U4Iw6Xk1mygzsDUMA4mJrn2srGz7ws7jbQdIcvnTVnkGgWNMqM4G+O/5nsJSi85dnlp3KOSvGR1Vl1EhJ70D5hJ9kg+HKsnCiYSEpA9aO3Z1/wN6ZiFXclVmQQAAAABJRU5ErkJggg==">
                                        </image>
                                    </g>
                                </g>
                            </svg>
                        </a>
                        <a href="<?= @esc_attr($list_map[0]['neshan']) ?>" target="_blank" rel="noreferrer nofollow noopener" class="neshan flex items-center justify-center p-2 bg-white rounded-xl shadow-[0px_2px_0px_0px_#DDE4ED80] w-[56px]">
                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="30px" height="30px" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <g>
                                    <path style="opacity:0.745" fill="#f7adae" d="M 13.5,1.5 C 13.0269,2.90632 12.0269,3.57298 10.5,3.5C 10.9731,2.09368 11.9731,1.42702 13.5,1.5 Z">
                                    </path>
                                </g>
                                <g>
                                    <path style="opacity:0.998" fill="#e46f6f" d="M 24.5,7.5 C 24.427,9.02694 25.0937,10.0269 26.5,10.5C 27.1098,11.391 27.4431,12.391 27.5,13.5C 25.6431,14.7652 23.9764,14.4318 22.5,12.5C 20.2859,8.05047 16.6192,6.3838 11.5,7.5C 9.37955,6.59665 9.04622,5.26332 10.5,3.5C 12.0269,3.57298 13.0269,2.90632 13.5,1.5C 15.0894,0.37892 16.7561,0.545587 18.5,2C 20.9962,3.33105 22.9962,5.16438 24.5,7.5 Z">
                                    </path>
                                </g>
                                <g>
                                    <path style="opacity:1" fill="#f78987" d="M 10.5,3.5 C 9.04622,5.26332 9.37955,6.59665 11.5,7.5C 9.83333,8.5 8.5,9.83333 7.5,11.5C 7.36784,8.99309 6.36784,8.32642 4.5,9.5C 5.5,6.5 7.5,4.5 10.5,3.5 Z">
                                    </path>
                                </g>
                                <g>
                                    <path style="opacity:0.263" fill="#f1cdcd" d="M 24.5,7.5 C 25.9063,7.97306 26.573,8.97306 26.5,10.5C 25.0937,10.0269 24.427,9.02694 24.5,7.5 Z">
                                    </path>
                                </g>
                                <g>
                                    <path style="opacity:1" fill="#51c09b" d="M 20.5,13.5 C 21.4127,16.2068 20.4127,18.3734 17.5,20C 14.3061,21.0807 11.9728,20.2474 10.5,17.5C 9.57753,13.435 11.0775,11.1017 15,10.5C 17.3759,10.6846 19.2092,11.6846 20.5,13.5 Z">
                                    </path>
                                </g>
                                <g>
                                    <path style="opacity:1" fill="#ed555a" d="M 7.5,11.5 C 6.59603,12.209 6.26269,13.209 6.5,14.5C 5.5,14.5 4.5,14.5 3.5,14.5C 4.30071,12.9582 4.63404,11.2915 4.5,9.5C 6.36784,8.32642 7.36784,8.99309 7.5,11.5 Z">
                                    </path>
                                </g>
                                <g>
                                    <path style="opacity:0.898" fill="#ea9394" d="M 4.5,9.5 C 4.63404,11.2915 4.30071,12.9582 3.5,14.5C 2.83333,14.5 2.5,14.8333 2.5,15.5C 1.95691,15.44 1.62358,15.1067 1.5,14.5C 2.69626,12.8554 3.69626,11.1887 4.5,9.5 Z">
                                    </path>
                                </g>
                                <g>
                                    <path style="opacity:0.922" fill="#83d2b7" d="M 20.5,13.5 C 19.2092,11.6846 17.3759,10.6846 15,10.5C 11.0775,11.1017 9.57753,13.435 10.5,17.5C 9.30541,17.1344 8.63874,16.301 8.5,15C 9.726,9.22166 13.0593,7.38832 18.5,9.5C 19.7051,10.5769 20.3718,11.9102 20.5,13.5 Z">
                                    </path>
                                </g>
                                <g>
                                    <path style="opacity:0.995" fill="#4f657a" d="M 22.5,12.5 C 23.9764,14.4318 25.6431,14.7652 27.5,13.5C 27.8787,19.1868 25.2121,23.1868 19.5,25.5C 19.0269,24.0937 18.0269,23.427 16.5,23.5C 20.829,21.18 22.829,17.5134 22.5,12.5 Z">
                                    </path>
                                </g>
                                <g>
                                    <path style="opacity:1" fill="#4e677f" d="M 7.5,11.5 C 6.74345,18.401 9.74345,22.401 16.5,23.5C 18.0269,23.427 19.0269,24.0937 19.5,25.5C 17.355,28.6007 14.6884,29.1007 11.5,27C 6.75293,24.4322 3.75293,20.5989 2.5,15.5C 2.5,14.8333 2.83333,14.5 3.5,14.5C 4.5,14.5 5.5,14.5 6.5,14.5C 6.26269,13.209 6.59603,12.209 7.5,11.5 Z">
                                    </path>
                                </g>
                            </svg>
                        </a>
                        <a href="<?= @esc_attr($list_map[0]['google']) ?>" target="_blank" rel="noreferrer nofollow noopener" class="google flex items-center justify-center p-2 bg-white rounded-xl shadow-[0px_2px_0px_0px_#DDE4ED80] w-[56px]">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="28" viewBox="0 0 20 28">
                                <g>
                                    <g>
                                        <image width="20" height="28" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAcCAYAAABh2p9gAAAErUlEQVRIS41WC2wUVRS9973Zzuy226VAC1iElABZ5ZeUZcEKBeyWj5XGNlRxNQRQUCRqGj8EhaREIEikEmOMFX8YmwKbKqRFPhWMBYPYIohKoEAMokagUvrZXWZn3jzfbLPtfqbqSyaZee/cc8/9vLuLMMAavq47W4qEZnHEfOTGCAORcYNfVRy2lnHjB397ZCkGrUwxeXPsc1wO2tpXC/unxZk7/pxzDrmZDu5SbC2A+PbRtfbaZPsEwiHLutzK0NCnwm5aMtAQmzkOOfqY7+aSGDaG3Y4Vxx/BmzF8H+Fd93W5wzPgmIMGR3CeKNwkyFJskJth7yOLEhgAzIlnpYkO31Ef/m1uRS35nAkZV+w5p9aOeuXew65Z4GRBcdCrwiRLt0kwOtMeBffu9i8UpGlIvzy43l7SR3h7fv5m1NirGkiwcdTzsCunHOxGGIjBwEYJ5LkcIGHMhUUpDBloxnl/U+WUOuwq8g5RgV8Rnl2UM1C4CjXD/LB55DMARAJ3JjmSQekxDVAh3FgkFE9NVOgALb0VgiO3/ARj2AzsXDB5iarJdf1J5ZChh6Ah8wG9buyqVV+8Nfnj2FnFXk6v/6FulUL6S9HwhDKmXOPB3A3IaQ/oCpmH7UWedwzANQntoVLImdv2Eb5+60mLAMG3Ndhi6NQDNMx77l4PLO0qmuSIuAFv+rwNor8eihnyOxRk7w1wVfy2AAv0w1aERW+o67hmbAnlbuNa+neCzBGFCcKdeMPnPQScz49WWyizjesE5xOXQJKhEGfqx60I527jlarr3Wo1q0GEnd4HEV3wCbb7vLUi0X6uEaDZYchccQHQwYAQrKKz9Y1WhAXv7WtUs2pKkNtjnRdTuB3b53lfYypsInYGzuUXQRoeAh4hgBJ0UBmLsEA7E09aVb98cX0kvFtGEQ6QBH+E4kq8VTzjfk0zTjj9lyHtno5o2P0Vh9tIoFqYNYOhp11igxat6fY+2647aT+qFy3yF1YQPchrptrCd34/l5Z/wx1PFu9aQgY3DTss75gDV1kGKOI7dZGG1iWB0ujV05vpMh7Bvn6LB1Nx2TREvrqjkJ/Uskk66qlc4lYwmRScKQ+c7L3LvIqwpk3fcAIz49HmZaOE8aqu6awunCdlomZVI0DKP2ip+HxlNPQYgh+QxzOFtYpZ4IztSUTnO4MT2PaeSZLTisycFAQv88HoOV0c6EwgjCo9Qf16BGvNsSSJ0A6qefrLXdOomICiNslzRuAJV7ttRmFb2b7v4wqZGAXfT94Ep/HiWS1bX9kxm+iAYkQID0kLBT8fFHyqdeGhDxPTlAQ083mxubrxhb8KF/4prpRsUVFTq4R0x6lH91amOLLK8sT9jw2jIXY6DVluaqAibRSOj15M5gYwkNI/KT9SMQeT9vgfFLPxQMqERuhW7WTKudLAr1ZiBiQ0wdMCZZ9xRh7vS7hBIJTdUflL8Vc7LPsnvm2sANPry0cyjVwQ6e8dKYS38TFDJ572vG/dkP9FaHJ4AuW7gOFS890AqfKHJXsGVJfSh1YqJzWW+ORuexMx/zkoNK/l4d3XBgr3fxHO+XqZ0nO9+2dNjpz/sayh9N/IzLN/AOkf1f9r//tmAAAAAElFTkSuQmCC">
                                        </image>
                                    </g>
                                </g>
                            </svg>
                        </a>
                        <div class="flex items-center rounded-xl bg-white grow box-select-location tab:w-full">
                            <span class="text-[13px] text-[#8ea9a9] font-bold whitespace-nowrap pr-5 border-r border-[#e4e8ef]">
                                مشاهده آدرس
                            </span>
                            <select class="select2">
                                <?php foreach ($list_map as $key => $value) { ?>
                                    <option value="<?= $key ?>" data-lat="<?= @esc_attr($value['lat']) ?>" data-lng="<?= @esc_attr($value['lng']) ?>" data-balad="<?= @esc_attr($value['balad']) ?>" data-neshan="<?= @esc_attr($value['neshan']) ?>" data-google="<?= @esc_attr($value['google']) ?>">
                                        <?= @esc_attr($value['title']) ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</main>
<?php get_footer(); ?>