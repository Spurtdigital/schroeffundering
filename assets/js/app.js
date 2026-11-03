// Vite-compatible imports
import jQuery from "jquery";
window.$ = window.jQuery = jQuery;

import { Swiper } from "swiper";
import { Autoplay, Navigation, Pagination } from "swiper/modules";
import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";
import { Fancybox } from "@fancyapps/ui";

window.Swiper = Swiper;

// Bind Fancybox to all links with data-fancybox attribute
Fancybox.bind("[data-fancybox]", {
    // Options
});

// Auto-init Swiper op elementen met data-swiper attribuut
document.querySelectorAll("[data-swiper]").forEach((el) => {
    new Swiper(el, {
        modules: [Autoplay, Navigation, Pagination],
        loop: el.hasAttribute("data-loop"),
        slidesPerView: Number(el.dataset.slidesPerView) || 1,
        spaceBetween: Number(el.dataset.spaceBetween) || 0,
        autoplay: el.hasAttribute("data-autoplay")
            ? { delay: Number(el.dataset.autoplay) || 5000 }
            : false,
        pagination: el.hasAttribute("data-pagination")
            ? { el: el.querySelector(".swiper-pagination"), clickable: true }
            : false,
        navigation: el.hasAttribute("data-navigation")
            ? {
                  nextEl: el.querySelector(".swiper-button-next"),
                  prevEl: el.querySelector(".swiper-button-prev")
              }
            : false
    });
});

// SCSS import voor Vite bundling
import "../scss/app.scss";

const mq = {
    sm: 576,
    md: 768,
    lg: 992,
    xl: 1200,
    xxl: 1400
};

// Toggle panel
$(document).on("click", ".js-toggle-panel", function (e) {
    e.preventDefault();
    $(this).toggleClass("is-active");
    $("body").toggleClass("lock");
});

// Close Panel
$(document).on("click", ".js-close-panel", function (e) {
    e.preventDefault();
    $(".js-toggle-panel").removeClass("is-active");
    $("body").removeClass("lock");
});

var replaceMenu = function () {
    if ($(window).width() < mq.xl) {
        $(".js-panel").append($(".js-main-menu"));
        $(".js-panel").append($(".js-header-top-menu"));
    } else {
        $(".js-header-top").append($(".js-header-top-menu"));
        $(".js-main-nav").prepend($(".js-main-menu"));
        $(".js-panel").removeClass("panel-active");
        $(".js-toggle-panel").removeClass("is-active");
        $("body").removeClass("lock");
    }
};

replaceMenu();

$(window).on("resize", function () {
    replaceMenu();
});
