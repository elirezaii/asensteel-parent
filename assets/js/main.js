

//register Toast 
const Toast = Swal.mixin({
    toast: true,
    position: window.innerWidth <= 768 ? 'bottom-end' : 'top-end',
    showConfirmButton: false,
    timer: 2500,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
})


//Cookie
function getCookie(cookieName) {
    const name = cookieName + "=";
    const decodedCookie = decodeURIComponent(document.cookie);
    const cookieArray = decodedCookie.split(';');
    for (let i = 0; i < cookieArray.length; i++) {
        let cookie = cookieArray[i];
        while (cookie.charAt(0) === ' ') {
            cookie = cookie.substring(1);
        }
        if (cookie.indexOf(name) === 0) {
            return cookie.substring(name.length, cookie.length);
        }
    }
    return "";
}

function setCookie(cookieName, cookieValue, expirationDays) {
    const d = new Date();
    d.setTime(d.getTime() + (expirationDays * 24 * 60 * 60 * 1000));
    const expires = "expires=" + d.toUTCString();
    document.cookie = cookieName + "=" + cookieValue + ";" + expires + ";path=/";
}

function deleteCookie(name) {
    document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
}

// **general 
tabInit();

/**
 * generate tab
 * @param {string} [tabIndex] - The tabIndex is value of data-tabindex in parent tab.
 */
function tabInit(tabIndex) {
    if (typeof tabIndex === "undefined" || tabIndex === null) {
        $('[data-tabindex]').each(function () {
            let ele = $(this),
                dataTabindex = ele.attr('data-tabindex'),
                hasTrueTab = false;
            ele.find(' .tab-content [data-tabc][data-parent="' + dataTabindex + '"]').hide();
            ele.find(' .tab-title  [data-tab][data-parent="' + dataTabindex + '"]').each(function () {
                let i;
                if ($(this).hasClass('active')) {
                    i = $(this).attr('data-tab');
                    ele.find('.tab-content [data-tabc="' + i + '"][data-parent="' + dataTabindex + '"]').addClass('active').show();
                    hasTrueTab = true;
                }
                if (hasTrueTab !== true) {
                    ele.find('.tab-content [data-tabc="' + i + '"][data-parent="' + dataTabindex + '"]:first-of-type').show();
                    ele.find('.tab-title [data-tab="' + i + '"][data-parent="' + dataTabindex + '"]:first-of-type').addClass('active');
                }
            });
            ele.find(' .tab-title [data-tab][data-parent="' + dataTabindex + '"]').click(function () {
                if (!$(this).hasClass('active')) {
                    let t = $(this).attr('data-tab'),
                        oldActiveTab = ele.find(' .tab-title  [data-tab][data-parent="' + dataTabindex + '"].active').attr('data-tab');
                    ele.find(' .tab-title  [data-tab=' + oldActiveTab + '][data-parent="' + dataTabindex + '"]').removeClass('active');
                    ele.find(' .tab-content  [data-tabc=' + oldActiveTab + '][data-parent="' + dataTabindex + '"]').removeClass('active').hide();
                    $(this).addClass('active');
                    ele.find(' .tab-content  [data-tabc="' + t + '"][data-parent="' + dataTabindex + '"]').show();
                }
            });
        });
    } else {
        let dataTabindex = tabIndex;
        tabIndex = '[data-tabindex=' + tabIndex + ']';
        $(tabIndex).find(' .tab-content [data-tabc][data-parent="' + dataTabindex + '"]').hide();
        $(tabIndex).find(' .tab-title [data-tab][data-parent="' + dataTabindex + '"]').each(function () {
            var i;
            if ($(this).hasClass('active')) {
                i = $(this).attr('data-tab');
                $(tabIndex).find(' .tab-content  [data-tabc="' + i + '"][data-parent="' + dataTabindex + '"]').addClass('active').show();
            }
        });
        $(tabIndex).find(' .tab-title  [data-tab][data-parent="' + dataTabindex + '"]').click(function () {
            if (!$(this).hasClass('active')) {
                let t = $(this).attr('data-tab'),
                    oldActiveTab = $(tabIndex).find(' .tab-title  [data-tab][data-parent="' + dataTabindex + '"].active').attr('data-tab');
                $(tabIndex).find(' .tab-title  [data-tab=' + oldActiveTab + '][data-parent="' + dataTabindex + '"]').removeClass('active');
                $(tabIndex).find(' .tab-content  [data-tabc=' + oldActiveTab + '][data-parent="' + dataTabindex + '"]').removeClass('active').hide();
                $(this).addClass('active');
                $(tabIndex).find(' .tab-content  [data-tabc="' + t + '"][data-parent="' + dataTabindex + '"]').show();
            }
        });
    }
    $('body').on('click', '[data-tabindex-current]', function () {
        let dataTabindex = $(this).attr('data-tabindex-current'),
            ele = $('[data-tabindex="' + dataTabindex + '"]'),
            tabCurrent = $(this).attr('data-tab-current');
        ele.find('.tab-title  [data-tab][data-parent="' + dataTabindex + '"]').removeClass('active');
        ele.find('.tab-content  [data-tabc][data-parent="' + dataTabindex + '"]').hide();
        ele.find('.tab-title  [data-tab="' + tabCurrent + '"][data-parent="' + dataTabindex + '"]').addClass('active');
        ele.find('.tab-content  [data-tabc="' + tabCurrent + '"][data-parent="' + dataTabindex + '"]').fadeIn();
    });
}

tabInitializer();

/**
 * initialize custom tabs
 * @param {string} [tabIndex] - The tabIndex is value of data-tabindex-o in parent tab.
 */
function tabInitializer(tabIndex) {
    if (typeof tabIndex === "undefined" || tabIndex === null) {
        $('[data-tabindex-o]').each(function () {
            let ele = $(this),
                dataTabindex = ele.attr('data-tabindex-o'),
                hasTrueTab = false;
            ele.find(' .tab-content-o [data-tabc-o][data-parent-o="' + dataTabindex + '"]').css({
                opacity: 0,
                visibility: 'hidden',
                height: 0
            });
            ele.find(' .tab-title-o  [data-tab-o][data-parent-o="' + dataTabindex + '"]').each(function () {
                let i;
                if ($(this).hasClass('active')) {
                    i = $(this).attr('data-tab-o');
                    ele.find('.tab-content-o [data-tabc-o="' + i + '"][data-parent-o="' + dataTabindex + '"]').addClass('active').css({
                        opacity: 1,
                        visibility: 'visible',
                        height: 'auto'
                    });
                    hasTrueTab = true;
                }
                if (hasTrueTab !== true) {
                    i = ele.find('.tab-title-o [data-tab-o][data-parent-o="' + dataTabindex + '"]:first-of-type').attr('data-tab-o');
                    ele.find('.tab-content-o [data-tabc-o="' + i + '"][data-parent-o="' + dataTabindex + '"]').css({
                        opacity: 1,
                        visibility: 'visible',
                        height: 'auto'
                    });
                    ele.find('.tab-title-o [data-tab-o="' + i + '"][data-parent-o="' + dataTabindex + '"]:first-of-type').addClass('active');
                }
            });
            ele.find(' .tab-title-o [data-tab-o][data-parent-o="' + dataTabindex + '"]').click(function () {
                if (!$(this).hasClass('active')) {
                    let t = $(this).attr('data-tab-o');
                    let oldActiveTab = ele.find(' .tab-title-o  [data-tab-o][data-parent-o="' + dataTabindex + '"].active').attr('data-tab-o');
                    ele.find(' .tab-title-o  [data-tab-o=' + oldActiveTab + '][data-parent-o="' + dataTabindex + '"]').removeClass('active');
                    ele.find(' .tab-content-o  [data-tabc-o=' + oldActiveTab + '][data-parent-o="' + dataTabindex + '"]').removeClass('active').css({
                        opacity: 0,
                        visibility: 'hidden',
                        height: 0
                    });
                    $(this).addClass('active');
                    ele.find(' .tab-content-o  [data-tabc-o="' + t + '"][data-parent-o="' + dataTabindex + '"]').css({
                        opacity: 1,
                        visibility: 'visible',
                        height: 'auto'
                    });
                }
            });
        });
    } else {
        let dataTabindex = tabIndex;
        tabIndex = '[data-tabindex-o=' + tabIndex + ']';
        $(tabIndex).find(' .tab-content-o [data-tabc-o][data-parent-o="' + dataTabindex + '"]').css({
            opacity: 0,
            visibility: 'hidden',
            height: 0
        });
        $(tabIndex).find(' .tab-title-o [data-tab-o][data-parent-o="' + dataTabindex + '"]').each(function () {
            var i;
            if ($(this).hasClass('active')) {
                i = $(this).attr('data-tab-o');
                $(tabIndex).find(' .tab-content-o  [data-tabc-o="' + i + '"][data-parent-o="' + dataTabindex + '"]').addClass('active').css({
                    opacity: 1,
                    visibility: 'visible',
                    height: 'auto'
                });
            }
        });
        $(tabIndex).find(' .tab-title-o [data-tab-o][data-parent-o="' + dataTabindex + '"]').click(function () {
            if (!$(this).hasClass('active')) {
                let t = $(this).attr('data-tab-o');
                let oldActiveTab = $(tabIndex).find(' .tab-title-o [data-tab-o][data-parent-o="' + dataTabindex + '"].active').attr('data-tab-o');
                $(tabIndex).find(' .tab-title-o [data-tab-o=' + oldActiveTab + '][data-parent-o="' + dataTabindex + '"]').removeClass('active');
                $(tabIndex).find(' .tab-content-o [data-tabc-o=' + oldActiveTab + '][data-parent-o="' + dataTabindex + '"]').removeClass('active').css({
                    opacity: 0,
                    visibility: 'hidden',
                    height: 0
                });
                $(this).addClass('active');
                $(tabIndex).find(' .tab-content-o [data-tabc-o="' + t + '"][data-parent-o="' + dataTabindex + '"]').css({
                    opacity: 1,
                    visibility: 'visible',
                    height: 'auto'
                });
            }
        });
    }
    $('body').on('click', '[data-tabindex-o-current]', function () {
        let dataTabindex = $(this).attr('data-tabindex-o-current');
        let ele = $('[data-tabindex-o="' + dataTabindex + '"]');
        let tabCurrent = $(this).attr('data-tab-o-current');
        ele.find(' .tab-title-o [data-tab-o][data-parent-o="' + dataTabindex + '"]').removeClass('active');
        ele.find(' .tab-content-o [data-tabc-o][data-parent-o="' + dataTabindex + ']').css({
            opacity: 0,
            visibility: 'hidden',
            height: 0
        });
        ele.find(' .tab-title-o [data-tab-o="' + tabCurrent + '"][data-parent-o="' + dataTabindex + '"]').addClass('active');
        ele.find(' .tab-content-o [data-tabc-o="' + tabCurrent + '"][data-parent-o="' + dataTabindex + ']').css({
            opacity: 1,
            visibility: 'visible',
            height: 'auto'
        });
    });
}

function increment() {
    $(this).stepUp(1);
}

$(".BoxQuantity .increase").click(function (e) {
    e.preventDefault();
    $(this).parents('.BoxQuantity').find("input")[0].stepUp(1);
});

$(".BoxQuantity .decrease").click(function (e) {
    e.preventDefault();
    $(this).parents('.BoxQuantity').find("input")[0].stepDown(1);

});

const SwiperSliderBlog = new Swiper('.SwiperSliderHome', {
    slidesPerView: 1,
    spaceBetween: 20,
    // Navigation arrows
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
});

const SwiperNavasanFooter = new Swiper('.SwiperNavasanFooter', {
    slidesPerView: "auto",
    spaceBetween: 30,
    autoplay: {
        delay: 1000,
        disableOnInteraction: true
    },
});

