import Alpine from "alpinejs";
import Swiper from "swiper";
import "swiper/css";
import "swiper/css/effect-fade";
import "swiper/css/navigation";
import "swiper/css/pagination";
import { Autoplay, EffectFade, Navigation, Pagination } from "swiper/modules";

window.Alpine = Alpine;

const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
).matches;

function initHeader() {
    const header = document.querySelector("[data-site-header]");
    const progress = document.querySelector("[data-scroll-progress]");
    const floatingActions = document.querySelector("[data-floating-actions]");

    const onScroll = () => {
        if (header) {
            header.classList.toggle("is-scrolled", window.scrollY > 24);
        }

        if (floatingActions) {
            floatingActions.classList.toggle(
                "is-visible",
                window.scrollY > 420,
            );
        }

        if (progress) {
            const max =
                document.documentElement.scrollHeight - window.innerHeight;
            const value = max > 0 ? (window.scrollY / max) * 100 : 0;
            progress.style.width = `${value}%`;
        }
    };

    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
}

function initPreloader() {
    const preloader = document.querySelector("[data-preloader]");

    if (!preloader) {
        return;
    }

    const started = performance.now();
    let hidden = false;

    const hide = () => {
        if (hidden) {
            return;
        }

        hidden = true;

        const elapsed = performance.now() - started;
        const delay = Math.max(0, 1000 - elapsed);

        window.setTimeout(() => {
            preloader.classList.add("is-hidden");
            window.setTimeout(() => preloader.remove(), 800);
        }, delay);
    };

    if (document.readyState === "complete") {
        hide();
    } else {
        window.addEventListener("load", hide, { once: true });
    }

    window.setTimeout(hide, 2500);
}

function initReveal() {
    const items = document.querySelectorAll("[data-reveal]");

    if (!items.length) {
        return;
    }

    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
        items.forEach((item) => item.classList.add("is-visible"));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const counters =
                    entry.target.querySelectorAll("[data-counter]");

                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    counters.forEach((counter) => animateCounter(counter));
                    return;
                }

                entry.target.classList.remove("is-visible");
                counters.forEach((counter) => resetCounter(counter));
            });
        },
        { threshold: 0.15, rootMargin: "0px 0px -60px 0px" },
    );

    items.forEach((item) => observer.observe(item));
}

function resetCounter(el) {
    if (el.dataset.counted !== "true") {
        return;
    }

    el.dataset.counted = "false";
    el.textContent = `0${el.dataset.suffix || ""}`;
}

function animateCounter(el) {
    if (el.dataset.counted === "true") {
        return;
    }

    el.dataset.counted = "true";

    const target = Number(el.dataset.counter || 0);
    const suffix = el.dataset.suffix || "";
    const duration = Number(el.dataset.duration || 1800);
    const start = performance.now();

    if (prefersReducedMotion) {
        el.textContent = `${target.toLocaleString()}${suffix}`;
        return;
    }

    const tick = (now) => {
        const elapsed = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - elapsed, 3);
        el.textContent = `${Math.round(target * eased).toLocaleString()}${suffix}`;

        if (elapsed < 1) {
            requestAnimationFrame(tick);
        }
    };

    requestAnimationFrame(tick);
}

function initHeroSliders() {
    document.querySelectorAll("[data-hero]").forEach((root) => {
        const swiperEl = root.querySelector(".swiper");
        const nextEl = root.querySelector("[data-hero-next]");
        const prevEl = root.querySelector("[data-hero-prev]");
        const currentEl = root.querySelector("[data-hero-current]");
        const totalEl = root.querySelector("[data-hero-total]");
        const progressEl = root.querySelector("[data-hero-progress]");
        const slides = swiperEl
            ? swiperEl.querySelectorAll(".swiper-slide")
            : [];

        if (!swiperEl || slides.length === 0) {
            return;
        }

        if (totalEl) {
            totalEl.textContent = String(slides.length).padStart(2, "0");
        }

        new Swiper(swiperEl, {
            modules: [Autoplay, EffectFade, Navigation],
            effect: "fade",
            fadeEffect: { crossFade: true },
            speed: prefersReducedMotion ? 0 : 900,
            loop: slides.length > 1,
            watchOverflow: true,
            autoplay: prefersReducedMotion
                ? false
                : {
                      delay: 6800,
                      disableOnInteraction: false,
                      pauseOnMouseEnter: true,
                  },
            navigation: {
                nextEl,
                prevEl,
            },
            on: {
                init(instance) {
                    updateHeroMeta(instance, currentEl, progressEl);
                },
                slideChange(instance) {
                    updateHeroMeta(instance, currentEl, progressEl);
                },
            },
        });

        if (progressEl) {
            progressEl.style.animation = "none";
        }
    });
}

