{{-- تعديلات التجاوب + الصور الافتراضية (داخل Blade) --}}
@php $imgFallback = media_fallback('hero'); @endphp
<style>
/* ── Container / logo / filters (fluid) ── */
.container { width: min(1200px, 100% - clamp(24px, 4vw, 40px)); }
.tl-logo img {
    height: clamp(44px, 8vw, 72px);
    width: auto;
    max-width: min(240px, 52vw);
    min-width: 0;
    object-fit: contain;
}
.tl-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    align-items: center;
    margin-bottom: clamp(24px, 4vw, 40px);
}
.tl-filter-btn {
    padding: 10px 18px;
    min-height: 42px;
    font-size: clamp(0.78rem, 1.5vw, 0.9rem);
    touch-action: manipulation;
    white-space: nowrap;
}
.tl-filter-select {
    padding: 10px 18px;
    min-height: 42px;
    font-size: clamp(0.78rem, 1.5vw, 0.9rem);
    min-width: min(160px, 100%);
    max-width: 100%;
}

/* ── Page hero ── */
.rb-page-hero {
    min-height: clamp(280px, 48vh, 520px);
    padding: calc(var(--rb-topbar-h, 0px) + var(--tl-header-h, 96px) + clamp(28px, 4vw, 48px)) 0 clamp(36px, 5vw, 64px);
    background-color: var(--rb-dark, #003310);
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
.rb-page-hero .container {
    width: 100%;
    max-width: min(1200px, 100% - clamp(24px, 4vw, 40px));
}
.rb-page-hero h1 {
    font-size: clamp(1.55rem, 4.2vw, 3.2rem);
    margin-bottom: 12px;
    line-height: 1.25;
    overflow-wrap: anywhere;
    max-width: 18ch;
}
.rb-page-hero p {
    max-width: min(52ch, 100%);
    font-size: clamp(0.88rem, 1.7vw, 1.05rem);
    line-height: 1.75;
    opacity: 0.92;
}
.rb-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px 8px;
    font-size: clamp(0.75rem, 1.5vw, 0.85rem);
    margin-bottom: 12px;
}

@media (max-width: 1200px) {
    :root { --tl-header-h: 84px; }
    .tl-logo img { height: 60px; max-width: 200px; }
}

@media (max-width: 1024px) {
    :root { --tl-header-h: 78px; }
    .rb-portfolio-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
    .rb-page-hero h1 { max-width: 14ch; }
}

@media (max-width: 768px) {
    :root { --tl-header-h: 72px; }
    html, body { overflow-x: clip; max-width: 100%; }
    main { overflow-x: clip; }
    img, video, iframe, .rb-svc-pillar-bg, .rb-page-hero { max-width: 100%; }

    .rb-page-hero {
        margin-top: calc(-1 * var(--tl-header-h));
        min-height: clamp(260px, 42vh, 420px);
        padding: calc(var(--tl-header-h) + 28px) 0 36px;
    }
    .rb-page-hero h1 {
        font-size: clamp(1.35rem, 5.5vw, 1.85rem);
        line-height: 1.35;
        overflow-wrap: anywhere;
    }
    .rb-page-hero p {
        font-size: 0.92rem;
        line-height: 1.7;
        max-width: 100%;
    }

    .rb-portfolio-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .rb-portfolio-item { min-height: 200px; }
    .rb-portfolio-overlay {
        opacity: 1;
        background: linear-gradient(to top, rgba(12,33,24,0.85), transparent 70%);
        padding: 16px;
    }
    .rb-portfolio-item img,
    .rb-story-image img,
    .rb-svc-split-media img,
    .rb-svc-works-img img,
    .rb-svc-tech-item img {
        width: 100%;
        height: auto;
        object-fit: cover;
        display: block;
    }

    .tl-logo img { height: 48px; max-width: min(170px, 46vw); min-width: 0; }
    .tl-filters { gap: 8px; margin-bottom: 24px; }
    .tl-filter-btn, .tl-filter-select { min-height: 42px; }

    .tl-contact-form-wrap,
    .tl-contact-info { width: 100%; max-width: 100%; }
    .tl-contact-grid { gap: 28px; }
    .tl-form-group input,
    .tl-form-group select,
    .tl-form-group textarea {
        font-size: 16px;
        min-height: 44px;
        width: 100%;
    }
    .tl-form-group textarea { min-height: 120px; }
    .tl-map { width: 100%; overflow: hidden; border-radius: 12px; }
    .tl-map iframe { width: 100% !important; max-width: 100%; height: 220px; }
    .tl-project-meta { display: flex; flex-wrap: wrap; gap: 8px 14px; }

    .rb-content-block { padding: 40px 0; }
    .rb-svc-hero { min-height: 32vh; }
    .rb-svc-bullet-en { display: block; font-size: 0.8rem; opacity: 0.75; margin-top: 2px; }
    .tl-footer { padding: 40px 0 28px; }
    .tl-footer-logo { max-width: 140px; height: auto; }
    .tl-social a {
        width: 40px; height: 40px;
        display: inline-flex; align-items: center; justify-content: center;
    }
    .tl-back-top { width: 44px; height: 44px; }
    .container { width: min(1200px, 100% - 32px); }
}

@media (max-width: 480px) {
    :root { --tl-header-h: 68px; }
    .container { width: min(1200px, 100% - 24px); }
    .tl-logo img { height: 44px; max-width: min(150px, 44vw); min-width: 0; }
    .tl-menu-toggle { width: 44px; height: 44px; }

    .rb-page-hero h1 { font-size: clamp(1.35rem, 6.5vw, 1.65rem); max-width: 12ch; }
    .rb-page-hero p { font-size: 0.88rem; max-width: 100%; }
    .rb-portfolio-grid { grid-template-columns: 1fr; gap: 12px; }
    .rb-portfolio-overlay h4 { font-size: 0.95rem; }

    .tl-filters {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        width: 100%;
    }
    .tl-filter-btn {
        font-size: 0.78rem;
        padding: 10px 12px;
        width: 100%;
        text-align: center;
        justify-content: center;
    }
    .tl-filter-select {
        grid-column: 1 / -1;
        width: 100%;
        max-width: 100%;
    }
}

@media (max-width: 360px) {
    .container { width: min(1200px, 100% - 20px); }
    .rb-page-hero { padding: calc(var(--tl-header-h) + 24px) 0 28px; min-height: 34vh; }
    .rb-hero-btns .rb-btn { font-size: 0.68rem; padding: 12px 14px; }
    .tl-logo img { height: 42px; max-width: 130px; }
}

@supports (padding: env(safe-area-inset-bottom)) {
    .tl-footer { padding-bottom: calc(40px + env(safe-area-inset-bottom)); }
    .tl-back-top {
        bottom: calc(20px + env(safe-area-inset-bottom));
        inset-inline-end: calc(16px + env(safe-area-inset-right));
    }
    .tl-nav.open { padding-bottom: calc(40px + env(safe-area-inset-bottom)); }
}

/* صور المشاريع تظهر مباشرة بدون انتظار الأنيميشن/الـ loader */
.rb-portfolio-item,
.rb-portfolio-item.anim,
.rb-portfolio-item.anim-child,
.rb-svc-works-card,
.rb-svc-works-card.anim,
.rb-svc-pillar,
.rb-svc-pillar.anim {
    opacity: 1 !important;
    transform: none !important;
    filter: none !important;
}
.rb-portfolio-item::before,
.rb-svc-works-img::before {
    display: none !important;
}
.rb-portfolio-item img,
.rb-svc-works-img img,
.rb-svc-pillar-bg {
    opacity: 1 !important;
    visibility: visible !important;
}
.rb-portfolio-overlay {
    opacity: 1;
    background: linear-gradient(to top, rgba(12,33,24,0.88) 0%, transparent 65%);
}
</style>

<script>
(function () {
    var DEFAULT_IMG_FALLBACK = @json($imgFallback);

    document.addEventListener('error', function (e) {
        var t = e.target;
        if (!t || t.tagName !== 'IMG' || t.dataset.fallbackApplied === '1') return;
        t.dataset.fallbackApplied = '1';
        var next = t.getAttribute('data-fallback') || DEFAULT_IMG_FALLBACK;
        if (t.getAttribute('src') !== next) t.src = next;
    }, true);

    function applyBrokenFallbacks() {
        document.querySelectorAll('img[data-fallback]').forEach(function (img) {
            if (img.complete && img.naturalWidth === 0 && img.dataset.fallbackApplied !== '1') {
                img.dataset.fallbackApplied = '1';
                img.src = img.getAttribute('data-fallback') || DEFAULT_IMG_FALLBACK;
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', applyBrokenFallbacks);
    } else {
        applyBrokenFallbacks();
    }
    window.addEventListener('load', applyBrokenFallbacks);
})();
</script>