const SwiperProducerHome = new Swiper('.SwiperProducerHome', {
    slidesPerView: 1,
    centeredSlides: true,
    spaceBetween: 8,
    autoplay: {
        delay: 5000,
        disableOnInteraction: true
    },
    breakpoints: {
        420: {
            spaceBetween: 24,
            centeredSlides: false,
            slidesPerView: "auto",
        }
    }
});

const SwiperHonors = new Swiper('.SwiperHonors', {
    slidesPerView: "auto",
    spaceBetween: 17,
});

const SwiperHashtag = new Swiper('.SwiperHashtag', {
    slidesPerView: "auto",
    spaceBetween: 12,
});

const SwiperHashtagSearch = new Swiper('.SwiperHashtagSearch', {
    slidesPerView: "auto",
    spaceBetween: 5,
});

const swiperRelatedPost = new Swiper('.swiperRelatedPost', {
    slidesPerView: "auto",
    spaceBetween: 22,
});

const swiperProducerListTax = new Swiper('.swiperProducerListTax', {
    slidesPerView: "auto",
    spaceBetween: 10,
    navigation: {
        nextEl: '.button-next-ProducerListTax',
        prevEl: '.button-prev-ProducerListTax',
    },

});

const swiperCategoryListTax = new Swiper('.swiperCategoryListTax', {
    slidesPerView: "auto",
    spaceBetween: 10,
    navigation: {
        nextEl: '.button-next-CategoryListTax',
        prevEl: '.button-prev-CategoryListTax',
    },

});

const SwiperPriceDropWidgetDashbord = new Swiper('.SwiperPriceDropWidgetDashbord', {
    slidesPerView: "auto",
    spaceBetween: 10,
});

const SwiperListExpertSidebar = new Swiper('.SwiperListExpertSidebar', {
    slidesPerView: 'auto',
    spaceBetween: 10,
    direction: 'horizontal',
    breakpoints:
    {
        1278: { direction: 'vertical', spaceBetween: 33, }
    }
});

const SwiperProducerMenu = new Swiper('.SwiperProducerMenu', {
    slidesPerView: 'auto',
    spaceBetween: 32,
});

const SwiperFluctuationsHeader = new Swiper('.SwiperFluctuationsHeader', {
    slidesPerView: 1,
    direction: 'vertical',
    autoplay: {
        delay: 1500,
        disableOnInteraction: true
    },
});

const SwiperPopularProduct = new Swiper('.SwiperPopularProduct', {
    slidesPerView: 'auto',
    spaceBetween: 5,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        420: {
            spaceBetween: 32,
        }
    }
});



//player index
if ($(".player").length) {
    $(".player").each(function () {
        let player = new Plyr($(this), {
        });
    })
}

if ($(".player-video").length) {
    new Plyr('.player-video', {});
}

//table index
var tables = $('.table-product-index').DataTable({
    responsive: true,
    lengthChange: false,
    info: false,
    pageLength: 5,
    "paging": false,
    columnDefs: [
        { responsivePriority: 1, targets: 0 },
        { responsivePriority: 1, targets: -1 },
        { responsivePriority: 2, targets: -2 },
        { responsivePriority: 3, targets: -3 }
    ],
});

var ArgsDataTable = {
    destroy: true,
    dom: 'Bfrtip',
    buttons: [
        'print'
    ],
    lengthChange: false,
    info: false,
    pageLength: 8,
    // responsive: true,
    columnDefs: [
        {
            responsivePriority: 1,
            targets: -1
        },
        {
            responsivePriority: 2,
            targets: -2
        },
        {
            responsivePriority: 3,
            targets: -3
        },
        {
            responsivePriority: 4,
            targets: -4
        },
        {
            responsivePriority: 1,
            targets: 0
        },
    ],
    language: {
        "zeroRecords": "هیچ محصولی با این ویژگی یافت نشد",
        'paginate': {
            'previous': '<i class="icon-arrrow-right"></i>',
            'next': '<span class="icon-arrrow-left"></span>'
        },
    },
}

if ($('.single-table').length) {
    ArgsDataTable['paging'] = false;
    ArgsDataTable['pageLength'] = 400;
}
$('.table-product-archive').DataTable(ArgsDataTable);

var tables = $('.table-order-panel').DataTable({
    // searching: false,
    lengthChange: false,
    info: false,
    pageLength: 999,
    "paging": false,
    responsive: true,
    columnDefs: [{
        responsivePriority: 1,
        targets: 0
    },
    {
        responsivePriority: 2,
        targets: -3
    },
    {
        responsivePriority: 3,
        targets: -1
    }
    ],
});

var tables = $('.table-product-panel').DataTable({
    // searching: false,
    lengthChange: false,
    info: false,
    pageLength: 5,
    "paging": false,
    responsive: true,
});

if ($(".select-vip.normal").length) {
    $("body").on("click", '.select-vip.normal ul li', function () {
        $(".tab-title-select li").removeClass("active")
        $(this).addClass("active")
        let parent = $(this).parents(".select-vip")
        let text = $(this).text()
        parent.find(".text").html(text);
        parent.find('ul').fadeOut();
        parent.find(".select-onclick").removeClass("active")
    })

    $("body").on("click", '.select-vip.normal .select-onclick', function () {
        let list = $(this).siblings("ul")
        if ($(this).hasClass("active")) {
            $(this).removeClass("active")
            list.fadeOut();
        } else {
            list.fadeIn()
            $(this).addClass("active")
        }
    })
}

function checkWindowSize() {
    if ($(window).width() <= 992) {
        if ($(".select-vip").length) {
            $(".select-vip").each(function () {
                let text = $(this).find("ul li.active").text()
                if (!text) {
                    text = $(this).find("ul li a.active").text()
                }
                if (text.length != 0) {
                    $(this).find(".text").html(text);
                }
            })

            $(".select-vip ul li").click(function () {
                let parent = $(this).parents(".select-vip")
                let text = $(this).text()
                parent.find(".text").html(text);
                parent.find('ul').fadeOut();
                parent.find(".select-onclick").removeClass("active")
            })

            $(".select-onclick").click(function () {
                let list = $(this).siblings("ul")
                if ($(this).hasClass("active")) {
                    list.fadeOut();
                    $(this).removeClass("active")
                } else {
                    list.fadeIn()
                    $(this).addClass("active")
                }
            })
        }
    }
}
checkWindowSize();


if ($("#mapcontact").length) {
    let lat = $("#mapcontact").attr("data-lat")
    let lng = $("#mapcontact").attr("data-lng")
    var myIcon = L.icon({
        iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.1/images/marker-icon.png',
        iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.1/images/marker-icon-2x.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        tooltipAnchor: [16, -28],
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.1/images/marker-shadow.png',
        shadowSize: [41, 41],
        shadowAnchor: [12, 41]
    });

    var mymap = L.map('mapcontact').setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: 'AsenSteel',
        maxZoom: 18,
    }).addTo(mymap);
    L.marker([lat, lng], { icon: myIcon }).addTo(mymap)



    $('.box-map select').on('change', function () {
        var selectedOption = $(this).find('option:selected');
        var lat = selectedOption.data('lat');
        var lng = selectedOption.data('lng');
        var balad = selectedOption.data('balad');
        var neshan = selectedOption.data('neshan');
        var google = selectedOption.data('google');

        mymap.setView([lat, lng], 18);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: 'AsenSteel',
            maxZoom: 18,
        }).addTo(mymap);
        L.marker([lat, lng], { icon: myIcon }).addTo(mymap)

        element_direction = $(".list-direction-map");
        element_direction.find(".balad").attr("href", balad);
        element_direction.find(".neshan").attr("href", neshan);
        element_direction.find(".google").attr("href", google);
    });
}

$(".select2").select2();

function checkPasswordStrengthLive() {
    const password = $(".passwordInput").val();

    const lengthRegex = /^.{8,100}$/;
    const numberRegex = /\d/;
    const specialCharRegex = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/;
    const lowercaseRegex = /[a-z]/;
    const uppercaseRegex = /[A-Z]/;

    let strength = 0;
    $(".check-list-password li").removeClass("active");
    if (lengthRegex.test(password)) {
        strength++;
        $(".lengthRegex").addClass('active');
    }
    if (numberRegex.test(password)) {
        strength++;
        $(".numberRegex").addClass('active');
    }
    if (lowercaseRegex.test(password)) {
        strength++;
        $(".lowercaseRegex").addClass('active');
    }
    if (uppercaseRegex.test(password)) {
        strength++;
        $(".uppercaseRegex").addClass('active');
    }

    let status_password = $(".status-password");

    switch (strength) {
        case 1:
            status_password.html("خیلی ضعیف")
            break;
        case 2:
            status_password.html("ضعیف")
            break;
        case 3:
            status_password.html("متوسط")
            break;
        case 4:
            status_password.html("قوی")
            break;
        default:
            status_password.html("****")
            break;
    }

    $(".color-status-password span").css("background-color", "#EEE");

    $(".color-status-password span:lt(" + strength + ")").css("background-color", function (index) {
        switch (index) {
            case 0:
                return "#ff5555";
            case 1:
                return "#d2b038";
            case 2:
                return "#19d08a";
            case 3:
                return "#1e9165";
            default:
                return "#EEE";
        }
    });

    return strength == 4;
}

$(".passwordInput").on("input", checkPasswordStrengthLive);
checkPasswordStrengthLive();


$(".box-table-contents .box-head").click(function () {
    $(this).parent().find("ul").slideToggle();
})

$("body").on("click", ".item-fillter-tax .widget-title", function () {
    let element_show = $(this).siblings();
    let element_parent = $(this).parents(".item-fillter-tax");
    if (element_parent.hasClass("active")) {
        element_parent.removeClass("active");
        element_show.slideToggle()
        element_parent.find(".arrow-fillter").css("rotate", '180deg')
    } else {
        element_parent.addClass("active");
        element_show.slideToggle()
        element_parent.find(".arrow-fillter").css("rotate", '0deg')

    }
})

$(".show-more-js").click(function () {
    let des = $(this).parents(".box-des-footer-js").find(".des-js");
    let data_height = des.attr("data-height");
    if (!des.hasClass("open")) {
        des.css({
            height: des[0].scrollHeight
        });
        $(this).find("span").html("بستن")
    } else {
        des.css({
            height: data_height
        });
        $(this).find("span").html("اطلاعات بیشتر")
    }
    des.toggleClass("open")
})

$(".box-des-footer-js").each(function (index, element) {
    let des = $(this).find(".des-js");
    let data_height = des.attr("data-height");
    if (des[0].scrollHeight > data_height) {
        des.css({ height: data_height });
    } else {
        $(this).find(".show-more-js").fadeOut();
    }
});

$(".box-password i").click(function () {
    let parent = $(this).parent();
    parent.find("input").attr("type", 'password');
    if (parent.hasClass('pass')) {
        parent.find("input").attr("type", 'text');
        parent.removeClass("pass")
    } else {
        parent.addClass("pass")
        parent.find("input").attr("type", 'password');
    }

})

function showCurrentLocation(marker, map) {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (position) {
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;
            marker.setLatLng([lat, lng]);

            map.setView([lat, lng], 16);
            $("input[name='lat']").val(lat)
            $("input[name='lng']").val(lng)
        }, function (error) {
            // console.error('مشکل در دریافت موقعیت مکانی: ', error);
        });
    } else {
        // alert('مرورگر شما از موقعیت مکانی پشتیبانی نمی‌کند.');
    }
}