function updateHeroMeta(swiper, currentEl, progressEl) {
    if (currentEl) {
        const index = swiper.realIndex ?? swiper.activeIndex;
        currentEl.textContent = String(index + 1).padStart(2, "0");
    }

    if (progressEl) {
        progressEl.classList.remove("is-running");
        void progressEl.offsetWidth;
        progressEl.classList.add("is-running");
    }
}

function initProjectsSlider() {
    document.querySelectorAll("[data-projects-swiper]").forEach((root) => {
        const swiperEl = root.querySelector(".swiper");
        const nextEl = root.querySelector("[data-projects-next]");
        const prevEl = root.querySelector("[data-projects-prev]");

        if (!swiperEl) {
            return;
        }

        new Swiper(swiperEl, {
            modules: [Autoplay, Navigation, Pagination],
            slidesPerView: 1.08,
            spaceBetween: 20,
            grabCursor: true,
            watchOverflow: true,
            navigation: { nextEl, prevEl },
            pagination: {
                el: root.querySelector("[data-projects-dots]"),
                clickable: true,
                bulletClass: "mini-dot",
                bulletActiveClass: "mini-dot-active",
            },
            breakpoints: {
                640: { slidesPerView: 1.6, spaceBetween: 24 },
                768: { slidesPerView: 2.1, spaceBetween: 24 },
                1024: { slidesPerView: 2.9, spaceBetween: 26 },
                1280: { slidesPerView: 3.25, spaceBetween: 28 },
            },
            loop: true, // ← enable continuous loop
            autoplay: prefersReducedMotion
                ? false
                : {
                      delay: 5200,
                      disableOnInteraction: false,
                      pauseOnMouseEnter: true,
                  },
        });
    });
}

function initTestimonialSlider() {
    document.querySelectorAll("[data-testimonials-swiper]").forEach((root) => {
        const swiperEl = root.querySelector(".swiper");

        if (!swiperEl) {
            return;
        }

        new Swiper(swiperEl, {
            modules: [Autoplay, Navigation, Pagination],
            slidesPerView: 1.05,
            spaceBetween: 20,
            grabCursor: true,
            watchOverflow: true,
            autoplay: prefersReducedMotion
                ? false
                : {
                      delay: 5200,
                      disableOnInteraction: false,
                      pauseOnMouseEnter: true,
                  },
            navigation: {
                nextEl: root.querySelector("[data-testimonials-next]"),
                prevEl: root.querySelector("[data-testimonials-prev]"),
            },
            pagination: {
                el: root.querySelector("[data-testimonials-dots]"),
                clickable: true,
                bulletClass: "mini-dot",
                bulletActiveClass: "mini-dot-active",
            },
            breakpoints: {
                768: { slidesPerView: 1.7, spaceBetween: 24 },
                1024: { slidesPerView: 2.4, spaceBetween: 26 },
            },
            loop: true,
        });
    });
}

function initTeamSlider() {
    document.querySelectorAll("[data-team-swiper]").forEach((root) => {
        const swiperEl = root.querySelector(".swiper");

        if (!swiperEl) {
            return;
        }

        new Swiper(swiperEl, {
            modules: [Autoplay, Navigation, Pagination],
            slidesPerView: 1.1,
            spaceBetween: 20,
            grabCursor: true,
            watchOverflow: true,
            loop: true,
            autoplay: prefersReducedMotion
                ? false
                : {
                      delay: 5200,
                      disableOnInteraction: false,
                      pauseOnMouseEnter: true,
                  },
            navigation: {
                nextEl: root.querySelector("[data-team-next]"),
                prevEl: root.querySelector("[data-team-prev]"),
            },
            pagination: {
                el: root.querySelector("[data-team-dots]"),
                clickable: true,
                bulletClass: "mini-dot",
                bulletActiveClass: "mini-dot-active",
            },
            breakpoints: {
                640: { slidesPerView: 1.8, spaceBetween: 22 },
                768: { slidesPerView: 2.4, spaceBetween: 24 },
                1024: { slidesPerView: 3, spaceBetween: 26 },
                1280: { slidesPerView: 3.4, spaceBetween: 28 },
            },
        });
    });
}

