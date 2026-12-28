(function () {
    'use strict';

    /* ----------------------------------------------------------------------
       Mobile navigation
       ---------------------------------------------------------------------- */
    var headerWrap = document.querySelector('.site-header-wrap');
    var navToggle = document.querySelector('.nav-toggle');
    var primaryNav = document.getElementById('main-nav');

    function setNavOpen(isOpen) {
        if (!headerWrap || !navToggle) {
            return;
        }

        headerWrap.classList.toggle('nav-open', isOpen);
        navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    if (headerWrap && navToggle && primaryNav) {
        navToggle.addEventListener('click', function () {
            setNavOpen(!headerWrap.classList.contains('nav-open'));
        });

        document.addEventListener('click', function (event) {
            if (!headerWrap.classList.contains('nav-open')) {
                return;
            }

            if (!headerWrap.contains(event.target)) {
                setNavOpen(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && headerWrap.classList.contains('nav-open')) {
                setNavOpen(false);
                navToggle.focus();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1199) {
                setNavOpen(false);
            }
        });
    }

    /* ----------------------------------------------------------------------
       Sticky header on scroll up + back-to-top button
       ---------------------------------------------------------------------- */
    var siteHeader = document.getElementById('site-header');
    var topbar = headerWrap ? headerWrap.querySelector('.topbar') : null;
    var goTopButton = document.getElementById('go-top');
    var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    var headerMetrics = {
        lastY: window.pageYOffset || document.documentElement.scrollTop || 0,
        topbarHeight: 0,
        ticking: false
    };

    function measureHeader() {
        if (!headerWrap || !siteHeader) {
            return;
        }

        headerMetrics.topbarHeight = topbar ? topbar.offsetHeight : 0;
        headerWrap.style.setProperty('--site-header-height', siteHeader.offsetHeight + 'px');
    }

    function updateHeader() {
        if (!headerWrap || !siteHeader) {
            return;
        }

        var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
        var delta = scrollY - headerMetrics.lastY;
        headerMetrics.lastY = scrollY;

        if (scrollY <= headerMetrics.topbarHeight) {
            headerWrap.classList.remove('is-header-fixed');
            siteHeader.classList.remove('is-visible');
            return;
        }

        if (!headerWrap.classList.contains('is-header-fixed')) {
            headerWrap.classList.add('is-header-fixed');
        }

        if (delta < 0 || headerWrap.classList.contains('nav-open')) {
            siteHeader.classList.add('is-visible');
        } else if (delta > 0) {
            siteHeader.classList.remove('is-visible');
        }
    }

    function updateGoTop() {
        if (!goTopButton) {
            return;
        }

        var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
        goTopButton.classList.toggle('is-visible', scrollY > 480);
    }

    function onScrollFrame() {
        headerMetrics.ticking = false;
        updateHeader();
        updateGoTop();
    }

    function requestScrollUpdate() {
        if (headerMetrics.ticking) {
            return;
        }

        headerMetrics.ticking = true;
        window.requestAnimationFrame(onScrollFrame);
    }

    measureHeader();
    updateHeader();
    updateGoTop();

    window.addEventListener('scroll', requestScrollUpdate, { passive: true });

    window.addEventListener('resize', function () {
        measureHeader();
        headerMetrics.lastY = window.pageYOffset || document.documentElement.scrollTop || 0;
        updateHeader();
        updateGoTop();
    });

    window.addEventListener('load', function () {
        measureHeader();
        updateHeader();
    });

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(function () {
            measureHeader();
            updateHeader();
        });
    }

    if (goTopButton) {
        goTopButton.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion.matches ? 'auto' : 'smooth'
            });
        });
    }

    /* ----------------------------------------------------------------------
       Carousels (facilities + news)
       - Every arrow click slides the track by one item, rotating the outgoing
         item to the opposite end, so both carousels loop seamlessly at any width.
       ---------------------------------------------------------------------- */
    var carousels = [];

    function initCarousel(viewport) {
        var name = viewport.getAttribute('data-carousel');
        var track = viewport.querySelector('[data-carousel-track]');
        var items = Array.prototype.slice.call(viewport.querySelectorAll('[data-carousel-item]'));
        var prevButton = document.querySelector('[data-carousel-prev="' + name + '"]');
        var nextButton = document.querySelector('[data-carousel-next="' + name + '"]');

        if (!track || items.length < 2) {
            return null;
        }

        var state = {
            rotating: false
        };

        function isOverflowing() {
            return track.scrollWidth > viewport.clientWidth + 1;
        }

        function getStep() {
            if (items.length > 1) {
                var step = items[1].offsetLeft - items[0].offsetLeft;
                if (step > 0) {
                    return step;
                }
            }

            return items[0].getBoundingClientRect().width;
        }

        function update() {
            var overflowing = isOverflowing();
            viewport.classList.toggle('is-scrollable', overflowing);

            if (!state.rotating) {
                track.style.transform = '';
            }
        }

        var SLIDE_DURATION = 400;

        function slide(direction) {
            if (state.rotating) {
                return;
            }

            state.rotating = true;
            viewport.classList.add('is-sliding');

            var step = getStep();
            var widths = items.map(function (item) {
                return item.getBoundingClientRect().width;
            });

            items.forEach(function (item, index) {
                item.style.flex = '0 0 ' + widths[index] + 'px';
            });

            var isNext = direction === 'next';
            var movingItem = isNext ? items[0] : items[items.length - 1];
            var clone = movingItem.cloneNode(true);

            clone.setAttribute('aria-hidden', 'true');
            clone.removeAttribute('data-carousel-item');
            clone.style.flex = '0 0 ' + (isNext ? widths[0] : widths[widths.length - 1]) + 'px';
            Array.prototype.forEach.call(clone.querySelectorAll('a, button'), function (element) {
                element.setAttribute('tabindex', '-1');
            });

            track.style.transition = 'none';

            if (isNext) {
                track.appendChild(clone);
                track.style.transform = 'translate3d(0, 0, 0)';
            } else {
                track.insertBefore(clone, items[0]);
                track.style.transform = 'translate3d(' + (-step) + 'px, 0, 0)';
            }

            void track.offsetWidth;

            var finished = false;

            function finishSlide() {
                if (finished) {
                    return;
                }

                finished = true;
                track.removeEventListener('transitionend', onTransitionEnd);

                track.style.transition = 'none';
                track.removeChild(clone);

                if (isNext) {
                    track.appendChild(movingItem);
                    items.push(items.shift());
                } else {
                    track.insertBefore(movingItem, items[0]);
                    items.unshift(items.pop());
                }

                items.forEach(function (item) {
                    item.style.flex = '';
                });

                track.style.transform = '';
                void track.offsetWidth;
                track.style.transition = '';
                viewport.classList.remove('is-sliding');
                state.rotating = false;
                update();
            }

            function onTransitionEnd(event) {
                if (event.target === track && event.propertyName === 'transform') {
                    finishSlide();
                }
            }

            track.addEventListener('transitionend', onTransitionEnd);

            track.style.transition = 'transform ' + SLIDE_DURATION + 'ms ease';
            track.style.transform = isNext
                ? 'translate3d(' + (-step) + 'px, 0, 0)'
                : 'translate3d(0, 0, 0)';

            window.setTimeout(finishSlide, SLIDE_DURATION + 100);
        }

        function goNext() {
            slide('next');
        }

        function goPrev() {
            slide('prev');
        }

        if (nextButton) {
            nextButton.addEventListener('click', goNext);
        }

        if (prevButton) {
            prevButton.addEventListener('click', goPrev);
        }

        var carousel = { update: update, viewport: viewport };
        update();

        return carousel;
    }

    var viewports = document.querySelectorAll('[data-carousel]');
    Array.prototype.forEach.call(viewports, function (viewport) {
        var carousel = initCarousel(viewport);
        if (carousel) {
            carousels.push(carousel);
        }
    });

    var resizeTimer = null;

    function refreshCarousels() {
        carousels.forEach(function (carousel) {
            carousel.update();
        });
    }

    window.addEventListener('resize', function () {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(refreshCarousels, 120);
    });

    window.addEventListener('load', refreshCarousels);

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(refreshCarousels);
    }

    /* ----------------------------------------------------------------------
       Industry and contact cards: radial hover fill from the pointer
       ---------------------------------------------------------------------- */
    var hoverFillCards = document.querySelectorAll('.industry-card, .contact-card');

    /**
     * Position the fill circle at the given viewport coordinates and size
     * it so it always covers the whole card from that point.
     */
    function placeCardFill(card, clientX, clientY) {
        var rect = card.getBoundingClientRect();
        var x = Math.min(Math.max(clientX - rect.left, 0), rect.width);
        var y = Math.min(Math.max(clientY - rect.top, 0), rect.height);
        var radius = Math.max(
            Math.hypot(x, y),
            Math.hypot(rect.width - x, y),
            Math.hypot(x, rect.height - y),
            Math.hypot(rect.width - x, rect.height - y)
        );

        card.style.setProperty('--fill-x', x + 'px');
        card.style.setProperty('--fill-y', y + 'px');
        card.style.setProperty('--fill-size', radius * 2 + 'px');
    }

    Array.prototype.forEach.call(hoverFillCards, function (card) {
        var lastPointer = null;

        card.addEventListener('pointerenter', function (event) {
            if (event.pointerType === 'touch') {
                return;
            }

            lastPointer = { x: event.clientX, y: event.clientY };
            placeCardFill(card, event.clientX, event.clientY);
        });

        card.addEventListener('pointermove', function (event) {
            lastPointer = { x: event.clientX, y: event.clientY };
        });

        card.addEventListener('pointerleave', function (event) {
            var point = event.pointerType === 'touch' ? null : lastPointer;
            lastPointer = null;
            placeCardFill(card, point ? point.x : event.clientX, point ? point.y : event.clientY);
        });
    });
})();