if ($(".map_location").length) {
    $(".map_location").each(function () {
        var lat = $(this).data("lat");
        var lng = $(this).data("lng");
        if (lat.length == 0) {
            lat = '32.67237925383597';
        }
        if (lng.length == 0) {
            lng = '51.728525161743164';
        }
        var pic = $(this).data("pic");
        var pinText = $(this).data("pintext");
        var map_ob = this;
        var mymap = L.map(map_ob).setView([lat, lng], 16);
        var placeName = $(this).data("target");

        L.tileLayer(
            "https://api.mapbox.com/styles/v1/mapbox/streets-v11/tiles/{z}/{x}/{y}?access_token={accessToken}",
            {
                attribution:
                    'ASEN STEEL, Map data &copy; <a target="_blank" href="https://www.openstreetmap.org/">OpenStreetMap</a>',
                maxZoom: 18,
                id: "mapbox.streets",
                accessToken:
                    "pk.eyJ1IjoiZG9ybmF3ZWIiLCJhIjoiY2ppdTZxeG1iMXl6ajN2dDkxdXJpZmV5diJ9.vXLXmJd9GGLcvEbHngwy-A",
            }
        ).addTo(mymap);

        var marker = L.marker([lat, lng], {
            draggable: true,
            icon: new L.DivIcon({
                className: "map-market-icon",
                html:
                    '<img src="' + pic + '" alt="img">',
            }),
        }).addTo(mymap);

        mymap.on('click', function (e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;
            marker.setLatLng([lat, lng]);
            $("input[name='lat']").val(lat)
            $("input[name='lng']").val(lng)

        });

        $(".current_location").click(function () {
            showCurrentLocation(marker, mymap);
        });
    });
}

$(".icon-open-access-box-table").click(function (e) {
    e.stopPropagation();
    let item = $(this).siblings(".access-box-table");
    item.toggleClass("active")
})

$(".access-box-table .item").click(function (e) {
    // e.stopPropagation();
    let item = $(this).parents(".access-box-table");
    item.toggleClass("active")
})

$("body").on("click", function (e) {
    $(".access-box-table").removeClass("active")

})

$(".quick-inquiry-js").click(function () {
    $("#mask").fadeIn(500);
    $("body").addClass("overflow-hidden");
    $(".box-poupup").addClass("active");
})

$("#mask-special").click(function () {
    $("#mask").fadeOut(500);
    $(".box-poupup-special").each(function () {
        $(this).removeClass("active");
    })
    $("body").addClass("overflow-hidden");
    $(".box-poupup.barcode").removeClass("active")
})

$("#mask , .close-box").click(function () {
    $("#mask").fadeOut(500);
    $("body").removeClass("overflow-hidden");
    $(".box-poupup").removeClass("active");
    $(".box-all-menu").removeClass("z99999");
    $(".box-menu-absolute").fadeOut();
    $(".box-hover-call-header-open").removeClass("active");
    $(".box-search-ajax-main").fadeOut();
    $(".box-all-search").removeClass('z99999');
    $(".box-all-compare-search").removeClass('z99999');
    $(".box-list-fillter").animate({
        bottom: "-200%",
    }, 0)
    $(".weight-table").animate({
        bottom: "-200%",
    }, 0)

})

$(".box-form-search.main input").on("click foucs", function () {
    $("#mask").fadeIn(500);
    $(".box-search-ajax-main").fadeIn(500);
    $(".box-all-search").addClass("z99999");
})

if ($(".menu-tab-list").length) {
    let innerHeightmenu = $(".menu-tab-list").innerHeight();
    let ListMegaMenu = $(".ListMegaMenu").innerWidth();
    $(".box-start-menu-swich").css("height", innerHeightmenu);
    $(".ListMegaMenu").css("height", innerHeightmenu);
}

$(".menu-product-icon").hover(function () {
    $("#mask").fadeIn(500);
    $(".box-all-menu").addClass("z99999");
    $(".box-menu-absolute").fadeIn(500);
}, function () {
    // out
}
);

$(".menu-tab-list li").hover(function () {
    let data_item = $(this).attr("data-item")
    $(`.list-tabs-menu .item-tab-menu`).removeClass("active")
    $(`.list-tabs-menu .item-tab-menu[data-item=${data_item}]`).addClass("active")

})

$(".box-hover-call-header-item").hover(function (e) {
    e.stopPropagation();
    let item = $(".box-hover-call-header-open");
    item.addClass("active")
    item.addClass("z99999")
    $("#mask").fadeIn(500);
})

if ($(".box-all-search")) {
    $(".SwiperHashtagSearch .swiper-slide").click(function () {
        let search_word = $(this).text().trim("")
        $(".box-form-search input").val(search_word);
        args = {
            'data': {
                'action': "get_result_search_ajax",
                'search': search_word,
            },
        }
        get_result_search_ajax(args);
    })

    function get_result_search_ajax(args) {
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: args.data,
            method: "POST",
            async: false,
            success: function (data, status, xhr) {
                $(".box-search-append").html(data.html).show()
                $(".box-search-ajax-main").show()
                const SwiperHashtagSearch = new Swiper('.SwiperHashtagSearch', {
                    slidesPerView: "auto",
                    spaceBetween: 5,
                });
            },
            error: function (jqXhr, textStatus, errorMessage) { // error callback 

            }, complete: function () {
                $(".close-box-search  span").text(args.data.search)
                $(".box-all-search .search-loading").hide()
            },
        })
    }

    var AjaxSearchTimeOut;
    $(".box-all-search input").on('keypress keydown keyup', function () {
        $(".box-all-search .search-loading").show()
        let search_word = $(this).val();
        if (search_word.length > 2) {
            clearTimeout(AjaxSearchTimeOut);
            AjaxSearchTimeOut = setTimeout(() => {
                args = {
                    'data': {
                        'action': "get_result_search_ajax",
                        'search': search_word,
                    },
                }
                get_result_search_ajax(args);
            }, 1000);
        }
    });

}

if ($(".box-all-compare-search ")) {
    let parent = $(".box-all-compare-search")
    $(".SwiperHashtagSearch .swiper-slide").click(function () {
        let search_word = $(this).text().trim("")
        $(".box-form-search input").val(search_word);
        args = {
            'data': {
                'action': "get_result_search_ajax",
                'search': search_word,
            },
        }
        get_result_search_ajax(args);
    })

    function get_result_search_ajax(args) {
        let parent = args.parent;
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: args.data,
            method: "POST",
            async: false,
            success: function (data, status, xhr) {
                parent.find(".box-search-append").html(data.html).show()
                parent.find(".box-search-ajax-main").show()
            },
            error: function (jqXhr, textStatus, errorMessage) { // error callback 

            }, complete: function () {
                parent.find(".close-box-search  span").text(args.data.search)
                parent.find(".search-loading").hide()
            },
        })
    }

    var AjaxSearchTimeOut;
    parent.find("input").on('keypress keydown keyup', function () {
        parent.find(".search-loading").show()
        let search_word = $(this).val();
        if (search_word.length > 2) {
            clearTimeout(AjaxSearchTimeOut);
            AjaxSearchTimeOut = setTimeout(() => {
                args = {
                    'data': {
                        'action': "get_result_search_compare_ajax",
                        'search': search_word,
                    },
                    'parent': parent
                }
                get_result_search_ajax(args);
            }, 1000);
        }
    });

}


$("body").on('click', '.close-box-search', function () {
    $("#mask").fadeOut(500);
    $(".box-search-ajax-main").fadeOut();
    $(".box-all-search ").removeClass('z99999');
})

if ($(".section-tab-product").length) {

    if ($(".section-tab-product .search-input").length) {
        $(".section-tab-product .search-input").on("keyup", function () {
            var filter = $(this).val()
            $(".section-tab-product .list-item-tab-product-index li").each(function () {
                var categoryText = $(this).text()
                if (categoryText.indexOf(filter) > -1) {
                    $(this).show()
                } else {
                    $(this).hide()
                }
            });
        });
    }

    $(".col-list-product-tab-index .full-screen").click(function () {
        let item = $(this).parents(".col-list-product-tab-index");
        item.toggleClass('fullscreen')
    })

    $("body").on("click", ".excel-export-index", function (e) {
        e.preventDefault();
        e.stopPropagation();
        let ele = $(this).parents(".items-tab-content");
        let sheetName = ele.attr("data-name");
        let fileName = sheetName;
        ele.find(".product-list").table2excel({ exclude: ".exclude-export", name: sheetName, sheetName: sheetName, filename: fileName + ".xls", preserveColors: !0 });
    });
}

$(".icon-search").click(function () {
    $(".box-all-search.box-poupup").addClass('active')
})

$(".input-search-compare-focus").click(function () {
    $("#mask").show()
    $(".box-all-compare-search.box-poupup").addClass('active')
    $(".box-all-compare-search input").click();
})




$(".increace_font_size_post").on('click', '.minus , .plus', function (e) {
    e.preventDefault();
    let font_size_c = $(this).parents(".increace_font_size_post").find(".quantity").val();
    $(".content-post").css("font-size", font_size_c + "px");
});

if ($(".rating-post").length) {
    function ajaxRatingPost(args) {
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: args.data,
            async: false,
            method: "POST",
            success: function (data, status, xhr) {
                if (data.message) {
                    Toast.fire({
                        icon: "success",
                        title: data.message,
                    });
                }
                $(".avgRating").html(data.avg)
                $(".countRating").html(data.count)
            },
            error: function (jqXhr, textStatus, errorMessage) { // error callback 
            }
        })
    }

    $('body').on('click', ".rating-post .item-star", function (e) {
        e.preventDefault();
        let count = $(this).attr("data-count")
        let post_id = $(this).parents(".rating-post").attr("data-id")
        let data = {
            'data': {
                "action": 'set_rating_post',
                'post_id': post_id,
                'rate_count': count
            }
        }
        ajaxRatingPost(data)
    });

    $(".rating-list-text .item").click(function (e) {
        e.preventDefault();
        let count = $(this).attr("data-count")
        let post_id = $(this).parents(".rating-list-text").attr("data-id")
        let data = {
            'data': {
                "action": 'set_rating_post',
                'post_id': post_id,
                'rate_count': count
            }
        }
        ajaxRatingPost(data)
    })
}

function copyElementText(textElement, msg) {
    let textAreaElem = document.createElement("textarea");
    document.body.appendChild(textAreaElem);
    textAreaElem.value = $.trim(textElement);
    textAreaElem.select();
    document.execCommand("copy");
    document.body.removeChild(textAreaElem);
    Toast.fire({
        icon: "success",
        title: msg,
    });
}

$(".copy-link").click(function (params) {
    let content = $(this).data("url");
    let msg = "لینک با موفقیت کپی شد";
    copyElementText(content, msg);
})


$(".PrintContentPost").click(function () {
    if (typeof $.fn.printThis === 'function') {
        $(".content-post-main").printThis();
    }
})

//function favorite
var ajax_enable = true;

function add_list_user_count(args) {
    $.ajax({
        url: theme_data.ajax_url,
        type: "POST",
        dataType: "json",
        data: {
            action: "action_user_list_id_count",
            id: args.id,
            type: args.type,
        },
        success: function (res) {
            Toast.fire({
                icon: "success",
                title: res.msg,
            });

            if (res.status == "add") {
                $(args.active_element).addClass("active");
            } else {
                $(args.active_element).removeClass("active");
            }
            if ($(args.count).length) {
                $(args.count).html(res.count);
            }
            ajax_enable = true;
        },
        error: function (error) {
            Toast.fire({
                icon: "success",
                title: "لطفا ابتدا وارد شوید",
            });
            ajax_enable = true;
        },
    });
}

$(".favorites-event-post").click(function (e) {
    e.stopPropagation();
    let id = $(this).data("id");
    let args = {
        "id": id,
        "type": "post",
        "active_element": $(this),
    };

    add_list_user_count(args);
});