function initLightbox() {
    const lightbox = document.querySelector("[data-lightbox-modal]");

    if (!lightbox) {
        return;
    }

    const image = lightbox.querySelector("[data-lightbox-image]");
    const close = lightbox.querySelector("[data-lightbox-close]");
    const previous = lightbox.querySelector("[data-lightbox-prev]");
    const next = lightbox.querySelector("[data-lightbox-next]");
    const triggers = Array.from(document.querySelectorAll("[data-lightbox]"));
    let currentIndex = -1;

    const showImage = (index) => {
        const trigger = triggers[index];

        if (!trigger?.dataset.lightbox) {
            return;
        }

        currentIndex = index;
        image.src = trigger.dataset.lightbox;
        image.alt = trigger.dataset.lightboxAlt || "";
    };

    const openLightbox = (index) => {
        showImage(index);
        lightbox.classList.add("is-open");
        lightbox.setAttribute("aria-hidden", "false");
        document.body.classList.add("no-scroll");
    };

    const closeLightbox = () => {
        lightbox.classList.remove("is-open");
        lightbox.setAttribute("aria-hidden", "true");
        document.body.classList.remove("no-scroll");
        image.src = "";
        currentIndex = -1;
    };

    const stepImage = (step) => {
        if (!lightbox.classList.contains("is-open") || triggers.length < 2) {
            return;
        }

        showImage((currentIndex + step + triggers.length) % triggers.length);
    };

    const hasMultipleImages = triggers.length > 1;

    if (previous) {
        previous.style.display = hasMultipleImages ? "" : "none";
    }

    if (next) {
        next.style.display = hasMultipleImages ? "" : "none";
    }

    triggers.forEach((trigger, index) => {
        trigger.addEventListener("click", (event) => {
            if (!trigger.dataset.lightbox) {
                return;
            }

            event.preventDefault();
            openLightbox(index);
        });
    });

    close?.addEventListener("click", closeLightbox);
    previous?.addEventListener("click", () => stepImage(-1));
    next?.addEventListener("click", () => stepImage(1));

    lightbox.addEventListener("click", (event) => {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (!lightbox.classList.contains("is-open")) {
            return;
        }

        if (event.key === "Escape") {
            closeLightbox();
        } else if (event.key === "ArrowLeft") {
            stepImage(-1);
        } else if (event.key === "ArrowRight") {
            stepImage(1);
        }
    });
}

function initBackToTop() {
    document.querySelectorAll("[data-to-top]").forEach((button) => {
        button.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? "auto" : "smooth",
            });
        });
    });
}

function initAdminLoading() {
    const overlay = document.querySelector("[data-admin-loading]");

    if (!overlay) {
        return;
    }

    let timer = null;

    const reveal = () => {
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
            overlay.hidden = false;
        }, 150);
    };

    const conceal = () => {
        window.clearTimeout(timer);
        overlay.hidden = true;
    };

    document.addEventListener("click", (event) => {
        const link = event.target.closest("a[href]");

        if (!link || link.dataset.noLoading !== undefined) {
            return;
        }

        if (
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            link.target === "_blank" ||
            link.hasAttribute("download")
        ) {
            return;
        }

        let url;

        try {
            url = new URL(link.href, window.location.href);
        } catch {
            return;
        }

        if (url.origin !== window.location.origin) {
            return;
        }

        if (
            url.pathname === window.location.pathname &&
            url.search === window.location.search
        ) {
            return;
        }

        reveal();
    });

    document.addEventListener("submit", (event) => {
        if (event.defaultPrevented || event.target.closest("[data-admin-modal]")) {
            return;
        }

        reveal();
    });

    window.addEventListener("pageshow", conceal);
}

document.addEventListener("DOMContentLoaded", () => {
    initPreloader();
    initHeader();
    initAdminLoading();
    initReveal();
    initHeroSliders();
    initProjectsSlider();
    initTestimonialSlider();
    initTeamSlider();
    initLightbox();
    initBackToTop();
});

Alpine.store("adminModal", {
    open: false,
    loading: false,
    title: "",
    html: "",
    errors: [],

    async show(url, title = "") {
        this.title = title;
        this.errors = [];
        this.html = "";
        this.open = true;
        this.loading = true;
        document.body.classList.add("no-scroll");

        try {
            const response = await fetch(url, {
                headers: { "X-Requested-With": "XMLHttpRequest" },
            });

            if (!response.ok) {
                throw new Error("Failed to load");
            }

            this.html = await response.text();
        } catch {
            this.errors = ["Unable to load this form. Please try again."];
        } finally {
            this.loading = false;
        }
    },

    close() {
        this.open = false;
        this.loading = false;
        this.html = "";
        this.errors = [];
        document.body.classList.remove("no-scroll");
    },

    async submit(form) {
        this.errors = [];
        this.loading = true;

        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: new FormData(form),
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },
            });

            if (response.status === 422) {
                const data = await response.json();
                this.errors = Object.values(data.errors || {}).flat();
                return;
            }

            if (!response.ok) {
                this.errors = ["Something went wrong. Please try again."];
                return;
            }

            const data = await response.json();

            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                window.location.reload();
            }
        } catch {
            this.errors = ["Network error. Please try again."];
        } finally {
            this.loading = false;
        }
    },
});

Alpine.start();
