// Vite-compatible imports
import jQuery from "jquery";
window.$ = window.jQuery = jQuery;

import { Swiper } from "swiper";
import { Autoplay, EffectFade, Navigation, Pagination } from "swiper/modules";
import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";
import "swiper/css/effect-fade";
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
    } else {
        $(".js-main-nav").prepend($(".js-main-menu"));
        $(".js-toggle-panel").removeClass("is-active").attr("aria-expanded", false);
        $(".menu-item-mega").removeClass("is-open").children("a").attr("aria-expanded", false);
        $("body").removeClass("lock");
    }
};

replaceMenu();

// Header: subtiele schaduw zodra hij vastplakt
const toggleScrolled = () => $(".header").toggleClass("is-scrolled", window.scrollY > 16);
toggleScrolled();
window.addEventListener("scroll", toggleScrolled, { passive: true });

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

// Slider met eigen pijlen buiten de slider (reviews, toepassingen)
document.querySelectorAll(".js-slider").forEach((el) => {
    const section = el.closest(".js-slider-section");
    new Swiper(el, {
        modules: [Navigation],
        // Breedte komt van de Bootstrap-kolommen op de slides
        slidesPerView: "auto",
        navigation: {
            prevEl: section.querySelector(".js-slider-prev"),
            nextEl: section.querySelector(".js-slider-next")
        }
    });
});

// Fade-slider met voortgangsbalken (.slider-bar). De CSS-animatie van de actieve balk is de timer: klaar = volgende slide.
const progressSlider = (el, section, bars, options) => {
    const slider = new Swiper(el, {
        modules: [EffectFade, Navigation, Pagination],
        effect: "fade",
        fadeEffect: { crossFade: true },
        speed: 600,
        rewind: true,
        navigation: {
            prevEl: section.querySelector(".js-slider-prev"),
            nextEl: section.querySelector(".js-slider-next")
        },
        ...options
    });

    // Tijdens het vegen en buiten beeld staat de timer stil
    slider.on("touchStart", () => bars.classList.add("is-paused"));
    slider.on("touchEnd", () => bars.classList.remove("is-paused"));
    new IntersectionObserver(([entry]) => bars.classList.toggle("is-offscreen", !entry.isIntersecting), { threshold: 0.3 }).observe(el);

    bars.addEventListener("animationend", () => slider.slideNext());

    return slider;
};

// Homehero: teller en streepjes
document.querySelectorAll(".js-hero").forEach((el) => {
    const bars = el.querySelector(".js-hero-bars");
    if (!bars) return;

    progressSlider(el, el, bars, {
        pagination: {
            el: bars,
            clickable: true,
            bulletClass: "home-hero-bar",
            bulletActiveClass: "is-active",
            renderBullet: (index, className) => `<button class="${className} slider-bar" type="button" aria-label="Slide ${index + 1}"></button>`
        },
        on: {
            slideChange: (swiper) => {
                el.querySelector(".js-hero-current").textContent = String(swiper.realIndex + 1).padStart(2, "0");
            }
        }
    });
});

// Home, kwaliteit: tabs met balk onder de slides
document.querySelectorAll(".js-quality").forEach((el) => {
    const section = el.closest(".js-slider-section");
    const bars = section.querySelector(".js-quality-tabs");
    if (!bars) return;

    const tabs = [...bars.children];
    const slider = progressSlider(el, section, bars, {
        on: {
            slideChange: (swiper) => tabs.forEach((tab, index) => tab.classList.toggle("is-active", index === swiper.activeIndex))
        }
    });

    tabs.forEach((tab, index) => tab.addEventListener("click", () => slider.slideTo(index)));
});

// Toepassing: fotogalerij met thumbnails
document.querySelectorAll(".js-gallery").forEach((el) => {
    const section = el.closest(".js-slider-section");
    const thumbs = section.querySelectorAll(".js-gallery-thumbs > *");
    if (!thumbs.length) return;

    const gallery = new Swiper(el, {
        modules: [EffectFade, Navigation],
        effect: "fade",
        fadeEffect: { crossFade: true },
        rewind: true,
        navigation: {
            prevEl: section.querySelector(".js-slider-prev"),
            nextEl: section.querySelector(".js-slider-next")
        },
        on: {
            slideChange: (swiper) => thumbs.forEach((thumb, index) => thumb.classList.toggle("is-active", index === swiper.activeIndex))
        }
    });

    thumbs.forEach((thumb, index) => thumb.addEventListener("click", () => gallery.slideTo(index)));
});

// Home, stappen: klik op een stap toont het bijbehorende beeld
document.querySelectorAll(".js-steps").forEach((section) => {
    const steps = section.querySelectorAll(".js-step");
    const panels = section.querySelectorAll(".js-step-panel");

    steps.forEach((step, active) => {
        step.addEventListener("click", () => {
            steps.forEach((el, index) => {
                el.classList.toggle("is-active", index === active);
                el.setAttribute("aria-pressed", index === active);
                panels[index].classList.toggle("is-active", index === active);
            });
        });
    });
});

// Offertewizard: antwoord kiezen = volgende vraag; de antwoorden komen in het berichtveld van het formulier
document.querySelectorAll(".js-wizard").forEach((wizard) => {
    const steps = [...wizard.querySelectorAll(".js-wizard-step")];
    const bars = wizard.querySelectorAll(".js-wizard-bar");
    const back = wizard.querySelector(".js-wizard-back");
    const answers = [];
    let current = 0;

    const show = (index) => {
        current = index;
        steps.forEach((step, i) => { step.hidden = i !== index; });
        bars.forEach((bar, i) => bar.classList.toggle("is-active", i <= index));
        wizard.querySelector(".js-wizard-current").textContent = index + 1;
        back.hidden = index === 0;
        steps[index].querySelector(".js-wizard-title").focus({ preventScroll: true });

        const message = wizard.querySelector("[name='message']");
        if (message && index === steps.length - 1) message.value = `${answers.join("\n")}\n`;
    };

    steps.forEach((step, index) => {
        const options = step.querySelectorAll(".js-wizard-answer");
        options.forEach((option) => {
            option.addEventListener("click", () => {
                options.forEach((el) => el.classList.toggle("is-active", el === option));
                answers[index] = `${step.dataset.question} ${option.dataset.answer}`;
                show(index + 1);
            });
        });
    });

    back.addEventListener("click", () => show(current - 1));
});

// Contactformulier: vooringevuld met de offertebalk van de homepage (?toepassing=&postcode=&omvang=)
document.querySelectorAll(".contact-form form").forEach((form) => {
    const params = new URLSearchParams(window.location.search);
    const postcode = form.querySelector("[name='postcode']");
    const message = form.querySelector("[name='message']");
    const lines = [["Toepassing", params.get("toepassing")], ["Omvang", params.get("omvang")]]
        .filter(([, value]) => value)
        .map(([label, value]) => `${label}: ${value}`);

    if (postcode && params.get("postcode")) postcode.value = params.get("postcode");
    if (message && lines.length) message.value = `${lines.join("\n")}\n`;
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