$(".box-list-lahzei").ready(function () {
    var page = 1;

    $(".box-list-lahzei .see-more").click(function () {
        let time = $(".li-title-time-lahzei").last().attr("data-time")
        $.ajax({
            url: theme_data.ajax_url,
            type: "POST",
            dataType: "json",
            data: {
                action: "action_show_more_lahzei",
                page,
                time
            },
            success: function ({ html }) {
                if (html) {
                    $(html).hide().appendTo(".list-item-lahzei").fadeIn();

                    let data_status = $('.list-fillter-lahzei li.active').attr("data-status")
                    $(`.item-navasan`).show();
                    if (data_status) {
                        $(`.item-navasan:not(.${data_status})`).hide();
                    }
                } else {
                    $(".list-item-lahzei .see-more").fadeOut()
                }
                page++;
            },
            error: function (error) {
            },
        });
    })

    $(".list-fillter-lahzei li").click(function () {
        $(this).addClass("active")
        $(this).siblings().removeClass("active")
        let data_status = $(this).attr("data-status")
        $(`.item-navasan`).show();
        if (data_status) {
            $(`.item-navasan:not(.${data_status})`).hide();
        }
    })
});

//login
function convertPersianToEnglishNumbers(input_str) {
    const persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    const englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    for (let i = 0; i < persianNumbers.length; i++) {
        input_str = input_str.replace(new RegExp(persianNumbers[i], 'g'), englishNumbers[i]);
    }
    return input_str;
}

function validatePhoneNumber(input_str) {
    input_str = convertPersianToEnglishNumbers(input_str);
    let regex = /^((\+98|0)9\d{9})$/;
    return regex.test(input_str);
}

if ($(".login-info").length) {
    //auth
    function updateCountdown(startTime, duration, element, timer) {
        const currentTime = Date.now();
        const elapsed = currentTime - startTime;
        const remaining = Math.max(0, duration - elapsed);

        const minutes = Math.floor(remaining / (60 * 1000));
        const seconds = Math.floor((remaining % (60 * 1000)) / 1000);

        $(element).html(`${minutes} : ${seconds < 10 ? '0' : ''}${seconds}`)

        if (remaining === 0) {
            clearInterval(timer);
        }
    }

    function send_code_mobile(args) {
        let data_obj = args.data;
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: {
                'action': 'send_code_mobile',
                'data': data_obj
            },
            async: false,
            method: "POST",
            success: function (data, status, xhr) {
                if (data.success == true) {
                    const startTime = Date.now();
                    const duration = 2 * 60 * 1000;
                    let timer = null;
                    updateCountdown(startTime, duration, '.countdown', timer);
                    timer = setInterval(function () {
                        updateCountdown(startTime, duration, '.countdown', timer);
                    }, 1000);

                    Toast.fire({
                        icon: "success",
                        title: data.msg,
                    });
                }
            },
            error: function (jqXhr, textStatus, errorMessage) { // error callback 
            }
        })
    }

    function verification_code(args, callback) {
        let data_obj = args.data;
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: {
                'action': 'verification_code',
                'data': data_obj
            },
            method: "POST",
            success: function (data, status, xhr) {
                callback(data); // Pass data to the callback function
            },
            error: function (jqXhr, textStatus, errorMessage) {
                // Handle error if needed
            }
        });
    }

    function verification_password(args) {
        let data_obj = args.data;
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: {
                'action': 'verification_pass',
                'data': data_obj
            },
            async: false,
            method: "POST",
            success: function (data, status, xhr) {
                if (data.success == true) {
                    location.reload();
                }
                Toast.fire({
                    icon: "success",
                    title: data.msg,
                });
            },
            error: function (jqXhr, textStatus, errorMessage) { // error callback 
            }
        })
    }

    function send_code_again() {
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: {
                'action': 'send_code_again',
            },
            async: false,
            method: "POST",
            success: function (data, status, xhr) {
                if (data.success == true) {
                    const startTime = Date.now();
                    const duration = 2 * 60 * 1000;
                    let timer = null;
                    updateCountdown(startTime, duration, '.countdown', timer);
                    timer = setInterval(function () {
                        updateCountdown(startTime, duration, '.countdown', timer);
                    }, 1000);
                }
                Toast.fire({
                    icon: "success",
                    title: data.msg,
                });
            },
            error: function (jqXhr, textStatus, errorMessage) { // error callback 
            }
        })
    }

    $(".login form").submit(function (e) {
        e.preventDefault();
        let mobile = $(this).find("input[name=mobile]").val()
        if (!validatePhoneNumber(mobile)) {
            Toast.fire({
                icon: "success",
                title: "فرمت شماره موبایل اشتباه است",
            });
            return;
        }
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: {
                'action': 'record_mobile_login',
                'data': {
                    mobile
                }
            },
            async: false,
            method: "POST",
            success: function (data, status, xhr) {
            },
            error: function (jqXhr, textStatus, errorMessage) { // error callback 
            }
        })
        $(".mobile-number").html(mobile)
        $(".login").hide();
        $(".login-password").show();
    })

    $(".login-password .send-code").click(function (e) {
        e.preventDefault();
        let mobile = $("input[name=mobile]").val()
        let args = {
            'data': {
                mobile
            }
        }
        $(".login-password").hide();
        $(".login-code").show();
        send_code_mobile(args)
    })

    $(".login-code form").submit(function (e) {
        e.preventDefault();
        let code = '';
        $(".list-code input").each(function () {
            let item_code = $(this).val()
            code = code + item_code
        })
        if (code.length == 4) {
            let args = {
                'data': {
                    code
                }
            }

            verification_code(args, function (data) {
                if (data.success == true && !$(".cart-page").length) {
                    if (data.type == 'login') {
                        location.reload();
                    } else if (data.type == 'register') {
                        $(".login").siblings().hide();
                        $(".login-password-name").show();
                        $(".logo-login").show();
                    }
                }
                if (data.success == true && $(".cart-page").length) {
                    $(".submit_order button").click()
                }
                Toast.fire({
                    icon: "success",
                    title: data.msg,
                });
            });

        }
    })

    $(".login-password form").submit(function (e) {
        e.preventDefault();
        let password = $(".login-password").find("input[name=password]").val()
        if (password != 0) {
            let args = {
                'data': {
                    password,
                }
            }
            verification_password(args)
        }
    })

    $(".login-code .send_code_again").click(function (e) {
        e.preventDefault();
        send_code_again()
    })

    $(".login-cart form").submit(function (e) {
        e.preventDefault();
        let mobile = $(this).find("input[name=mobile]").val()
        let name = $(this).find("input[name=name]").val()
        if (!validatePhoneNumber(mobile)) {
            Toast.fire({
                icon: "success",
                title: "فرمت شماره موبایل اشتباه است",
            });
            return;
        }
        $(".login-cart").hide();
        $(".login-code .mobile-number").html(mobile);
        $(".login-code").show();
        setCookie('name_user_cart', name, 1)
        let args = {
            'data': {
                mobile
            }
        }
        send_code_mobile(args)
    })

    $(".shadow-back-login").click(function () {
        $(".login").siblings().hide()
        $(".login").show()
        $(".logo-login").show()
    })

    if ($(".countdown").length) {
        time = $(".countdown").attr("data-time");
        if (time) {
            const startTime = Date.now();
            const duration = time * 1000;
            let timer = null;
            updateCountdown(startTime, duration, '.countdown', timer);
            timer = setInterval(function () {
                updateCountdown(startTime, duration, '.countdown', timer);
            }, 1000);
        }
    }

    $(".login-password-name form").submit(function (e) {
        if (!checkPasswordStrengthLive()) {
            e.preventDefault();
        }
    })
}

$(".numeric-input").first().focus()
$('.numeric-input').on('input', function (e) {
    $(this).val(function (i, val) {
        return val.replace(/[^0-9]/g, '');
    });

    var num = parseInt($(this).val());
    if (isNaN(num) || num < 0 || num > 9) {
        $(this).val('');
    }

    if ($(this).val().length === 1) {
        $(this).next('.numeric-input').empty();
        $(this).next('.numeric-input').focus();
    }
});

$('input[name=ShowPriceTax]').on('change', function () {
    let state_tax = $(".AllListPriceCatLevel").hasClass("tax");
    $(".AllListPriceCatLevel").toggleClass("tax");
    $('.table-product-archive').each(function () {
        var table = $(this).DataTable();
        table.rows().every(function (rowIdx, tableLoop, rowLoop) {
            var data = this.data();
            var column = data.length - 3;
            var price = parseInt(data[column]['@data-order']);
            if (!state_tax) {
                var tax = parseInt((price * 0.09).toFixed(0));
                price = price + tax;
            }
            var cell = table.cell(rowIdx, column);
            var priceElement = cell.node().querySelector('.price');
            if (priceElement) {
                priceElement.textContent = (price.toLocaleString());
            }
        });
    });

});

function extractColumnData() {
    let count = $(".ItemTableCatLevel:not(.hidden) .table-product-archive").first().find("thead th.tax-item").length;
    if (count >= 5) {
        count = 5;
    }
    for (let item_td = 2; item_td <= count + 1; item_td++) {
        let allValues = [];
        allValues.push("همه");
        let columnName = $(".ItemTableCatLevel:not(.hidden) .table-product-archive").first().find(`thead th:nth-child(${item_td})`).text();

        $('.ItemTableCatLevel:not(.hidden) .table-product-archive').each(function () {
            let $table = $(this);
            let columnIndex = $table.find('thead th:contains("' + columnName + '")').index();
            $table.DataTable().rows().every(function () {
                let $cell = this.cell({
                    row: this.index(),
                    column: columnIndex
                });
                if ($cell && $cell.node()) {
                    let cellData = $cell.data();
                    let cellText = $cell.node().textContent;
                    if (columnIndex !== -1 && cellText && !allValues.includes(cellText)) {
                        allValues.push(cellText);
                    }
                }
            });
        });
        if (allValues.length > 2) {

            let select = `
            <div data-item="${item_td}" class="item-fillter-tax item-fillter-tax-special rounded-[20px] bg-white border border-[#e8f1f1] mb-4 px-7 2xl:border-0 2xl:px-2 2xl:border-b 2xl:border-[#e0e0e0] 2xl:rounded-[0px] 2xl:mb-0 ">
                            <div class="widget-title flex items-center justify-between cursor-pointer py-4 border-b border-[#eaf3f3] 2xl:py-5 2xl:border-0">
                                <span class='text-[14px] text-[#6c8c8c] font-bold'>${columnName}</span>
                                <i class="arrow-fillter icon-arrow-btn text-[#9cb5b5] text-[6px] transition-3s"></i>
                            </div>
                            <ul class="list-filter-item mb-7 mt-8 max-h-[195px] overflow-y-scroll hidden producer-fillter">`;
            allValues.map(function (value, key) {
                select += `<li>
                            <input name="brand_filter_${item_td}" type="radio" id="producer_${item_td}_${value}" class="hidden" value="${key == 0 ? '0' : value}">
                            <label for="producer_${item_td}_${value}" class="item line-clamp-1 flex items-center">
                                <span class="line-clamp-1 text-[13px] text-[#6c8c8c]">${value}</span>
                            </label>
                        </li>`;
            })

            select += `</ul>
            </div>`;

            $(".box-list-fillter .list-scroll").append(select);
        }

    }
}

if ($(".table-product-archive")) {
    extractColumnData();
}

