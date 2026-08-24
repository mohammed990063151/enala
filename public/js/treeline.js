(function () {
    'use strict';

    var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ── Page loader ── */
    var loader = document.querySelector('.tl-loader');
    if (loader) {
        window.addEventListener('load', function () {
            setTimeout(function () {
                loader.classList.add('tl-loader--done');
                document.body.classList.add('tl-ready');
                initAll();
            }, 500);
        });
    } else {
        document.body.classList.add('tl-ready');
        if (document.readyState === 'complete') initAll();
        else window.addEventListener('load', initAll);
    }

    function initAll() {
        if (!prefersReduced) {
            initCursor();
            initParallax();
            initMagnetic();
            initTilt();
            initCarouselDrag();
            initCtaParticles();
            initHeroSplit();
        }
        initScrollProgress();
        initHeader();
        initMobileMenu();
        initScrollReveal();
        initAnimObserver();
        initCounters();
        initHeroSlider();
        initFaq();
        initCarouselNav();
        initBackTop();
        initParticles();
        initFilters();
        initFormTabs();
        initLightbox();
        initActiveNav();
        initRipple();
        initPortfolioReveal();
    }

    /* ── Custom cursor ── */
    function initCursor() {
        if (window.matchMedia('(pointer: coarse)').matches) return;
        var dot = document.createElement('div');
        dot.className = 'fx-cursor';
        var ring = document.createElement('div');
        ring.className = 'fx-cursor-ring';
        document.body.appendChild(dot);
        document.body.appendChild(ring);

        var mx = 0, my = 0, rx = 0, ry = 0;
        document.addEventListener('mousemove', function (e) {
            mx = e.clientX; my = e.clientY;
            dot.style.left = mx + 'px';
            dot.style.top = my + 'px';
            document.body.classList.add('fx-cursor-ready');
        });

        function animateRing() {
            rx += (mx - rx) * 0.12;
            ry += (my - ry) * 0.12;
            ring.style.left = rx + 'px';
            ring.style.top = ry + 'px';
            requestAnimationFrame(animateRing);
        }
        animateRing();

        document.querySelectorAll('a, button, .rb-svc-pillar, .rb-project-card, .rb-portfolio-item, .rb-btn, .tl-filter-btn').forEach(function (el) {
            el.addEventListener('mouseenter', function () { document.body.classList.add('fx-cursor-hover'); });
            el.addEventListener('mouseleave', function () { document.body.classList.remove('fx-cursor-hover'); });
        });
    }

    /* ── Universal scroll reveal (.anim) ── */
    function initAnimObserver() {
        var els = document.querySelectorAll('.anim, .anim-group');
        if (!els.length || !('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });
        els.forEach(function (el) { obs.observe(el); });
    }

    function initScrollReveal() {
        var revealEls = document.querySelectorAll('.tl-reveal, .tl-reveal-left, .tl-reveal-right, .tl-reveal-scale');
        if (!revealEls.length || !('IntersectionObserver' in window)) return;
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('tl-revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach(function (el) { obs.observe(el); });
    }

    function initScrollProgress() {
        var progress = document.querySelector('.tl-scroll-progress');
        if (!progress) return;
        window.addEventListener('scroll', function () {
            var h = document.documentElement;
            progress.style.width = (h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100 + '%';
        }, { passive: true });
    }

    function initHeader() {
        var header = document.querySelector('.tl-header');
        if (!header) return;
        window.addEventListener('scroll', function () {
            header.classList.toggle('scrolled', window.scrollY > 60);
        }, { passive: true });
    }

    function initMobileMenu() {
        var toggle = document.querySelector('.tl-menu-toggle');
        var nav = document.querySelector('.tl-nav');
        if (!toggle || !nav) return;

        var mobileMq = window.matchMedia('(max-width: 992px)');

        function mountNav() {
            if (mobileMq.matches) {
                nav.classList.add('tl-nav-mobile');
                if (nav.parentElement !== document.body) {
                    document.body.appendChild(nav);
                }
            } else {
                nav.classList.remove('tl-nav-mobile', 'open');
                toggle.classList.remove('open');
                document.body.classList.remove('tl-menu-open');
                var inner = document.querySelector('.tl-header-inner');
                var actions = document.querySelector('.tl-header-actions');
                if (inner && actions && nav.parentElement === document.body) {
                    inner.insertBefore(nav, actions);
                }
            }
        }

        mountNav();
        if (mobileMq.addEventListener) {
            mobileMq.addEventListener('change', mountNav);
        } else {
            mobileMq.addListener(mountNav);
        }

        toggle.addEventListener('click', function () {
            toggle.classList.toggle('open');
            nav.classList.toggle('open');
            document.body.classList.toggle('tl-menu-open');
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                toggle.classList.remove('open');
                nav.classList.remove('open');
                document.body.classList.remove('tl-menu-open');
            });
        });
    }

    document.querySelectorAll('.tl-stagger').forEach(function (parent) {
        parent.querySelectorAll('.tl-stagger-item').forEach(function (child, i) {
            child.style.transitionDelay = (i * 0.1) + 's';
        });
    });

    /* ── Counters ── */
    function animateCounter(el) {
        var target = parseInt(el.dataset.count, 10);
        if (isNaN(target)) return;
        var prefix = el.dataset.prefix || '';
        var suffix = el.dataset.suffix || '';
        var start = performance.now();
        function update(now) {
            var p = Math.min((now - start) / 2400, 1);
            var eased = 1 - Math.pow(1 - p, 5);
            el.textContent = prefix + Math.floor(eased * target).toLocaleString('ar-SA') + suffix;
            if (p < 1) requestAnimationFrame(update);
        }
        requestAnimationFrame(update);
    }

    function initCounters() {
        document.querySelectorAll('[data-count]').forEach(function (el) {
            if (!('IntersectionObserver' in window)) { animateCounter(el); return; }
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting && !entry.target.dataset.animated) {
                        entry.target.dataset.animated = 'true';
                        animateCounter(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });
            obs.observe(el);
        });
    }

    /* ── Parallax layers ── */
    function initParallax() {
        if (window.matchMedia('(max-width: 768px)').matches) return;
        var pageHero = document.querySelector('.rb-page-hero .container');
        var trustSection = document.querySelector('.rb-trust-inner');
        var storyImg = document.querySelector('.rb-story-image img');

        window.addEventListener('scroll', function () {
            var sy = window.scrollY;

            document.querySelectorAll('.rb-slide.active .rb-slide-bg-inner').forEach(function (bg) {
                bg.style.transform = 'scale(1.08) translateY(' + (sy * 0.15) + 'px)';
            });

            if (pageHero) {
                var hero = pageHero.closest('.rb-page-hero');
                if (hero) {
                    var rect = hero.getBoundingClientRect();
                    if (rect.bottom > 0) {
                        pageHero.style.transform = 'translateY(' + (sy * 0.08) + 'px)';
                        pageHero.style.opacity = Math.max(0, 1 - sy / 600);
                    }
                }
            }

            if (storyImg) {
                var sRect = storyImg.getBoundingClientRect();
                if (sRect.top < window.innerHeight && sRect.bottom > 0) {
                    var offset = (sRect.top - window.innerHeight / 2) * 0.04;
                    storyImg.style.transform = 'translateY(' + offset + 'px)';
                }
            }
        }, { passive: true });
    }

    /* ── Magnetic buttons ── */
    function initMagnetic() {
        document.querySelectorAll('.rb-btn, .tl-btn-magnetic, .rb-header-cta').forEach(function (btn) {
            btn.classList.add('fx-magnetic');
            btn.addEventListener('mousemove', function (e) {
                var rect = btn.getBoundingClientRect();
                var x = (e.clientX - rect.left - rect.width / 2) * 0.25;
                var y = (e.clientY - rect.top - rect.height / 2) * 0.25;
                btn.style.transform = 'translate(' + x + 'px,' + y + 'px)';
            });
            btn.addEventListener('mouseleave', function () {
                btn.style.transform = '';
            });
        });
    }

    /* ── 3D Tilt ── */
    function initTilt() {
        var targets = document.querySelectorAll('.rb-svc-pillar, .rb-project-card, .tl-card-tilt, .rb-portfolio-item');
        targets.forEach(function (el) {
            el.addEventListener('mousemove', function (e) {
                if (window.matchMedia('(pointer: coarse)').matches) return;
                var rect = el.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                el.classList.add('fx-tilt-active');
                el.style.transform = 'perspective(900px) rotateY(' + (x * 10) + 'deg) rotateX(' + (-y * 10) + 'deg) translateY(-8px)';
            });
            el.addEventListener('mouseleave', function () {
                el.classList.remove('fx-tilt-active');
                el.style.transform = '';
            });
        });
    }

    /* ── Hero text split animation ── */
    function initHeroSplit() {
        document.querySelectorAll('.rb-slide-content h2').forEach(function (h2) {
            if (h2.classList.contains('fx-split')) return;
            var text = h2.textContent.trim();
            h2.textContent = '';
            h2.classList.add('fx-split');
            text.split(' ').forEach(function (word, i) {
                var span = document.createElement('span');
                span.textContent = word + ' ';
                span.style.transitionDelay = (i * 0.06) + 's';
                h2.appendChild(span);
            });
        });
    }

    /* ── Hero slider ── */
    function initHeroSlider() {
        var heroSlider = document.getElementById('rbHeroSlider');
        if (!heroSlider) return;

        heroSlider.querySelectorAll('.rb-slide').forEach(function (slide) {
            if (slide.querySelector('.rb-slide-bg-inner')) return;
            var bg = slide.style.backgroundImage;
            slide.style.backgroundImage = 'none';
            var inner = document.createElement('div');
            inner.className = 'rb-slide-bg-inner';
            inner.style.backgroundImage = bg;
            slide.insertBefore(inner, slide.firstChild);
        });

        // if (!heroSlider.querySelector('.fx-scroll-hint')) {
        //     var hint = document.createElement('div');
        //     hint.className = 'fx-scroll-hint';
        //     hint.textContent = document.documentElement.lang === 'ar' ? 'مرّر' : 'Scroll';
        //     heroSlider.appendChild(hint);
        // }
     ةتمنوو    
        var slides = heroSlider.querySelectorAll('.rb-slide');
        var dots = heroSlider.querySelectorAll('.rb-slider-dots button');
        var current = 0, timer;

        function goTo(idx) {
            var prev = slides[current];
            prev.classList.remove('active');
            var prevVideo = prev.querySelector('video');
            if (prevVideo) { prevVideo.pause(); }
            if (dots[current]) dots[current].classList.remove('active');
            current = (idx + slides.length) % slides.length;
            slides[current].classList.add('active');
            if (dots[current]) dots[current].classList.add('active');
            var nextVideo = slides[current].querySelector('video');
            if (nextVideo) {
                nextVideo.currentTime = 0;
                var playPromise = nextVideo.play();
                if (playPromise && playPromise.catch) playPromise.catch(function () {});
            }
            var h2 = slides[current].querySelector('h2.fx-split');
            if (h2) {
                h2.querySelectorAll('span').forEach(function (s, i) {
                    s.style.transitionDelay = (i * 0.06) + 's';
                });
            }
        }

        function next() { goTo(current + 1); }
        function prev() { goTo(current - 1); }
        function startAuto() { timer = setInterval(next, 5500); }
        function stopAuto() { clearInterval(timer); }

        var prevBtn = heroSlider.querySelector('.rb-slider-prev');
        var nextBtn = heroSlider.querySelector('.rb-slider-next');
        if (prevBtn) prevBtn.addEventListener('click', function () { stopAuto(); prev(); startAuto(); });
        if (nextBtn) nextBtn.addEventListener('click', function () { stopAuto(); next(); startAuto(); });
        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () { stopAuto(); goTo(i); startAuto(); });
        });

        var touchStartX = 0;
        heroSlider.addEventListener('touchstart', function (e) { touchStartX = e.touches[0].clientX; }, { passive: true });
        heroSlider.addEventListener('touchend', function (e) {
            var diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) { stopAuto(); diff > 0 ? next() : prev(); startAuto(); }
        });

        heroSlider.addEventListener('mouseenter', stopAuto);
        heroSlider.addEventListener('mouseleave', startAuto);
        startAuto();
    }

    /* ── Carousel drag ── */
    function initCarouselDrag() {
        document.querySelectorAll('.rb-carousel').forEach(function (carousel) {
            var isDown = false, startX, scrollLeft;
            carousel.addEventListener('mousedown', function (e) {
                isDown = true;
                carousel.classList.add('fx-dragging');
                startX = e.pageX;
                scrollLeft = carousel.scrollLeft;
            });
            carousel.addEventListener('mouseleave', function () { isDown = false; carousel.classList.remove('fx-dragging'); });
            carousel.addEventListener('mouseup', function () { isDown = false; carousel.classList.remove('fx-dragging'); });
            carousel.addEventListener('mousemove', function (e) {
                if (!isDown) return;
                e.preventDefault();
                carousel.scrollLeft = scrollLeft - (e.pageX - startX);
            });
            // دعم السحب باللمس بشكل أوضح
            var touchX = 0, touchScroll = 0;
            carousel.addEventListener('touchstart', function (e) {
                touchX = e.touches[0].pageX;
                touchScroll = carousel.scrollLeft;
            }, { passive: true });
            carousel.addEventListener('touchmove', function (e) {
                var dx = e.touches[0].pageX - touchX;
                carousel.scrollLeft = touchScroll - dx;
            }, { passive: true });
        });
    }

    function initCarouselNav() {
        document.querySelectorAll('.rb-carousel-prev, .rb-carousel-next').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var target = document.getElementById(btn.getAttribute('data-target'));
                if (!target) return;
                var card = target.querySelector('.rb-project-card');
                var gap = parseFloat(getComputedStyle(target).gap) || 24;
                var amount = card ? card.getBoundingClientRect().width + gap : 400;
                var isRtl = document.documentElement.dir === 'rtl' || document.body.classList.contains('rtl');
                var goingNext = btn.classList.contains('rb-carousel-next');
                // في RTL الاتجاه البصري معكوس على scrollLeft في معظم المتصفحات
                var delta = goingNext ? amount : -amount;
                if (isRtl) delta = -delta;
                target.scrollBy({ left: delta, behavior: 'smooth' });
            });
        });
    }

    /* ── FAQ ── */
    function initFaq() {
        document.querySelectorAll('.rb-faq-q').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var item = btn.closest('.rb-faq-item');
                var wasOpen = item.classList.contains('open');
                document.querySelectorAll('.rb-faq-item.open').forEach(function (el) { el.classList.remove('open'); });
                if (!wasOpen) item.classList.add('open');
            });
        });
    }

    /* ── Portfolio reveal ── */
    function initPortfolioReveal() {
        var items = document.querySelectorAll('.rb-portfolio-item');
        if (!items.length || !('IntersectionObserver' in window)) return;
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        items.forEach(function (el, i) {
            el.style.transitionDelay = (i % 6) * 0.08 + 's';
            obs.observe(el);
        });
    }

    /* ── CTA particles ── */
    function initCtaParticles() {
        document.querySelectorAll('.rb-cta-strip').forEach(function (strip) {
            if (strip.querySelector('.fx-cta-bg')) return;
            var bg = document.createElement('div');
            bg.className = 'fx-cta-bg';
            for (var i = 0; i < 12; i++) {
                var dot = document.createElement('span');
                dot.className = 'fx-cta-dot';
                dot.style.left = Math.random() * 100 + '%';
                dot.style.animationDelay = (Math.random() * 8) + 's';
                dot.style.animationDuration = (6 + Math.random() * 6) + 's';
                bg.appendChild(dot);
            }
            strip.style.position = 'relative';
            strip.insertBefore(bg, strip.firstChild);
        });
    }

    /* ── Ripple on click ── */
    function initRipple() {
        document.querySelectorAll('.rb-btn, .tl-btn-primary, .tl-btn-green').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                var rect = btn.getBoundingClientRect();
                btn.style.setProperty('--ripple-x', ((e.clientX - rect.left) / rect.width * 100) + '%');
                btn.style.setProperty('--ripple-y', ((e.clientY - rect.top) / rect.height * 100) + '%');
            });
        });
    }

    function initFilters() {
        var filterBtns = document.querySelectorAll('.tl-filter-btn[data-filter]');
        var citySelect = document.querySelector('#filter-city');
        var serviceSelect = document.querySelector('#filter-service');
        var projectCards = document.querySelectorAll('.tl-project-card');

        function applyFilters() {
            var activeBtn = document.querySelector('.tl-filter-btn.active[data-filter]');
            var category = activeBtn ? activeBtn.dataset.filter : 'all';
            var city = citySelect ? citySelect.value : 'all';
            var service = serviceSelect ? serviceSelect.value : 'all';
            projectCards.forEach(function (card, i) {
                var match = (category === 'all' || card.dataset.category === category)
                    && (city === 'all' || card.dataset.city === city)
                    && (service === 'all' || card.dataset.service === service);
                if (match) {
                    card.dataset.hidden = 'false';
                    card.style.animationDelay = (i * 0.06) + 's';
                    card.classList.add('tl-filter-in');
                    card.classList.remove('is-revealed');
                    setTimeout(function () { card.classList.add('is-revealed'); }, 50);
                } else {
                    card.dataset.hidden = 'true';
                    card.classList.remove('tl-filter-in');
                }
            });
        }

        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                filterBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                applyFilters();
            });
        });
        if (citySelect) citySelect.addEventListener('change', applyFilters);
        if (serviceSelect) serviceSelect.addEventListener('change', applyFilters);
    }

    function initFormTabs() {
        document.querySelectorAll('.tl-form-tab').forEach(function (tab) {
            tab.addEventListener('click', function () {
                var target = tab.dataset.tab;
                document.querySelectorAll('.tl-form-tab').forEach(function (t) { t.classList.remove('active'); });
                document.querySelectorAll('.tl-form-panel').forEach(function (p) { p.classList.remove('active'); });
                tab.classList.add('active');
                var panel = document.querySelector('.tl-form-panel[data-panel="' + target + '"]');
                if (panel) panel.classList.add('active');
            });
        });
        if (window.location.hash === '#quote-form') {
            var quoteTab = document.querySelector('.tl-form-tab[data-tab="quote"]');
            if (quoteTab) quoteTab.click();
        }
    }

    function initLightbox() {
        if (document.querySelector('.tl-lightbox')) return;
        var lightbox = document.createElement('div');
        lightbox.className = 'tl-lightbox';
        lightbox.innerHTML = '<button class="tl-lightbox-close" aria-label="Close">&times;</button><img src="" alt="">';
        document.body.appendChild(lightbox);
        var lbImg = lightbox.querySelector('img');

        document.querySelectorAll('.tl-gallery img, .tl-card-image img, .rb-portfolio-item img, .rb-svc-pillar-bg').forEach(function (img) {
            if (img.closest('.rb-svc-pillar')) return;
            img.style.cursor = 'zoom-in';
            img.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                lbImg.src = img.src || img.style.backgroundImage.replace(/url\(["']?(.+?)["']?\)/, '$1');
                lightbox.classList.add('open');
                document.body.style.overflow = 'hidden';
            });
        });

        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox || e.target.closest('.tl-lightbox-close')) {
                lightbox.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    }

    function initBackTop() {
        var backTop = document.querySelector('.tl-back-top');
        if (!backTop) return;
        window.addEventListener('scroll', function () {
            backTop.classList.toggle('visible', window.scrollY > 400);
        }, { passive: true });
        backTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    function initParticles() {
        document.querySelectorAll('.tl-hero-particles, .rb-hero-slider').forEach(function (hero) {
            if (hero.querySelector('.tl-particle')) return;
            for (var i = 0; i < 24; i++) {
                var p = document.createElement('span');
                p.className = 'tl-particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.animationDelay = (Math.random() * 8) + 's';
                p.style.animationDuration = (5 + Math.random() * 8) + 's';
                p.style.width = p.style.height = (3 + Math.random() * 5) + 'px';
                hero.appendChild(p);
            }
        });
    }

    function initActiveNav() {
        var currentPath = window.location.pathname.replace(/\/$/, '') || '/';
        document.querySelectorAll('.tl-nav a').forEach(function (link) {
            var href = (link.getAttribute('href') || '').replace(/\/$/, '') || '/';
            if (currentPath === href || (href !== '/' && currentPath.startsWith(href))) {
                link.classList.add('active');
            }
        });
    }
})();
