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
    $(this).attr("aria-expanded", $(this).hasClass("is-active"));
    $("body").toggleClass("lock");

    // Panel dicht: mega menu terugzetten naar het hoofdmenu
    if (!$(this).hasClass("is-active")) {
        $(".menu-item-mega").removeClass("is-open").children("a").attr("aria-expanded", false);
    }
});

var replaceMenu = function () {
    if ($(window).width() < mq.xl) {
        $(".js-panel-menu").append($(".js-main-menu"));
        $(".js-panel-menu").append($(".js-header-top-menu"));
    } else {
        $(".js-main-nav").prepend($(".js-main-menu"));
        $(".js-toggle-panel").removeClass("is-active").attr("aria-expanded", false);
        $(".menu-item-mega").removeClass("is-open").children("a").attr("aria-expanded", false);
        $("body").removeClass("lock");
    }
};

replaceMenu();

// Panel: mega menu schuift over het menu i.p.v. naar de pagina te gaan
$(document).on("click", ".js-panel-menu .menu-item-mega > a", function (e) {
    e.preventDefault();
    $(this).attr("aria-expanded", true).parent().addClass("is-open");
});

$(document).on("click", ".js-mega-menu-back", function () {
    $(this).closest(".menu-item-mega").removeClass("is-open").children("a").attr("aria-expanded", false).trigger("focus");
});

$(window).on("resize", function () {
    replaceMenu();
});

// Reviews-slider met eigen pijlen buiten de slider
document.querySelectorAll(".js-reviews").forEach((el) => {
    const section = el.closest(".reviews");
    new Swiper(el, {
        modules: [Navigation],
        // Breedte komt van de Bootstrap-kolommen op de slides
        slidesPerView: "auto",
        navigation: {
            prevEl: section.querySelector(".js-reviews-prev"),
            nextEl: section.querySelector(".js-reviews-next")
        }
    });
});

// Projecthero: klik op een thumbnail om de achtergrond te wisselen
document.querySelectorAll(".js-project-hero-thumb").forEach((thumb, _, thumbs) => {
    thumb.addEventListener("click", () => {
        const image = document.querySelector(".js-project-hero-image");
        if (!image || thumb.classList.contains("is-active")) return;

        image.classList.add("is-fading");
        const next = new Image();
        next.onload = () => {
            image.removeAttribute("srcset");
            image.src = thumb.dataset.src;
            image.classList.remove("is-fading");
        };
        next.src = thumb.dataset.src;

        thumbs.forEach((el) => el.classList.toggle("is-active", el === thumb));
    });
});

// Inhoudsopgave (builder): vult zich met alle H2's uit de builder-rijen
document.querySelectorAll(".js-toc").forEach((list) => {
    document.querySelectorAll(".builder-row:not(.builder-toc) h2").forEach((heading, index) => {
        if (!heading.textContent.trim()) return;
        if (!heading.id) {
            heading.id = heading.textContent.trim().toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/(^-|-$)/g, "") || `sectie-${index + 1}`;
        }
        const item = document.createElement("li");
        const link = document.createElement("a");
        link.href = `#${heading.id}`;
        link.textContent = heading.textContent.trim();
        item.appendChild(link);
        list.appendChild(item);
    });
});

// Footer: menu's onder sm uitklappen
$(document).on("click", ".js-footer-toggle", function () {
    if ($(window).width() >= mq.sm) return;
    $(this).toggleClass("is-active").attr("aria-expanded", $(this).hasClass("is-active"));
    $(this).next(".js-footer-collapse").stop().slideToggle(250);
});