function filter_last_category(value, columnIndexBox) {
    let val_fillter_tax_producer = $(".item-fillter-tax-producer input:checked").val()
    if (val_fillter_tax_producer == 0) {
        $(".ItemTableCatLevel").removeClass("hidden")
    }

    if (value != 0) {
        let columnName = $(".ItemTableCatLevel:not(.hidden) .table-product-archive").first().find(`thead th:nth-child(${columnIndexBox})`).text().trim();
        $('.table-product-archive').each(function () {
            let table = $(this).DataTable();
            let columnIndex = $(this).find(`thead th:contains('${columnName}')`).index();
            table.column(columnIndex).search(value).draw();
            let count = table.rows({ search: 'applied' }).count();
            if (count == 0 && val_fillter_tax_producer == 0) {
                $(this).parents(".ItemTableCatLevel").addClass("hidden")
            }
        });
    } else {
        $("input[name='filter_last_res'][value='0']").prop('checked', true);
        let columnName = $(".ItemTableCatLevel:not(.hidden) .table-product-archive").first().find(`thead th:nth-child(${columnIndexBox})`).text().trim();
        $('.ItemTableCatLevel:not(.hidden) .table-product-archive').each(function () {
            let table = $(this).DataTable();
            let columnIndex = $(this).find(`thead th:contains('${columnName}')`).index();
            table.column(columnIndex).search('').draw();
        });
    }
}

var list_active = {};

$("body").on('click', '.item-fillter-tax-special li', function (e) {
    e.preventDefault();
    let input_special = $(this).find("input");
    let name = input_special.attr('name');
    let value = input_special.val().trim();
    let selectedValue = value;
    if (list_active[name] !== value) {
        list_active[name] = value;
        selectedValue = value;
        input_special.prop('checked', true);
    } else {
        delete list_active[name];
        input_special.parents(".list-filter-item").find("input[value='0']").prop('checked', true);
        selectedValue = 0;
    }

    let columnIndexBox = input_special.parents(".item-fillter-tax-special").attr("data-item")
    filter_last_category(selectedValue, columnIndexBox)
});


function show_hidden_item_table(selectedValue) {
    let item = $(`.ItemTableCatLevel[data-producerid='${selectedValue}']`)
    if (item.length) {
        $(`.ItemTableCatLevel:not([data-producerid='${selectedValue}'])`).addClass("hidden")
        $(`.ItemTableCatLevel[data-producerid='${selectedValue}']`).removeClass('hidden')
        let item = $(`.ItemTableCatLevel[data-producerid='${selectedValue}']`)
    } else {
        $("input[name='brand_filter'][value='0']").prop('checked', true);
        $(`.ItemTableCatLevel`).removeClass('hidden')
    }
}

var active_producer = 0;

$("body").on('click', '.item-fillter-tax-producer li', function (e) {
    e.preventDefault();
    list_active = {};
    let input_special = $(this).find("input");
    let name = input_special.attr('name');
    let value = input_special.val().trim();
    let selectedValue = value;
    if (active_producer !== value) {
        input_special.parents(".producer-fillter").find(`input[value='${value}']`).prop('checked', true);
        active_producer = value;
        show_hidden_item_table(selectedValue);
    } else {
        input_special.parents(".producer-fillter").find("input[value='0']").prop('checked', true);
        active_producer = 0;
        show_hidden_item_table(0);
    }

    $(".item-fillter-tax-special").remove()
    extractColumnData();
});


$("body").on("click", ".excel-export", function (e) {
    e.preventDefault();
    e.stopPropagation();
    let ele = $(this).parents(".ItemTableCatLevel");
    let sheetName = ele.attr("data-name");
    let fileName = sheetName;
    ele.find(".table-product-archive").table2excel({ exclude: ".exclude-export", name: sheetName, sheetName: sheetName, filename: fileName + ".xls", preserveColors: !0 });
});

$("body").on("click", '.ItemTableCatLevel .print-table', function (e) {
    e.preventDefault();
    $(this).parents(".ItemTableCatLevel").find(".dt-button.buttons-print").click()
})


function naiveRound(num, decimalPlaces = 0) {
    let p = Math.pow(10, decimalPlaces);
    return Math.round(num * p) / p;
}

function calc_weight(ele) {
    let weight_table = ele;
    let formula = weight_table.attr("data-formula");
    let formula_name = weight_table.attr("data-formula-name");

    let result = 1;
    const girder_list = {
        "8": "6",
        "10": "8",
        "12": "10.4",
        "14": "12.9",
        "16": "15.8",
        "18": "18.8",
        "20": "22.4",
        "22": "26.2",
        "24": "30.7",
        "27": "36.1",
        "30": "42.2",
        "33": "49.16",
        "36": "57.16",
        "40": "66.33",
        "45": "77.66",
        "50": "90.75",
        "55": "106",
        "60": "122"
    };

    weight_table.find(".item-symbol[data-symbol]").each(function () {
        let symbol = $(this).attr("data-symbol");
        let val = parseFloat($(this).find("input").val());
        if (formula_name == 'girder' && symbol == 'a') {
            val = girder_list[val]
        }
        formula = formula.replaceAll(symbol, val);
    });


    result = eval(formula);
    result = naiveRound(result, 3);
    if (isNaN(result)) {
        result = 0;
    }
    weight_table.find(".weight-table__result-val").html(result);
}

$(".weight-table__field-input").on("change", function () {
    let ele = $(this).parents(".weight-table");
    calc_weight(ele);
});

$(".weight-table__field-input").on("input", function () {
    let ele = $(this).parents(".weight-table");
    calc_weight(ele);
});

$(".weight-table").each(function () {
    calc_weight($(this));
});

$(".share-single-event").click(function name(params) {
    let url = $(this).data("url");
    let title = $(this).data("title");
    let homeurl = $(this).data("homeurl");
    $(".box-poupup.social").remove()
    $("#mask-special").fadeIn()
    $("body").append(`
        <div class="box-poupup social active">
            <div class="flex items-center justify-between pb-8 cursor-pointer close-action-box-social a-md:pb-4">
                <span class='text-[15px] text-[#143a6b] font-bold'>اشتراک با دیگران</span>
                <i class="icon-close text-[8px] text-[#8b9caa] w-9 h-9 rounded-xl border border-[#d4dde6] bg-white icon-close-social-box flex items-center justify-center"></i>
            </div>
            <div class="list-social-pop-share">
                <a class="whatsapp" href="whatsapp://send?text=${url}" data-action="share/whatsapp/share" title="whatsapp" rel="noreferrer nofollow noopener" target="_blank">واتساپ</a>
                <a class="telegram" href="https://telegram.me/share/url?url=${url}&amp;text=${title}:${homeurl}" title="telegram" rel="noreferrer nofollow noopener" target="_blank">تلگرام</a>
                <a class="facebook" href="https://www.facebook.com/sharer/sharer.php?u=${url}&amp;t=${title}" title="Share on Facebook" target="_blank" rel="noreferrer nofollow noopener">فیس بوک</a>
                <a class="twitter" href="https://twitter.com/intent/tweet?source=${url}&amp;text=${title}:${homeurl}" target="_blank" title="Tweet" rel="noreferrer nofollow noopener">توییتر</a>
                <a class="linkedin" href="http://www.linkedin.com/shareArticle?mini=true&url=${url}&title=${title}&source=${homeurl}" title="Share on linkedin" rel="noreferrer nofollow noopener" target="_blank">لینکدین</a>
            </div>
        </div>
    `);
})

$("body").on("click", ".close-action-box-social", function () {
    $("#mask-special").fadeOut()
    $(".box-poupup.social").remove()
})


$('input[type="file"][name="file_attachment"]').on('change', function () {
    const maxFileSizeInBytes = $(this).attr("data-size"); // 1 MB
    const fileSize = this.files[0].size;
    if (fileSize > maxFileSizeInBytes) {
        $('.error-size').show()
        $('.des-upload-file').hide()
        $(this).val(''); // Clear the file input
    } else {
        $('.error-size').hide()
        $('.des-upload-file').show()
        $('.des-upload-file').html(`فایل با نام <span class="text-[#233564] mx-1 text-center">${this.files[0].name}</span> انتخاب شد.`);
    }
});

//ajax user update panel
$(".quick_price_inquiry").submit(function (event) {
    event.preventDefault();
    let form_parent = $(this);
    let receive_notifications_inquiry = [];
    let statue = true;
    $("input[name=receive_notifications_inquiry]").each(function () {
        if ($(this).prop('checked')) {
            receive_notifications_inquiry.push($(this).val())
        }
    });
    $(this).find(".error").removeClass("error")
    let displayname = $(this).find("input[name=displayname]");
    let mobile = $(this).find("input[name=mobile]");
    let email = $(this).find("input[name=email]");
    let description = $(this).find("textarea[name=description]");
    if (displayname.val().length == 0) {
        displayname.addClass("error")
        statue = false;
    }
    if (mobile.val().length == 0) {
        mobile.addClass("error")
        statue = false;
    } else {
        if (!validatePhoneNumber(mobile.val())) {
            mobile.addClass("error")
            statue = false;
        }
    }

    if (statue) {
        var postData = new FormData();
        var file_attachment = document.getElementById("file_attachment");
        postData.append("file_attachment", file_attachment.files[0]);
        postData.append("action", "action_quick_price_inquiry");

        //data
        postData.append("displayname", displayname.val());
        postData.append("mobile", mobile.val());
        postData.append("email", email.val());
        postData.append("description", description.val());
        postData.append("receive_notifications_inquiry", receive_notifications_inquiry);

        $.ajax({
            url: theme_data.ajax_url,
            type: "POST",
            data: postData,
            contentType: false,
            processData: false,
            async: false,
            success(data) {
                if (data.message) {
                    form_parent.find(".send-request-success span").text(data.message)
                    if (data.success == true) {
                        form_parent.find(".send-request-success").addClass("success")
                    } else {
                        form_parent.find(".send-request-success").addClass("error")
                    }
                    form_parent.find(".send-request-success").addClass("active")
                    form_parent.find(".send-request-success").removeClass("hidden")
                }
            },
            error(error) {
            }, complete: function () {
            },
        });

    }
});

//mobile-menu
if ($(".mobile-menu").length) {
    $(".icon-menu-mobile").click(function (e) {
        e.preventDefault();
        $("#mask-special").fadeIn(500);
        $(".mobile-menu").addClass("active");
        $("body").addClass("overflow-hidden");
    })

    $(".action-close-menu-mobile , #mask-special").click(function () {
        $("#mask-special").fadeOut(500);
        $(".mobile-menu").removeClass("active");
        $(".sub-menu").removeClass("come-submenu");
        $("body").removeClass("overflow-hidden");
        $(".box-poupup.social").removeClass("active");

    });

    $(".mobile-menu .sub-closer").click(function () {
        $(this).parent().parent().removeClass("come-submenu");
    });

    $(".mobile-menu .menu-item-has-children").click(function (e) {
        e.stopPropagation();
        if ($(this).hasClass("active")) {
            $(this).removeClass("active");
            $(this).children(".sub-menu").slideUp();
        } else {
            $(this).addClass("active");
            $(this).children(".sub-menu").slideDown();
        }
    });

    $(".mobile-menu .main-mm ul > li.menu-item-has-children").append("<span class='childer'></span>");
}

//access-mobile end hide
if ($(".access-mobile").length) {
    function toggleSectionVisibility() {
        var windowHeight = $(window).height();
        var documentHeight = $(document).height();
        var scrollTop = $(window).scrollTop();
        if ((windowHeight + scrollTop) + 10 >= documentHeight) {
            $(".access-mobile").addClass("hide");
        } else {
            $(".access-mobile ").removeClass("hide");
        }
    }

    $(window).on("scroll", toggleSectionVisibility);
}

