//register Toast 
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
})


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
    spaceBetween: 33,
    direction: 'horizontal',
    breakpoints:
    {
        1278: { direction: 'vertical', }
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
        delay: 5000,
        disableOnInteraction: true
    },
});




//player index
if ($(".player").length) {
    $(".player").each(function () {
        new Plyr($(this), {
        });
    })
}

if ($(".player-video").length) {
    new Plyr('.player-video', {});
}

//table index
var tables = $('.table-product-index').DataTable({
    // searching: false,
    lengthChange: false,
    info: false,
    pageLength: 5,
    "paging": false,
    responsive: true,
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
});

var tables = $('.table-product-archive').DataTable({
    // searching: false,
    lengthChange: false,
    info: false,
    pageLength: 5,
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

var tables = $('.table-order-panel').DataTable({
    // searching: false,
    lengthChange: false,
    info: false,
    pageLength: 5,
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


function checkWindowSize() {
    if ($(window).width() <= 992) {
        if ($(".select-vip").length) {
            $(".select-vip").each(function () {
                let text = $(this).find("ul li.active").text()
                $(this).find(".text").html(text);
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

$(document).ready(function () {
    checkWindowSize();
});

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

$(document).ready(function () {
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


    }

    $(".passwordInput").on("input", checkPasswordStrengthLive);
    checkPasswordStrengthLive();
});


$(".box-table-contents .box-head").click(function () {
    $(this).parent().find("ul").slideToggle();
})

$(".item-fillter-tax .widget-title").click(function () {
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
        $(this).find(".show-more-js span").fadeOut();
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
    e.stopPropagation();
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

$("#mask , .close-box").click(function () {
    $("#mask").fadeOut(500);
    $("body").removeClass("overflow-hidden");
    $(".box-poupup").removeClass("active");
    $(".box-all-menu").removeClass("z99999");
    $(".box-menu-absolute").fadeOut();
    $(".box-hover-call-header-open").removeClass("active");
    $(".box-search-ajax-main").fadeOut();
    $(".box-all-search").removeClass('z99999');

})

$(".box-form-search input").on("click foucs", function () {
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

$(".box-hover-call-header").hover(function (e) {
    e.stopPropagation();
    let item = $(".box-hover-call-header-open");
    $("#mask").fadeIn(500);
    item.addClass("active")
    item.addClass("z99999")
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