/* --------------------------------------------------------------------------
   Section motion (GSAP + ScrollTrigger)
   -------------------------------------------------------------------------- */
(function () {
    'use strict';

    if (!window.gsap || !window.ScrollTrigger) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    var gsap = window.gsap;
    var ScrollTrigger = window.ScrollTrigger;

    gsap.registerPlugin(ScrollTrigger);
    ScrollTrigger.config({ ignoreMobileResize: true });

    function reveal(targets, trigger, options) {
        var elements = gsap.utils.toArray(targets);
        var triggerEl = typeof trigger === 'string' ? document.querySelector(trigger) : trigger;

        if (!elements.length || !triggerEl) {
            return;
        }

        options = options || {};

        gsap.from(elements, {
            y: options.y !== undefined ? options.y : 26,
            autoAlpha: 0,
            duration: options.duration || 0.8,
            ease: options.ease || 'power3.out',
            stagger: options.stagger || 0.08,
            clearProps: 'transform,opacity,visibility',
            scrollTrigger: {
                trigger: triggerEl,
                start: options.start || 'top 82%',
                once: true
            }
        });
    }

    function wipeIn(targets, trigger, options) {
        var elements = gsap.utils.toArray(targets);
        var triggerEl = typeof trigger === 'string' ? document.querySelector(trigger) : trigger;

        if (!elements.length || !triggerEl) {
            return;
        }

        options = options || {};

        gsap.fromTo(elements, {
            clipPath: 'inset(0% 100% 0% 0%)'
        }, {
            clipPath: 'inset(0% 0% 0% 0%)',
            duration: options.duration || 1.15,
            ease: options.ease || 'power3.inOut',
            stagger: options.stagger || 0.12,
            clearProps: 'clipPath',
            scrollTrigger: {
                trigger: triggerEl,
                start: options.start || 'top 82%',
                once: true
            }
        });
    }

    /* Hero: smooth entrance */
    if (document.querySelector('.hero')) {
        var heroTimeline = gsap.timeline({ defaults: { ease: 'power3.out' } });

        heroTimeline
            .from('.hero__title', {
                y: 34,
                autoAlpha: 0,
                duration: 0.85,
                clearProps: 'transform,opacity,visibility'
            }, 0.05)
            .from('.hero__subtitle', {
                y: 24,
                autoAlpha: 0,
                duration: 0.75,
                clearProps: 'transform,opacity,visibility'
            }, 0.22)
            .from('.hero .btn-scrvb', {
                y: 18,
                autoAlpha: 0,
                duration: 0.65,
                clearProps: 'transform,opacity,visibility'
            }, 0.38);
    }

    /* About: text reveal + left-to-right image wipe */
    if (document.querySelector('.about')) {
        reveal(['.about__kicker', '.about__title', '.about__line'], '.about__intro', {
            y: 24,
            duration: 0.75,
            stagger: 0.08
        });
        reveal('.about__media', '.about__media', {
            y: 32,
            duration: 0.9
        });
        reveal(['.about__heading', '.about__text', '.about__cta'], '.about__right', {
            y: 24,
            duration: 0.8,
            stagger: 0.12
        });

        wipeIn('.about__photo', '.about__media', {
            duration: 1.25,
            ease: 'power3.inOut'
        });
    }

    /* Vision: quote mark and text entrance */
    if (document.querySelector('.vision')) {
        gsap.timeline({
            scrollTrigger: {
                trigger: '.vision__box',
                start: 'top 82%',
                once: true
            }
        })
            .from('.vision__quotes', {
                scale: 0.8,
                rotate: -8,
                autoAlpha: 0,
                duration: 0.8,
                ease: 'back.out(1.6)',
                clearProps: 'transform,opacity,visibility'
            })
            .from('.vision__text', {
                y: 26,
                autoAlpha: 0,
                duration: 0.8,
                ease: 'power3.out',
                clearProps: 'transform,opacity,visibility'
            }, '-=0.5');
    }

    /* Focus: text reveal + left-to-right illustration wipe */
    if (document.querySelector('.focus')) {
        reveal(['.focus__heading', '.focus__line'], '.focus', {
            y: 24,
            duration: 0.75,
            stagger: 0.1,
            start: 'top 65%'
        });
        reveal('.focus__item', '.focus', {
            y: 26,
            duration: 0.7,
            stagger: 0.12,
            start: 'top 65%'
        });

        wipeIn('.focus__illustration', '.focus', {
            duration: 1.25,
            ease: 'power3.inOut',
            start: 'top 65%'
        });

        gsap.fromTo('.focus__illustration img', {
            scale: 1.08
        }, {
            scale: 1,
            duration: 1.4,
            ease: 'power2.out',
            clearProps: 'transform',
            scrollTrigger: {
                trigger: '.focus',
                start: 'top 65%',
                once: true
            }
        });
    }

    /* Industry: heading, text, cards and CTA reveal */
    if (document.querySelector('.industry')) {
        reveal(['.industry__title', '.industry__line'], '.industry__title', {
            y: 24,
            duration: 0.75,
            stagger: 0.1
        });
        reveal('.industry__text', '.industry__text', {
            y: 20,
            duration: 0.7,
            stagger: 0.1
        });
        reveal('.industry-card', '.industry__cards', {
            y: 34,
            duration: 0.75,
            stagger: 0.08
        });
        reveal('.industry__cta', '.industry__cta', {
            y: 18,
            duration: 0.7
        });
    }

    /* Facilities: header reveal + card image wipes */
    if (document.querySelector('.facilities')) {
        reveal(['.facilities__header', '.facilities__cta', '.facilities__controls'], '.facilities__header', {
            y: 24,
            duration: 0.75,
            stagger: 0.1
        });

        reveal('.facility-card', '.facilities__viewport', {
            y: 26,
            duration: 0.75,
            stagger: 0.1,
            start: 'top 85%'
        });

        wipeIn('.facility-card__img', '.facilities__viewport', {
            duration: 1.15,
            ease: 'power3.inOut',
            stagger: 0.12,
            start: 'top 85%'
        });
    }

    /* News: heading/nav reveal + card image wipes */
    if (document.querySelector('.news')) {
        reveal(['.news__heading', '.news__line'], '.news__heading', {
            y: 24,
            duration: 0.75,
            stagger: 0.1
        });

        reveal('.news-card', '.news__viewport', {
            y: 26,
            duration: 0.75,
            stagger: 0.1,
            start: 'top 85%'
        });

        wipeIn('.news-card__img', '.news__viewport', {
            duration: 1.15,
            ease: 'power3.inOut',
            stagger: 0.12,
            start: 'top 85%'
        });

        reveal('.news__nav', '.news__nav', {
            y: 18,
            duration: 0.7
        });
    }

    /* Contact: banner, cards, form wipe and map reveal */
    if (document.querySelector('.contact-banner')) {
        reveal(['.contact-banner__title', '.contact-banner__text'], '.contact-banner__inner', {
            y: 24,
            duration: 0.8,
            stagger: 0.12,
            start: 'top 90%'
        });
        reveal('.contact-banner__art', '.contact-banner__inner', {
            y: 0,
            duration: 1.1,
            start: 'top 90%'
        });

        reveal('.contact-card', '.contact-cards', {
            y: 30,
            duration: 0.75,
            stagger: 0.1,
            start: 'top 85%'
        });

        reveal(['.contact-form__title', '.contact-form__intro'], '.contact-form__card', {
            y: 22,
            duration: 0.75,
            stagger: 0.1,
            start: 'top 78%'
        });

        wipeIn('.contact-form__media', '.contact-form__card', {
            duration: 1.25,
            ease: 'power3.inOut',
            start: 'top 78%'
        });

        reveal('.contact-form__field', '.contact-form__form', {
            y: 18,
            duration: 0.6,
            stagger: 0.08,
            start: 'top 86%'
        });
        reveal('.contact-form__actions', '.contact-form__actions', {
            y: 14,
            duration: 0.55,
            start: 'top 92%'
        });

        reveal('.contact-map__frame', '.contact-map', {
            y: 26,
            duration: 0.85,
            start: 'top 92%'
        });
    }

    /* News & Events detail: article reveal, image wipe and sidebar cards */
    if (document.querySelector('.news-detail')) {
        reveal('.news-detail__media', '.news-detail__media', {
            y: 28,
            duration: 0.85,
            start: 'top 82%'
        });
        wipeIn('.news-detail__media img', '.news-detail__media', {
            duration: 1.15,
            ease: 'power3.inOut',
            start: 'top 82%'
        });
        reveal(['.news-detail__title', '.news-detail__lead'], '.news-detail__main', {
            y: 22,
            duration: 0.75,
            stagger: 0.1,
            start: 'top 85%'
        });
        reveal('.news-detail__paragraph', '.news-detail__paragraph', {
            y: 16,
            duration: 0.65,
            stagger: 0.08,
            start: 'top 90%'
        });
        reveal('.news-detail__highlight', '.news-detail__highlights-list', {
            y: 16,
            duration: 0.6,
            stagger: 0.07,
            start: 'top 88%'
        });
        reveal('.news-detail__info', '.news-detail__info', {
            y: 24,
            duration: 0.75,
            start: 'top 85%'
        });
        reveal('.news-detail__recent', '.news-detail__recent', {
            y: 24,
            duration: 0.75,
            start: 'top 88%'
        });
        reveal('.news-detail__follow', '.news-detail__follow', {
            y: 24,
            duration: 0.75,
            start: 'top 92%'
        });
    }

    /* Faculty: card stagger and portrait wipes */
    if (document.querySelector('.faculty')) {
        reveal('.faculty-card', '.faculty__grid', {
            y: 30,
            duration: 0.75,
            stagger: 0.08,
            start: 'top 85%'
        });

        wipeIn('.faculty-card__img', '.faculty__grid', {
            duration: 1.15,
            ease: 'power3.inOut',
            stagger: 0.1,
            start: 'top 85%'
        });
    }

    /* Leadership profile: portrait wipe, content reveal and CTA */
    if (document.querySelector('.leader')) {
        reveal(['.leader__name', '.leader__role', '.leader__lead'], '.leader__content', {
            y: 22,
            duration: 0.75,
            stagger: 0.08,
            start: 'top 85%'
        });
        reveal(['.leader__quote', '.leader__actions'], '.leader__content', {
            y: 18,
            duration: 0.7,
            stagger: 0.1,
            start: 'top 85%'
        });
        reveal('.leader__portrait', '.leader__portrait', {
            y: 28,
            duration: 0.85,
            start: 'top 85%'
        });
        wipeIn('.leader__img', '.leader__portrait', {
            duration: 1.15,
            ease: 'power3.inOut',
            start: 'top 85%'
        });
    }

    if (document.querySelector('.leader-message')) {
        reveal(['.leader-message__title', '.leader-message__line'], '.leader-message__main', {
            y: 22,
            duration: 0.75,
            stagger: 0.08,
            start: 'top 82%'
        });
        reveal(['.leader-message__text', '.leader-message__sign'], '.leader-message__main', {
            y: 18,
            duration: 0.7,
            stagger: 0.08,
            start: 'top 86%'
        });
    }

    if (document.querySelector('.leader-cta')) {
        reveal('.leader-cta__box', '.leader-cta', {
            y: 24,
            duration: 0.8,
            start: 'top 90%'
        });
    }

    /* Footer: contact, menu and logo reveal */
    if (document.querySelector('.site-footer')) {
        reveal('.footer-logo', '.footer-red', {
            y: 20,
            duration: 0.7,
            start: 'top 92%'
        });
        reveal(['.footer-address', '.footer-map', '.footer-info', '.footer-social'], '.footer-main', {
            y: 20,
            duration: 0.7,
            stagger: 0.08,
            start: 'top 80%'
        });
        reveal('.footer-col', '.footer-main', {
            y: 20,
            duration: 0.7,
            stagger: 0.08,
            start: 'top 80%'
        });
    }

    window.addEventListener('load', function () {
        ScrollTrigger.refresh();
    });

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(function () {
            ScrollTrigger.refresh();
        });
    }
})();