$(".quick-send-request").submit(function (e) {
    e.preventDefault();
    let form_action = $(this);
    let statue = true;
    let displayname = $(this).find("input[name=displayname]");
    let mobile = $(this).find("input[name=mobile]");
    $(this).find(".error").hide()

    if (displayname.val().length == 0) {
        displayname.parent().find(".error").text("نام نمی تواند خالی باشد").show()
        statue = false;
    }

    if (mobile.val().length == 0) {
        mobile.parent().find(".error").text("موبایل نمی تواند خالی باشد").show()
        statue = false;
    } else {
        if (!validatePhoneNumber(mobile.val())) {
            mobile.parent().find(".error").text("فرمت شماره موبایل اشتباه است").show()
            statue = false;
        }
    }
    if (statue) {
        $.ajax({
            url: theme_data.ajax_url,
            type: "POST",
            dataType: "json",
            data: {
                action: "action_quick_price_inquiry",
                "displayname": displayname.val(),
                "mobile": mobile.val()
            },
            async: false,
            success(data) {
                if (data.message) {
                    form_action.find(".send-request-success span").text(data.message)
                    if (data.success == true) {
                        form_action.find(".send-request-success").addClass("success")
                    } else {
                        form_action.find(".send-request-success").addClass("error")
                    }
                    form_action.find(".send-request-success").addClass("active")
                    form_action.removeClass("hidden")
                }
            },
            error(error) {
            }, complete: function () {
            }
        });
    }
})

$(".switch-button-wrap .button-s").click(function (e) {
    $(this).toggleClass("switch")
})

$(".close-poupup-add-top-cart").click(function (e) {
    $("#mask-special").hide()
    $(".box-add-to-cart").removeClass("active")
})


function calculate_add_to_cart() {
    let kg = 1;
    let unit_term_id = null;

    let poupup = $(".box-add-to-cart")
    let price = poupup.attr("data-price")
    let post_id = poupup.attr("data-id")
    let count = poupup.find("input").val()
    let unit_on = null;
    if (!(poupup.find(".select-vip").hasClass("hidden"))) {
        let item_unit = poupup.find(".tab-title-select li.active")
        unit_term_id = item_unit.attr("data-id");
        kg = item_unit.attr("data-kg");
        unit_on = item_unit.attr("data-unit-one");
        if (isNaN(kg)) {
            kg = 1;
        }
    }

    let weight;
    let total;
    //calculate weight , total
    if (unit_on == 'true') {
        weight = kg;
        total = price * count;
    } else {
        weight = kg * count;
        total = price * weight;
    }

    //set data in poupup
    poupup.find(".total").text(total.toLocaleString())
    poupup.find(".weight").text(weight.toLocaleString())
    return {
        post_id,
        count,
        unit_term_id,
        weight,
        total,
        kg,
    };
}

$("body").on("click", '.openPoupupAddToCart', function () {
    let element = $(this)
    let price = element.attr("data-price")
    let id_product = element.parents(".row-product").attr("data-id")
    let units = element.attr("data-units");
    if (units.length) {
        let poupup = $(".box-add-to-cart")
        let description = element.attr("data-description")
        poupup.attr("data-id", id_product)
        poupup.attr("data-price", price)
        price = parseFloat(price)
        poupup.find(".per_unit").text(price.toLocaleString())
        poupup.find("input").val(1)

        if (description.length) {
            poupup.find(".description").text(description)
            poupup.find(".description").css('display', 'flex');
        } else {
            poupup.find(".description").text('')
            poupup.find(".description").css('display', 'none');
        }

        if (units.length) {
            units = JSON.parse(units);
            let unit_one = units[0].unit_one;
            if (unit_one) {
                poupup.find(".unit").text(units[0].name)
            } else {
                poupup.find(".unit").text('کیلو')
            }

            poupup.find(".tab-title-select").hide()
            poupup.find(".select-onclick").removeClass('active')

            poupup.find(".tab-title-select").empty()
            units.map(function (value, key) {
                poupup.find(".tab-title-select").append(`
                <li class="item tab item-css ${key == 0 ? "active" : ''}" data-id="${value.unit}" data-name="${value.name}" data-kg="${value.kg}" data-unit-one="${value.unit_one}">
                   ${value.name}
                </li>
            `)
            })
            poupup.find(".select-vip.addtocart").removeClass("hidden")
        } else {
            poupup.find(".select-vip.addtocart").addClass("hidden")
        }

        $(".select-vip.addtocart").each(function () {
            let text = $(this).find("ul li.active")
            $(this).find(".text").html(text.text());
            $(this).find(".text").attr("data-id", text.attr("data-id"));
        })

        $("#mask-special").show()
        $(".box-add-to-cart").addClass("active")

    } else {
        AddToCartProduct({ "post_id": id_product, "count": 1 })
    }
    calculate_add_to_cart()

})

if ($(".box-add-to-cart").length) {
    $(".box-add-to-cart input").on("change input", function (e) {
        calculate_add_to_cart()
    })

    $("body").on("click", '.select-vip.addtocart .tab-title-select li', function (e) {
        calculate_add_to_cart()
    })

    $(".box-add-to-cart .BoxQuantity .increase ,.box-add-to-cart .BoxQuantity .decrease").click(function (e) {
        calculate_add_to_cart()
    })

}

$(".add-to-cart-poupup-final").click(function () {
    $(".box-poupup-special").removeClass("active")
    $("#mask-special").hide()
    let data = calculate_add_to_cart()
    AddToCartProduct({ "post_id": data.post_id, "count": data.count, "term_id": data.unit_term_id })
})


//cart
const LIST_PRODUCT_CART = 'list_product_cart';

function AddToCartProductAjax(args) {
    $.ajax(theme_data.ajax_url, {
        dataType: 'json',
        data: args.data,
        async: false,
        method: "POST",
        success: function ({ message, count }) {
            Toast.fire({
                icon: "success",
                title: message,
            });
            $(".count-items-cart").html(count)
            if ($(".list-items-cart").length) {
                if (count == 0) {
                    location.reload()
                }
            }
        },
        error: function (jqXhr, textStatus, errorMessage) { // error callback 

        }
    })
}

function AddToCartProduct(args) {
    // Validate the value of ProductId to ensure it is a valid number
    if (isNaN(args.post_id)) {
        return;
    }

    // Validate the value of ProductId to ensure it is greater than zero
    if (parseInt(args.post_id) <= 0) {
        return;
    }

    // Prepare the arguments for the AddtoCart function
    const args_ajax = {
        data: {
            'action': 'add_to_cart_product',
            'post_id': args.post_id,
            'count': args.count,
            'term_id': args.term_id,
        }
    };

    // Call the AddtoCart function with the prepared arguments
    AddToCartProductAjax(args_ajax);
}

if ($(".cart-page").length) {
    let TimeOutCart = null;

    function calculate_cart() {
        let list_summary = $(`.list-items-cart .item-cart`);
        var total_price = 0;
        var total_weight = 0;
        list_summary.each(function (key, item) {
            let kg = parseInt($(item).attr('data-kg'));
            let price = parseInt($(item).attr("data-price"));
            let unit_one = parseInt($(item).attr("data-unit-one"));
            let count = parseInt($(this).find("input").val());
            let total_item;
            if (isNaN(unit_one)) {
                total_item = count * price;
            } else {
                total_item = kg * count * price;
            }
            total_price = total_item + total_price;
            total_weight += kg * count;

        })
        let tax = (total_price * 9) / 100;
        let total_final = total_price + tax;
        if (!isNaN(total_price)) {
            $(".total-price").html(total_price.toLocaleString())
        }
        if (!isNaN(total_weight)) {
            $(".total-weight").html(total_weight.toLocaleString())
        }
    }

    calculate_cart()

    $(".change-count-product").on("input change", function (e) {
        e.preventDefault();
        clearTimeout(TimeOutCart)
        TimeOutCart = setTimeout(() => {
            let post_id = $(this).parents(".item-cart").attr('data-id');
            let count = $(this).val();
            let place = 'fix';
            AddToCartProduct({ post_id, count, place })
            calculate_cart()
        }, 1000);

    })

    $(".BoxQuantity .increase , .BoxQuantity .decrease").click(function (e) {
        e.preventDefault();
        clearTimeout(TimeOutCart)
        TimeOutCart = setTimeout(() => {
            let post_id = $(this).parents(".item-cart").attr('data-id');
            let count = $(this).parent('.BoxQuantity').find("input").val();
            let place = 'fix';
            AddToCartProduct({ post_id, count, place })
            calculate_cart()
        }, 800);
    })

    $(".BoxQuantity .delete").click(function (e) {
        e.preventDefault();
        clearTimeout(TimeOutCart)
        TimeOutCart = setTimeout(() => {
            let post_id = $(this).parents(".item-cart").attr('data-id');
            let count = 0;
            AddToCartProduct({ post_id, count })
            calculate_cart()
            $(this).parents(".item-cart").remove()
        }, 800);
    })

    $(".select-vip .item").click(function () {
        let unit_term_id = $(this).attr('data-id')
        let post_id = $(this).parents('.item-cart').attr('data-id')
        let count = $(this).parents('.item-cart').find(".change-count-product").val()
        AddToCartProduct({ "post_id": post_id, "count": count, "term_id": unit_term_id });
        location.reload();
    })
}

if ($(".box-input-search-price-notification")) {
    function get_result_search_ajax_panel(args) {
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: args.data,
            method: "POST",
            async: false,
            success: function (data, status, xhr) {
                $(".box-list-product-price-notification").html(data.html).show()
                $('.box-input-search-price-notification .search-loading').fadeOut()
            },
            error: function (jqXhr, textStatus, errorMessage) { // error callback 

            }
        })
    }

    var AjaxSearchTimeOut;
    $(".box-input-search-price-notification input").click(function (e) {
        e.preventDefault()
        if ($(".box-input-search-price-notification").length) {
            $(".box-list-product-price-notification").show()
        }
    })

    $(".box-input-search-price-notification input").on('keypress keydown keyup', function () {
        let search_word = $(this).val();
        clearTimeout(AjaxSearchTimeOut);
        if (search_word.length > 3) {
            $('.box-input-search-price-notification .search-loading').fadeIn()
            AjaxSearchTimeOut = setTimeout(() => {
                args = {
                    'data': {
                        'action': "get_result_search_ajax_panel",
                        'search': search_word,
                    },
                }
                get_result_search_ajax_panel(args);
            }, 1000);
        } else {
            $(".box-list-product-price-notification").hide()
            $('.box-input-search-price-notification .search-loading').fadeOut()
        }
        if (search_word.length == 0) {
            $(".box-list-product-price-notification").hide()
            $('.box-input-search-price-notification .search-loading').fadeOut()
        }

    });

}


//ajax delete address panel
$('.item-address-panel .delete').click(function () {
    event.preventDefault();
    let item = $(this).parents(".item-address-panel")
    const key = item.attr('data-key');

    $.ajax({
        url: theme_data.ajax_url,
        type: 'POST',
        dataType: 'json',
        data: {
            action: 'wp_delete_address',
            key: key,
        },
        success(response) {
            Toast.fire({
                icon: 'success',
                title: response.message,
            });
            item.remove()
        },
        error(error) {

        },

    });
});

function active_adress(args) {
    $.ajax({
        url: theme_data.ajax_url,
        type: 'POST',
        dataType: 'json',
        data: {
            action: 'wp_active_address',
            key: args.key
        },
        success(response) {
            let message = response.message;
            if (message) {
                Toast.fire({
                    icon: 'success',
                    html: message,
                });
            }
            $(args.active).siblings().removeClass("active")
            $(args.active).addClass("active")
        },
        error(error) { },

    });
}

$(".item-address-panel").click(function (params) {
    let item = $(this)
    const key = item.attr('data-key');
    args = {
        "key": key,
        "active": item,
        "parents": $(this).parents(".list")
    };
    active_adress(args);
})




//chart
const getOrCreateTooltip = (chart) => {
    let tooltipEl = chart.canvas.parentNode.querySelector('div');

    if (!tooltipEl) {
        tooltipEl = document.createElement('div');
        tooltipEl.style.opacity = 1;
        tooltipEl.style.pointerEvents = 'none';
        tooltipEl.style.position = 'absolute';
        // tooltipEl.style.transform = 'translate(-50%, 0)';
        tooltipEl.style.transition = 'all .1s ease';
        const table = document.createElement('table');
        table.style.margin = '0px';
        tooltipEl.appendChild(table);
        chart.canvas.parentNode.appendChild(tooltipEl);
    }

    return tooltipEl;
};

const externalTooltipHandler = (context) => {
    // Tooltip Element
    const { chart, tooltip } = context;
    const tooltipEl = getOrCreateTooltip(chart);
    let data = tooltip.dataPoints[0];
    let attr = tooltip.body[0].lines[0];
    // Hide if no tooltip
    if (tooltip.opacity === 0) {
        tooltipEl.style.opacity = 0;
        return;
    }

    // Set Text
    if (tooltip.body && attr) {
        const titleLines = tooltip.title || [];
        const bodyLines = tooltip.body.map(b => b.lines);

        let html = `<div class="box-change-price-chart p-3 rounded-xl ${attr.price_change}">
                        <span class="flex items-center justify-between gap-[2px]">
                            <i class="icon-arrow-top-s status-icon navasan-icon"></i>
                            <ins class="percent">${attr.percentage_change}</ins>
                            <i class="icon-percent"></i>
                        </span>
                        <div class="flex items-center gap-1">
                            <ins class="price">${(attr.price_difference)}</ins>
                        </div>
                    </div>
                    `;

        const tableRoot = tooltipEl.querySelector('table');
        $(tableRoot).addClass("tooltipstyle")

        // Remove old children
        while (tableRoot.firstChild) {
            tableRoot.firstChild.remove();
        }

        // Add new children
        $(tableRoot).html(html)
    }

    const { offsetLeft: positionX, offsetTop: positionY } = chart.canvas;

    // Display, position, and set styles for font
    tooltipEl.style.opacity = 1;

    // Calculate the left position for the tooltip
    const tooltipWidth = tooltipEl.offsetWidth;
    const chartWidth = chart.canvas.offsetWidth;
    let leftPosition = positionX + tooltip.caretX - (tooltipWidth / 2);

    // Check if the tooltip exceeds the chart's boundaries
    if (leftPosition < 0) {
        leftPosition = 0;
    } else if (leftPosition + tooltipWidth > chartWidth) {
        leftPosition = chartWidth - tooltipWidth;
    }

    tooltipEl.style.left = leftPosition + 'px';
    tooltipEl.style.top = positionY + tooltip.caretY - 10 + 'px';
};

let moduleChangeChart = null;
function CreatChartPriceHome(args) {
    if (moduleChangeChart) {
        moduleChangeChart.destroy();
    }
    let list = args.list_details;
    const ctx = $('.ChangePriceChart-js');
    let args_chart = {
        type: 'line',
        data: {
            labels: args.labels,
            datasets: [{
                label: args.datasets.lable,
                data: args.datasets.data,
                pointBackgroundColor: 'transparent',
                borderWidth: 2,
                lineTension: 0.3,
                pointRadius: 4,
                pointHoverRadius: 4,
                borderColor: '#e8ebf1',
                pointBorderColor: 'rgb(0, 0, 0, 0)',
                pointBackgroundColor: function (context) {
                    let index = context.dataIndex;
                    let value = context.dataset.data[index];
                    let prevValue = context.dataset.data[index - 1]
                    let nextValue = context.dataset.data[index + 1]
                    if (index == 0) {
                        return '#f3f4f7'
                    } else {
                        if (value > prevValue) {
                            return '#1fcfa1'
                        } else if (value < prevValue) {
                            return '#f4065a'
                        } else if (value == prevValue) {
                            return "#8093ac"
                        }
                    }
                }

            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    intersect: false,
                    mode: 'nearest',
                    enabled: false,
                    position: 'nearest',
                    external: externalTooltipHandler,
                    callbacks: {
                        label: function (tooltipItem, data) {
                            if (list) {
                                return [list[tooltipItem.label]]
                            }
                        }
                    }
                },
            },

            scales: {
                y: {
                    // display: false,
                    beginAtZero: false,
                    grid: {
                        display: true,
                        tickColor: '#ffffff'
                    },
                    ticks: {
                        display: false,
                        color: function (item) {
                            if (item.index % 2 == 0) {
                                return "#1f4983"
                            } else {
                                return "#9babc1"
                            }

                        },
                        font: {
                            // family: 'YekanBakh',
                            size: 12,
                            weight: '700',
                        },
                    },
                    border: {
                        display: false
                    }
                },
                x: {
                    // display: false,
                    grid: {
                        display: true,
                    },
                    border: {
                        display: false
                    },
                    ticks: {
                        display: false,
                        color: '#1f4983',
                        font: {
                            // family: 'YekanBakh',
                            size: 14,
                            weight: '700'
                        },
                        // padding: 20,
                    },
                }
            },

        }
    };
    moduleChangeChart = new Chart(ctx, args_chart);
}

function ajax_chart(args) {
    $.ajax(theme_data.ajax_url, {
        dataType: 'json',
        data: args,
        method: "POST",
        async: false,
        success: function (data, status, xhr) {
            let list = data.data;
            CreatChartPriceHome(list)
        },
        error: function (jqXhr, textStatus, errorMessage) { // error callback 
            console.log(jqXhr, textStatus, errorMessage);
        }
    })
}

if ($(".ChangePriceChart").length) {
    let product_id = $(".ChangePriceChart").attr("data-product-id")
    if (product_id && product_id != 0) {
        let data = {
            "action": 'action_price_chart',
            'product_id': product_id,
        }
        ajax_chart(data)
    }
}

$(".row-product .chart-event").click(function (e) {
    let product_id = $(this).parents(".row-product ").attr("data-id")
    let title = $(this).parents(".row-product").find("td .title").text()
    $(".title-chart").text(title)
    $(".ChangePriceChart-js").attr("data-product-id", product_id)
    if (product_id && product_id != 0) {
        let data = {
            "action": 'action_price_chart',
            'product_id': product_id,
        }
        ajax_chart(data)
    }
})

if ($("input[name=originId]").length) {
    function get_result_search_taraabar_ajax(args) {
        $.ajax(theme_data.ajax_url, {
            dataType: 'json',
            data: args.data,
            method: "POST",
            async: false,
            success: function (data, status, xhr) {
                let select = $(args.this).siblings(".tab-title-select-transport")
                select.empty()
                $.map(data.data, function (elementOrValue, indexOrKey) {
                    select.append(`
                        <li class="item tab text-[14px] text-[#233564] font-bold px-4 cursor-pointer" data-id="${elementOrValue.originId}" data-name="${elementOrValue.name}">
                            ${elementOrValue.name}
                        </li>
                    `);
                });
                select.show()
            },
            error: function (jqXhr, textStatus, errorMessage) { // error callback 

            }, complete: function () {
                $(args.this).parents(".box-input").find(".search-loading").hide()
            },
        })
    }

    var AjaxSearchTimeOut;
    $(".box-select-transport .search").on('keypress keydown keyup', function () {
        $(this).parents(".box-input").find(".search-loading").show()
        let search_word = $(this).val();
        if (search_word.length > 1) {
            clearTimeout(AjaxSearchTimeOut);
            AjaxSearchTimeOut = setTimeout(() => {
                args = {
                    'data': {
                        'action': "get_result_search_taraabar_ajax",
                        'search': search_word,
                    },
                    'this': $(this)
                }
                get_result_search_taraabar_ajax(args);
            }, 1000);
        }
    });

    $("body").on("click", ".tab-title-select-transport li", function () {
        let name = $(this).attr("data-name")
        let id = $(this).attr("data-id")
        let input_hidden = $(this).parents(".box-input").find("input[type=hidden]")
        let input_text = $(this).parents(".box-input").find("input[type=text]")
        let select = $(this).parents(".box-input").find("ul")
        select.hide()
        input_hidden.val(id)
        input_text.val(name)
    })

    $(".calculate-transport").submit(function (e) {
        e.preventDefault();
        let originId = $(this).find("input[name=originId]");
        let originId_val = originId.val();
        let destinationId = $(this).find("input[name=destinationId]");
        let destinationId_val = destinationId.val();
        let select = $("select[name=taraabarLoaderTypeIds]")
        let captcha = $('.calculate-transport [name=g-recaptcha-response]');
        let status = true;

        if (!originId_val.length) {
            originId.parents(".box-input").addClass("error")
            status = false;
        }
        if (!destinationId_val.length) {
            destinationId.parents(".box-input").addClass("error")
            status = false;
        }
        if (!captcha.val().length) {
            captcha.parents(".g-recaptcha").addClass("error")
            status = false;
        }

        if (status) {
            $.ajax(theme_data.ajax_url, {
                dataType: 'json',
                data: {
                    "action": "send_request_taraabar",
                    originId: originId_val,
                    destinationId: destinationId_val,
                    taraabarLoaderTypeIds: select.val(),
                    recaptcha: captcha.val()
                },
                async: false,
                method: "POST",
                success: function (data, status, xhr) {
                    if (data.price) {
                        $(".price-transport").html((data.price).toLocaleString())
                    }
                },
                error: function (jqXhr, textStatus, errorMessage) { // error callback 
                }
            })

        }
    })
}

if ($('.star-comment-icon').length) {
    var stars = $(".star-comment-icon");
    stars.hover(function () {
        if (!$(this).parent().hasClass("clicked")) {
            $(this).addClass("hover-color-change");
            $(this).prevAll().addClass("hover-color-change");
        }
    }, function () {
        if (!$(this).parent().hasClass("clicked")) {
            stars.removeClass("hover-color-change");
        }
    });

    stars.click(function () {
        var index = $(this).index() + 1;
        if (!$(this).parent().hasClass("clicked")) {
            $(this).parents(".box-rating-comment").find("input[name=rating]").val(index)
            $(this).addClass("click-color-change");
            $(this).prevAll().addClass("click-color-change");
            stars.removeClass("hover-color-change");
            $(this).parents().addClass("clicked")
        }
    });
}

$(".open_barcode_poupup").click(function name(params) {
    let img = $(this).attr("data-img");
    $(".box-poupup.barcode").remove()
    $("#mask-special").fadeIn()
    $("body").append(`
        <div class="box-poupup barcode active">
            <div class="flex items-center justify-between pb-8 cursor-pointer close-action-box-barcode a-md:pb-4">
                <span class='text-[14px] text-[#779494] font-bold'>بستن</span>
                <i class="icon-close text-[12px] text-[#f23248] w-9 h-9 rounded-xl bg-white flex items-center justify-center"></i>
            </div>
            <div class="">
                <img src="${img}" alt="barcode" class="w-36 h-36 object-contain m-auto">
            </div>
        </div>
    `);
})

$("body").on("click", ".close-action-box-barcode", function () {
    $("#mask-special").fadeOut()
    $(".box-poupup.barcode").remove()
})

$(".mobile-filter").click(function () {
    $("#mask").fadeIn()
    $(".box-list-fillter").animate({
        bottom: "0px",
    }, 500)
})

$(".close-fillter-box-shop").click(function () {
    $("#mask").hide()
    $(".box-list-fillter").animate({
        bottom: "-200%",
    }, 0)
})


$("#mask").hover(function () {
    if ($(".box-all-menu").hasClass("z99999")) {
        $(".box-menu-absolute").hide()
        $("#mask").hide()
        $(".box-all-menu").removeClass("z99999")
    }
    if ($(".box-hover-call-header-open ").hasClass("z99999")) {
        let item = $(".box-hover-call-header-open");
        item.removeClass("active")
        item.removeClass("z99999")
        $("#mask").hide()
    }

})

$(".best-price-tap").click(function () {
    $(".tab-title .tab-best-price").click()
    Section = $(".tab-content")
    $('html, body').animate({
        scrollTop: Section.offset().top - 100
    }, 1000);
})

$(".share-tap-single").click(function () {
    $(".tab-title .tab-contents").click()
    Section = $("#Box-rating-Share")
    $('html, body').animate({
        scrollTop: Section.offset().top - 100
    }, 1000);
})

$(".items-tab-content").each(function () {
    if ($(this).text().trim() == '') {
        let data_tab = $(this).attr("data-tabc");
        $(`.item-tab-single[data-tab=${data_tab}]`).hide();
    }
});


if ($('.error404').length) {
    const span = $('.error404 ').find('.counter-timer');
    let counter = span.attr("data-time");
    const myTimer = setInterval(function () {
        if (counter >= 0) {
            span.html(counter);
        }
        counter--;
        if (counter <= 0) {
            clearInterval(myTimer);
            window.location.href = '/';
        }
    }, 1000);
}

$(document).ready(function () {
    if ($("#app").length) {
        var lat = $("#app").data("lat");
        var lng = $("#app").data("lng");
        if (lat.length == 0) {
            lat = '32.67237925383597';
        }
        if (lng.length == 0) {
            lng = '51.728525161743164';
        }
        let Your_API_Key = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsImp0aSI6IjNmMjUyMmU1Zjk2N2ZmNDY2N2Y2MWQyMDYwN2FlN2ZhNmE5ZDUyMThlODZkMDkyNjlhNjg3N2E3NmUxODUzMGMxMmI2MjVlYzI3OWE2YmRjIn0.eyJhdWQiOiIyNjg5NSIsImp0aSI6IjNmMjUyMmU1Zjk2N2ZmNDY2N2Y2MWQyMDYwN2FlN2ZhNmE5ZDUyMThlODZkMDkyNjlhNjg3N2E3NmUxODUzMGMxMmI2MjVlYzI3OWE2YmRjIiwiaWF0IjoxNzEyNjA1NjE1LCJuYmYiOjE3MTI2MDU2MTUsImV4cCI6MTcxNTE5NzYxNSwic3ViIjoiIiwic2NvcGVzIjpbImJhc2ljIl19.XmasZYcKkuU8GUqua-2Lm0TXKbLxjAs3N1KVBNegqj25YIx827uOJ1eB3R8VH_88cSpZUusNde6bMemfp0xrSqYSdq_P1ZfBTV52kEz9VWhRCssMOuYmUWaVAjALU2jQyAULs2Hvtq1t_p313NgXjpIPsDG1UX6f6_DnSBQ2du9LmXAz5rJBXTKIQT9Lv--l7IyejmebQ7CHLGSYWkFbPW-wRSBdPE3fQKc_IM2J6EtocxOHKY529JOMXjYlv0t-el-2Gj7u9E8FIk429PHqAzH17-IDw28C4Frk6vJtTgCpwOVDmz8RcnxTcKuTElmywOMYu2hqyUEGe3MvB3JEkA';
        //create map and layers
        var app = new Mapp({
            element: '#app',
            presets: {
                latlng: {
                    lat: lat,
                    lng: lng
                },
                zoom: 15
            },
            apiKey: Your_API_Key
        });
        var crosshairIcon = {
            iconUrl: theme_data.theme + "/assets/img/map.png",
            iconSize: [30, 30], // size of the icon
            iconAnchor: [10, 10], // point of the icon which will correspond to marker's location
        };
        app.addMarker({
            name: 'basic-marker',
            latlng: {
                lat: lat,
                lng: lng,
            },
            popup: {
                title: {
                    html: 'لوکیشن',
                },
                open: true,
            },
            icon: crosshairIcon,
        });
        app.map.on('click', function (event) {
            app.addMarker({
                name: 'basic-marker',
                latlng: {
                    lat: event.latlng.lat,
                    lng: event.latlng.lng,
                },
                popup: {
                    title: {
                        html: 'لوکیشن',
                    },
                    open: true,
                },
                icon: crosshairIcon,
            });
            $("input[name='lat']").val(event.latlng.lat)
            $("input[name='lng']").val(event.latlng.lng)
        });


        app.addVectorLayers();
        app.addGeolocation({
            history: true,
            callback: function () {
                $("input[name='lat']").val(app.states.user.latlng.lat)
                $("input[name='lng']").val(app.states.user.latlng.lng)
            },
        });

        var drawnMarker = new L.LayerGroup();
        app.map.addLayer(drawnMarker);

        //search object
        const search = {
            params: {
                text: null
            },
            search: function (options, calback) {
                if (options.text === null || options.text === '') {
                    return null;
                }
                //prepare data
                const data = {};
                for (let key in options) {
                    if (options[key] !== null && options[key] !== '') {
                        data[key] = options[key];
                    }
                }
                calback(null); ///show results
                $.ajax({
                    url: `https://map.ir/search/v2/`,
                    data: JSON.stringify(data),
                    method: 'POST',
                    beforeSend: function (request) {
                        request.setRequestHeader('x-api-key', Your_API_Key);
                        request.setRequestHeader('content-type', 'application/json');
                    },
                    success: function (data, status) {
                        calback(data); ///show results
                    },
                    error: function (error) {
                        calback({ 'odata.count': 0, value: [] }); /// show results
                    }
                });
            },
            setParams: function (key, value, onUpdate, calback) {
                this.params[key] = value;
                if (onUpdate) {
                    this.search(this.params, calback);
                }
            }
        };

        function showResults(results) {
            if (results === null) {
                $('.search-results').text('در حال جستجو...');
                $('.search-results').show();
            } else {
                let count = results['odata.count'];
                if (count > 0) {
                    $('.clear-seach').show();
                    let html = '';
                    results['value'].forEach(function (item, index) {
                        html += `<div data-title="${item.title}" data-address="${item.address
                            }" data-lat="${item.geom.coordinates[1]}" data-lon="${item.geom.coordinates[0]
                            }" class="search-result-item">`;
                        html += `<p class="search-result-item-title"><img src="https://map.ir/css/images/marker-default-white.svg"/>${item.title
                            }</p>`;
                        html += `<p class="search-result-item-address">${item.address}</p>`;
                        html += `</div>`;
                    });
                    //show results
                    $('.search-results').html(html);
                    $('.search-result-item').on('click', function (e) {
                        let lat = e.currentTarget.getAttribute('data-lat');
                        let lng = e.currentTarget.getAttribute('data-lon');
                        let title = e.currentTarget.getAttribute('data-title');
                        let address = e.currentTarget.getAttribute('data-address');
                        app.addMarker({
                            name: 'basic-marker',
                            latlng: {
                                lat,
                                lng
                            },
                            popup: {
                                title: {
                                    html: title
                                },
                                description: {
                                    html: address
                                },
                                open: true
                            },
                            icon: crosshairIcon,
                        });
                        app.map.flyTo({
                            lat,
                            lng
                        });
                        $("input[name='lat']").val(lat)
                        $("input[name='lng']").val(lng)
                        $('.search-results').hide();
                    });
                    $('.search-results').show();
                } else {
                    $('.clear-seach').show();
                    $('.search-results').html('<p>نتیجه ای یافت نشد</p>');
                }
            }
        }

        //clear search
        $('.clear-seach').click(function () {
            search.params = {
                text: null
            };

            $('.search-results').html('');
            $('.search-results').hide();
            $('.clear-seach').hide();
            $('input#search').val('');
            $('.leaflet-container').css('cursor', '');

            // if (app.groups.features !== undefined) {
            //     app.removeMarkers({
            //         group: app.groups.features.markers
            //     });
            // }
            // drawnMarker.clearLayers();
        });

        //text change event handling
        $('#search').on('keyup paste', function (e) {
            let text = $('input#search').val();
            if (text.length > 1) {
                search.setParams('text', text, true, showResults);
            }
        });
    }

    $("body").on("click", function (e) {
        if (!$(e.target).parents(".box-list-product-price-notification").length && !$(e.target).parents(".box-input-search-price-notification").length) {
            $(".box-list-product-price-notification").fadeOut()
        }
    });
});

$("body").on('click', '.table-product-archive tr:not(.dropdowntr) .icon-arrow-down-title-tr', function (e) {
    let expand = $(this)
    let item_tr = $(this).parents("tr")
    let product_id = item_tr.data("id")
    let product_title = item_tr.data("title")
    let items_attr = item_tr.find(".td_res")
    if (!item_tr.hasClass("active")) {
        if (!item_tr.next(".dropdowntr").length) {
            item_tr.closest('tr').after(`
			 <tr class="dropdowntr" data-id="${product_id}" data-title="${product_title}">
				   <td colspan="100">
						 <ul class="ulMuiCollapse-root" >
							${items_attr.map(function () {
                const title = $(this).data('title');
                const content = $(this).html();
                if (content.trim()) {
                    return `<li>
										<span class="title">${title}</span>
										<span class="content">${content}</span>
										</li>`;
                }
            }).get().join('')}
						 </ul>
				   </td>
			 </tr>`)
            item_tr.addClass("active")
            item_tr.next('.dropdowntr').show()
        } else {
            item_tr.addClass("active")
            item_tr.next(".dropdowntr").show()
        }

    } else {
        item_tr.next(".dropdowntr").remove();
        item_tr.removeClass("active")
    }
});

var tab_index_product;
$(".section-tab-product .tab-title-o .tab-o").click(function (e) {
    clearInterval(tab_index_product)
    tab_index_product = setTimeout(() => {
        let id = $(this).data("tab-o")
        $(this).parents(".section-tab-product").find(`.items-tab-content[data-tabc-o='${id}']`).find(".row-product:first-child .chart-event").click()
    }, 1000);
})

$(".section-tab-product .tab-title-o .tab-o").hover(function (e) {
    $(this).click()
})

let inputs = $('.list-code .numeric-input');
inputs.on('input', function () {
    const allFilled = inputs.toArray().every(input => $(input).val());
    if (allFilled) {
        $(this).parents("form").submit()
    }
});

$('#newsTicker2').breakingNews({
    height: 23,
    direction: 'rtl',
    fontSize: "default",
    themeColor: "default",
    background: "default",
    borderWidth: 0,
    direction: "rtl",
    zIndex: 99999,
});

$(".open-calculator-action ").click(function () {
    $(".weight-table-content").toggle();
    $(".weight-details").animate(
        {
            bottom: "0px",
        },
        500
    );
});

$(".head-weight-table").click(function () {
    $(".weight-table-content").toggle();
    $(".weight-details").animate(
        {
            bottom: "0px",
        },
        500
    );
});




$(".box-header-sticky").ready(function () {
    $(".box-header-sticky").ready(function () {
        var documentHeight = $(document).height();
        var windowHeight = $(window).height() + 500;
        $(document).scroll(function () {
            let scrollTop = $(document).scrollTop();
            let box_search_sticky = $(".box-header-sticky");
            let header_top = $(".header-top");

            if (windowHeight < documentHeight) {
                if (scrollTop > header_top.height()) {
                    if (!box_search_sticky.hasClass("sticky")) {
                        $(".box-header-sticky").addClass("sticky");
                        $(".box-menu-absolute").addClass("menu-sticky");
                    }
                } else {
                    if (box_search_sticky.hasClass("sticky")) {
                        $(".box-header-sticky").removeClass("sticky");
                        $(".box-menu-absolute").removeClass("menu-sticky");
                    }
                }
            }
        });
    });
})
