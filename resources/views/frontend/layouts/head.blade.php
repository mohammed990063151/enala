<meta name="robots" content="noindex, nofollow">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
<link rel="canonical" href="{{ url('/') }}">
<link rel="icon" type="image/png" href="{{ asset($setting->logo ?? 'dashboard_files/img/logos/logo.png') }}">




<style>
    * {
        font-family: 'Cairo', sans-serif !important;
    }
    html, body {
        max-width: 100%;
        overflow-x: clip;
    }
    img, video, iframe {
        max-width: 100%;
    }

    /* ===== Sticky header ===== */
    #header-wrapper.header-top-absolute {
        position: relative;
        z-index: 1000;
    }

    #header-wrapper .enala-main-nav.is-sticky,
    #header-wrapper .enala-sticky-bar.is-sticky {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 9999;
        background: rgba(54, 81, 64, 0.97) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 8px 28px rgba(54, 81, 64, 0.28);
        animation: enalaHeaderIn 0.3s ease;
    }

    #header-wrapper .enala-main-nav.is-sticky .wdt-logo-container img {
        max-height: 48px;
        width: auto;
    }

    #header-wrapper .enala-main-nav.is-sticky .wdt-primary-nav > li > a,
    #header-wrapper .enala-main-nav.is-sticky .wdt-primary-nav > li > a span,
    #header-wrapper .enala-main-nav.is-sticky .lang-toggle {
        color: #fff !important;
    }

    #header-wrapper .enala-main-nav.is-sticky .wdt-button {
        background: #D9EF82 !important;
        color: #161616 !important;
    }

    #header-wrapper .enala-main-nav.is-sticky .menu-trigger span {
        color: #fff !important;
    }

    #header-wrapper .enala-main-nav.is-sticky .menu-trigger i,
    #header-wrapper .enala-main-nav.is-sticky .menu-trigger i:before,
    #header-wrapper .enala-main-nav.is-sticky .menu-trigger i:after {
        background-color: #fff !important;
    }

    #header-wrapper .sticky-header-active.wdt-header-top {
        background: rgba(54, 81, 64, 0.97) !important;
        z-index: 9999 !important;
    }

    @keyframes enalaHeaderIn {
        from { transform: translateY(-100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* ===== Mobile menu redesign ===== */
    @media (max-width: 1024px) {
        .mobile-nav-container .menu-trigger {
            display: inline-flex !important;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 12px;
            background: rgba(54, 81, 64, 0.92);
            border: 1px solid rgba(217, 239, 130, 0.35);
        }
        .mobile-nav-container .menu-trigger span {
            color: #fff !important;
            font-weight: 700;
            font-size: 0.88rem;
        }
        .mobile-nav-container .menu-trigger i,
        .mobile-nav-container .menu-trigger i:before,
        .mobile-nav-container .menu-trigger i:after {
            background-color: #D9EF82 !important;
        }

        .mobile-menu {
            background: #365140 !important;
            max-width: min(300px, 86vw) !important;
            box-shadow: -8px 0 32px rgba(0,0,0,.25) !important;
            padding-top: 8px !important;
            z-index: 100000 !important;
        }
        .rtl .mobile-menu {
            box-shadow: 8px 0 32px rgba(0,0,0,.25) !important;
        }
        .mobile-menu ul li a,
        .mobile-menu ul li a span {
            color: #fff !important;
            font-weight: 700 !important;
            font-size: 1rem !important;
        }
        .mobile-menu ul li:not(.close-nav):not(.go-back) > a {
            display: flex !important;
            align-items: center;
            padding: 15px 20px !important;
            border-bottom: 1px solid rgba(255,255,255,.1) !important;
            background: transparent !important;
        }
        .mobile-menu ul li:not(.close-nav):not(.go-back) > a:hover,
        .mobile-menu ul li:not(.close-nav):not(.go-back) > a:focus {
            background: rgba(217, 239, 130, 0.15) !important;
            color: #D9EF82 !important;
        }
        .mobile-menu ul li.close-nav a:before,
        .mobile-menu ul li.close-nav a:after {
            background: #D9EF82 !important;
        }
        .mobile-nav-container .overlay {
            background: rgba(22, 34, 28, 0.55) !important;
            z-index: 99990 !important;
        }
        .mobile-menu ul.sub-menu,
        .mobile-menu ul.lang-sub {
            background: #2b4234 !important;
        }
        .mobile-menu ul.lang-sub li a {
            justify-content: flex-start !important;
            gap: 10px;
        }

        /* Prevent page push / gray empty panel */
        body.nav-is-visible .wrapper,
        body.nav-is-visible .inner-wrapper {
            transform: none !important;
        }
    }

    /* ===== Footer ===== */
    .enala-footer .enala-footer-ig-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        max-width: 280px;
    }

    .enala-footer .enala-footer-ig-item {
        display: block;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        border-radius: 8px;
        position: relative;
    }

    .enala-footer .enala-footer-ig-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }

    .enala-footer .enala-footer-ig-item:hover img {
        transform: scale(1.08);
    }

    .enala-footer .enala-footer-ig-item::after {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(54, 81, 64, 0.35);
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }

    .enala-footer .enala-footer-ig-item:hover::after {
        opacity: 1;
    }

    .enala-footer .wdt-footer-socials .elementor-icon-list-item a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        transition: background 0.25s ease, color 0.25s ease;
    }

    .enala-footer .wdt-footer-socials .elementor-icon-list-item a:hover {
        background: rgba(255, 255, 255, 0.12);
    }

    .enala-footer .enala-footer-links {
        display: block !important;
    }

    .enala-footer .wdt-accordion-toggle-icon {
        display: none;
    }

    .enala-footer .elementor-element-4c3b952 > .elementor-container {
        align-items: flex-start;
        gap: 24px 16px;
    }

    @media (max-width: 1024px) {
        .enala-footer .enala-footer-ig-grid {
            max-width: 100%;
        }

        .enala-footer .elementor-element-4c3b952 .elementor-col-20 {
            width: 50%;
        }
    }

    @media (max-width: 767px) {
        .enala-footer .elementor-element-4c3b952 .elementor-col-20 {
            width: 100%;
        }

        .enala-footer .enala-footer-ig-grid {
            max-width: 320px;
            margin-inline: auto;
        }
    }
    .fa-brands, .fab {
    font-family: "Font Awesome 6 Brands" !important;
}
.fa-classic, .fa-regular, .fa-solid, .far, .fas {
    font-family: "Font Awesome 6 Free" !important;
}


.menu-lang-dropdown {
    position: relative;
}

.menu-lang-dropdown .lang-sub {
    position: absolute;
    top: 100%;
    left: 0;
    background: white;
    min-width: 150px;
    padding: 10px 0;
    border-radius: 8px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: 0.3s ease;
    z-index: 999;
}

.menu-lang-dropdown:hover .lang-sub {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.menu-lang-dropdown .lang-sub li a {
    padding: 10px 18px;
    display: flex;
    gap: 8px;
    font-size: 14px;
    color: #333;
    transition: 0.2s;
}

.menu-lang-dropdown .lang-sub li a:hover {
    background: #f5f5f5;
    color: #0d6efd;
}

.menu-lang-dropdown > a.lang-toggle {
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
}


</style>

	<style>img:is([sizes="auto" i], [sizes^="auto," i]) { contain-intrinsic-size: 3000px 1500px }</style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	<link rel="dns-prefetch" href="https://fonts.googleapis.com/">
<link rel="alternate" type="application/rss+xml" title="RTL GrassRoot Site « الخلاصة" href="">
<link rel="alternate" type="application/rss+xml" title="RTL GrassRoot Site « خلاصة التعليقات" href="">
<script type="text/javascript">
/* <![CDATA[ */
window._wpemojiSettings = {"baseUrl":"https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/72x72\/","ext":".png","svgUrl":"https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/svg\/","svgExt":".svg","source":{"concatemoji":""}};
/*! This file is auto-generated */
!function(s,n){var o,i,e;function c(e){try{var t={supportTests:e,timestamp:(new Date).valueOf()};sessionStorage.setItem(o,JSON.stringify(t))}catch(e){}}function p(e,t,n){e.clearRect(0,0,e.canvas.width,e.canvas.height),e.fillText(t,0,0);var t=new Uint32Array(e.getImageData(0,0,e.canvas.width,e.canvas.height).data),a=(e.clearRect(0,0,e.canvas.width,e.canvas.height),e.fillText(n,0,0),new Uint32Array(e.getImageData(0,0,e.canvas.width,e.canvas.height).data));return t.every(function(e,t){return e===a[t]})}function u(e,t){e.clearRect(0,0,e.canvas.width,e.canvas.height),e.fillText(t,0,0);for(var n=e.getImageData(16,16,1,1),a=0;a<n.data.length;a++)if(0!==n.data[a])return!1;return!0}function f(e,t,n,a){switch(t){case"flag":return n(e,"\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f","\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f")?!1:!n(e,"\ud83c\udde8\ud83c\uddf6","\ud83c\udde8\u200b\ud83c\uddf6")&&!n(e,"\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f","\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f");case"emoji":return!a(e,"\ud83e\udedf")}return!1}function g(e,t,n,a){var r="undefined"!=typeof WorkerGlobalScope&&self instanceof WorkerGlobalScope?new OffscreenCanvas(300,150):s.createElement("canvas"),o=r.getContext("2d",{willReadFrequently:!0}),i=(o.textBaseline="top",o.font="600 32px Arial",{});return e.forEach(function(e){i[e]=t(o,e,n,a)}),i}function t(e){var t=s.createElement("script");t.src=e,t.defer=!0,s.head.appendChild(t)}"undefined"!=typeof Promise&&(o="wpEmojiSettingsSupports",i=["flag","emoji"],n.supports={everything:!0,everythingExceptFlag:!0},e=new Promise(function(e){s.addEventListener("DOMContentLoaded",e,{once:!0})}),new Promise(function(t){var n=function(){try{var e=JSON.parse(sessionStorage.getItem(o));if("object"==typeof e&&"number"==typeof e.timestamp&&(new Date).valueOf()<e.timestamp+604800&&"object"==typeof e.supportTests)return e.supportTests}catch(e){}return null}();if(!n){if("undefined"!=typeof Worker&&"undefined"!=typeof OffscreenCanvas&&"undefined"!=typeof URL&&URL.createObjectURL&&"undefined"!=typeof Blob)try{var e="postMessage("+g.toString()+"("+[JSON.stringify(i),f.toString(),p.toString(),u.toString()].join(",")+"));",a=new Blob([e],{type:"text/javascript"}),r=new Worker(URL.createObjectURL(a),{name:"wpTestEmojiSupports"});return void(r.onmessage=function(e){c(n=e.data),r.terminate(),t(n)})}catch(e){}c(n=g(i,f,p,u))}t(n)}).then(function(e){for(var t in e)n.supports[t]=e[t],n.supports.everything=n.supports.everything&&n.supports[t],"flag"!==t&&(n.supports.everythingExceptFlag=n.supports.everythingExceptFlag&&n.supports[t]);n.supports.everythingExceptFlag=n.supports.everythingExceptFlag&&!n.supports.flag,n.DOMReady=!1,n.readyCallback=function(){n.DOMReady=!0}}).then(function(){return e}).then(function(){var e;n.supports.everything||(n.readyCallback(),(e=n.source||{}).concatemoji?t(e.concatemoji):e.wpemoji&&e.twemoji&&(t(e.twemoji),t(e.wpemoji)))}))}((window,document),window._wpemojiSettings);
/* ]]> */
</script>
<style id="wp-emoji-styles-inline-css" type="text/css">

	img.wp-smiley, img.emoji {
		display: inline !important;
		border: none !important;
		box-shadow: none !important;
		height: 1em !important;
		width: 1em !important;
		margin: 0 0.07em !important;
		vertical-align: -0.1em !important;
		background: none !important;
		padding: 0 !important;
	}
</style>
<style id="classic-theme-styles-inline-css" type="text/css">
/*! This file is auto-generated */
.wp-block-button__link{color:#fff;background-color:#32373c;border-radius:9999px;box-shadow:none;text-decoration:none;padding:calc(.667em + 2px) calc(1.333em + 2px);font-size:1.125em}.wp-block-file__button{background:#32373c;color:#fff;text-decoration:none}
</style>
<style id="global-styles-inline-css" type="text/css">
:root{--wp--preset--aspect-ratio--square: 1;--wp--preset--aspect-ratio--4-3: 4/3;--wp--preset--aspect-ratio--3-4: 3/4;--wp--preset--aspect-ratio--3-2: 3/2;--wp--preset--aspect-ratio--2-3: 2/3;--wp--preset--aspect-ratio--16-9: 16/9;--wp--preset--aspect-ratio--9-16: 9/16;--wp--preset--color--black: #000000;--wp--preset--color--cyan-bluish-gray: #abb8c3;--wp--preset--color--white: #ffffff;--wp--preset--color--pale-pink: #f78da7;--wp--preset--color--vivid-red: #cf2e2e;--wp--preset--color--luminous-vivid-orange: #ff6900;--wp--preset--color--luminous-vivid-amber: #fcb900;--wp--preset--color--light-green-cyan: #7bdcb5;--wp--preset--color--vivid-green-cyan: #00d084;--wp--preset--color--pale-cyan-blue: #8ed1fc;--wp--preset--color--vivid-cyan-blue: #0693e3;--wp--preset--color--vivid-purple: #9b51e0;--wp--preset--color--primary: #D9EF82;--wp--preset--color--secondary: #161616;--wp--preset--color--tertiary: #365140;--wp--preset--color--quaternary: #F9F9F9;--wp--preset--color--body-bg: #FFFAF6;--wp--preset--color--body-text: #161616;--wp--preset--color--alternate: #161616;--wp--preset--color--transparent: rgba(0,0,0,0);--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg,rgba(6,147,227,1) 0%,rgb(155,81,224) 100%);--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg,rgb(122,220,180) 0%,rgb(0,208,130) 100%);--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg,rgba(252,185,0,1) 0%,rgba(255,105,0,1) 100%);--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg,rgba(255,105,0,1) 0%,rgb(207,46,46) 100%);--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg,rgb(238,238,238) 0%,rgb(169,184,195) 100%);--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg,rgb(74,234,220) 0%,rgb(151,120,209) 20%,rgb(207,42,186) 40%,rgb(238,44,130) 60%,rgb(251,105,98) 80%,rgb(254,248,76) 100%);--wp--preset--gradient--blush-light-purple: linear-gradient(135deg,rgb(255,206,236) 0%,rgb(152,150,240) 100%);--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg,rgb(254,205,165) 0%,rgb(254,45,45) 50%,rgb(107,0,62) 100%);--wp--preset--gradient--luminous-dusk: linear-gradient(135deg,rgb(255,203,112) 0%,rgb(199,81,192) 50%,rgb(65,88,208) 100%);--wp--preset--gradient--pale-ocean: linear-gradient(135deg,rgb(255,245,203) 0%,rgb(182,227,212) 50%,rgb(51,167,181) 100%);--wp--preset--gradient--electric-grass: linear-gradient(135deg,rgb(202,248,128) 0%,rgb(113,206,126) 100%);--wp--preset--gradient--midnight: linear-gradient(135deg,rgb(2,3,129) 0%,rgb(40,116,252) 100%);--wp--preset--font-size--small: 13px;--wp--preset--font-size--medium: 20px;--wp--preset--font-size--large: 36px;--wp--preset--font-size--x-large: 42px;--wp--preset--spacing--20: 0.44rem;--wp--preset--spacing--30: 0.67rem;--wp--preset--spacing--40: 1rem;--wp--preset--spacing--50: 1.5rem;--wp--preset--spacing--60: 2.25rem;--wp--preset--spacing--70: 3.38rem;--wp--preset--spacing--80: 5.06rem;--wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);--wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);--wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);--wp--preset--shadow--outlined: 6px 6px 0px -3px rgba(255, 255, 255, 1), 6px 6px rgba(0, 0, 0, 1);--wp--preset--shadow--crisp: 6px 6px 0px rgba(0, 0, 0, 1);}:where(.is-layout-flex){gap: 0.5em;}:where(.is-layout-grid){gap: 0.5em;}body .is-layout-flex{display: flex;}.is-layout-flex{flex-wrap: wrap;align-items: center;}.is-layout-flex > :is(*, div){margin: 0;}body .is-layout-grid{display: grid;}.is-layout-grid > :is(*, div){margin: 0;}:where(.wp-block-columns.is-layout-flex){gap: 2em;}:where(.wp-block-columns.is-layout-grid){gap: 2em;}:where(.wp-block-post-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-post-template.is-layout-grid){gap: 1.25em;}.has-black-color{color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-color{color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-color{color: var(--wp--preset--color--white) !important;}.has-pale-pink-color{color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-color{color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-color{color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-color{color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-color{color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-color{color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-color{color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-color{color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-color{color: var(--wp--preset--color--vivid-purple) !important;}.has-black-background-color{background-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-background-color{background-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-background-color{background-color: var(--wp--preset--color--white) !important;}.has-pale-pink-background-color{background-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-background-color{background-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-background-color{background-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-background-color{background-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-background-color{background-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-background-color{background-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-background-color{background-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-background-color{background-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-background-color{background-color: var(--wp--preset--color--vivid-purple) !important;}.has-black-border-color{border-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-border-color{border-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-border-color{border-color: var(--wp--preset--color--white) !important;}.has-pale-pink-border-color{border-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-border-color{border-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-border-color{border-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-border-color{border-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-border-color{border-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-border-color{border-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-border-color{border-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-border-color{border-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-border-color{border-color: var(--wp--preset--color--vivid-purple) !important;}.has-vivid-cyan-blue-to-vivid-purple-gradient-background{background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;}.has-light-green-cyan-to-vivid-green-cyan-gradient-background{background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;}.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;}.has-luminous-vivid-orange-to-vivid-red-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;}.has-very-light-gray-to-cyan-bluish-gray-gradient-background{background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;}.has-cool-to-warm-spectrum-gradient-background{background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;}.has-blush-light-purple-gradient-background{background: var(--wp--preset--gradient--blush-light-purple) !important;}.has-blush-bordeaux-gradient-background{background: var(--wp--preset--gradient--blush-bordeaux) !important;}.has-luminous-dusk-gradient-background{background: var(--wp--preset--gradient--luminous-dusk) !important;}.has-pale-ocean-gradient-background{background: var(--wp--preset--gradient--pale-ocean) !important;}.has-electric-grass-gradient-background{background: var(--wp--preset--gradient--electric-grass) !important;}.has-midnight-gradient-background{background: var(--wp--preset--gradient--midnight) !important;}.has-small-font-size{font-size: var(--wp--preset--font-size--small) !important;}.has-medium-font-size{font-size: var(--wp--preset--font-size--medium) !important;}.has-large-font-size{font-size: var(--wp--preset--font-size--large) !important;}.has-x-large-font-size{font-size: var(--wp--preset--font-size--x-large) !important;}
:where(.wp-block-post-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-post-template.is-layout-grid){gap: 1.25em;}
:where(.wp-block-columns.is-layout-flex){gap: 2em;}:where(.wp-block-columns.is-layout-grid){gap: 2em;}
:root :where(.wp-block-pullquote){font-size: 1.5em;line-height: 1.6;}
</style>
</style>

<link rel="stylesheet" id="contact-form-7-css" href="{{ asset('assets/css/styles.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="contact-form-7-rtl-css" href="{{ asset('assets/css/styles-rtl.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-plus-elementor-css" href="{{ asset('assets/css/elementor.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-plus-common-css" href="{{ asset('assets/css/common.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-pro-widget-css" href="{{ asset('assets/css/widget.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-elementor-addon-core-css" href="{{ asset('assets/css/core.css') }}" type="text/css" media="all">
<style id="wdt-elementor-addon-core-inline-css" type="text/css">

:root {
--wdt-elementor-color-primary: #161616;
--wdt-elementor-color-primary-rgb: 22,22,22;
--wdt-elementor-color-secondary: #D9EF82;
--wdt-elementor-color-secondary-rgb: 217,239,130;
--wdt-elementor-color-text: #161616;
--wdt-elementor-color-text-rgb: 22,22,22;
--wdt-elementor-color-accent: #D9EF82;
--wdt-elementor-color-accent-rgb: 217,239,130;
--wdt-elementor-color-custom-1: #161616;
--wdt-elementor-color-custom-1-rgb: 22,22,22;
--wdt-elementor-color-custom-2: #365140;
--wdt-elementor-color-custom-2-rgb: 54,81,64;
--wdt-elementor-color-custom-3: #E6E6E6;
--wdt-elementor-color-custom-3-rgb: 230,230,230;
--wdt-elementor-color-custom-4: #FFFFFF;
--wdt-elementor-color-custom-4-rgb: 255,255,255;
--wdt-elementor-typo-primary-font-family: Fraunces;
--wdt-elementor-typo-primary-font-weight: 600;
--wdt-elementor-typo-secondary-font-family: Fraunces;
--wdt-elementor-typo-secondary-font-weight: 600;
--wdt-elementor-typo-text-font-family: Plus Jakarta Sans;
--wdt-elementor-typo-text-font-weight: 400;
--wdt-elementor-typo-accent-font-family: Fraunces;
--wdt-elementor-typo-accent-font-weight: 500;
}

.social-icons i {
  font-size: 20px;
  color: rgb(228, 234, 228); /* أخضر غامق */
  transition: 0.3s;
}

.social-icons i:hover {
  color: #e2ebde; /* أخضر فاتح */
  transform: scale(1.2);
}

.social-icons li {
  margin: 0 8px;
}

</style>
<link rel="stylesheet" id="woocommerce-layout-rtl-css" href="{{ asset('assets/css/woocommerce-layout-rtl.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="woocommerce-smallscreen-rtl-css" href="{{ asset('assets/css/woocommerce-smallscreen-rtl.css') }}" type="text/css" media="only screen and (max-width: 768px)">
<link rel="stylesheet" id="woocommerce-general-rtl-css" href="{{ asset('assets/css/woocommerce-rtl.css') }}" type="text/css" media="all">
<style id="woocommerce-inline-inline-css" type="text/css">
.woocommerce form .form-row .required { visibility: visible; }
</style>
<link rel="stylesheet" id="brands-styles-css" href="{{ asset('assets/css/brands.css') }}" type="text/css" media="all">
{{-- <link rel="preload" as="font" type="font/woff2" crossorigin="anonymous" id="tinvwl-webfont-font-css" href="" media="all"> --}}
<link rel="stylesheet" id="tinvwl-webfont-rtl-css" href="{{ asset('assets/css/webfont-rtl.min.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="tinvwl-rtl-css" href="{{ asset('assets/css/public-rtl.min.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="swiper-css" href="{{ asset('assets/css/swiper.min.css') }}" type="text/css" media="all">
{{-- <link rel="stylesheet" id="fontawesome-css" href="{{ asset('assets/all.min.css" type="text/css" media="all"> --}}
<link rel="stylesheet" id="material-icon-css" href="{{ asset('assets/css/material-design-iconic-font.min.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-base-css" href="{{ asset('assets/css/base.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-common-css" href="{{ asset('assets/css/common(1).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-modules-listing-css" href="{{ asset('assets/css/modules-listing.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-modules-default-css" href="{{ asset('assets/css/modules-default.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-rtl-css" href="{{ asset('assets/css/rtl.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-social-share-frontend-css" href="{{ asset('assets/css/social-share-frontend.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="chosen-css" href="{{ asset('assets/css/chosen.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-fields-css" href="{{ asset('assets/css/fields.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-search-frontend-css" href="{{ asset('assets/css/search-frontend.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-media-images-frontend-css" href="{{ asset('assets/css/media-images-frontend.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-media-attachments-frontend-css" href="{{ asset('assets/css/media-attachments-frontend.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-modules-singlepage-css" href="{{ asset('assets/css/modules-singlepage.css') }}" type="text/css"
="text/css" media="all">
<link rel="stylesheet" id="wdt-comments-frontend-css" href="{{ asset('assets/css/comments-frontend.css') }}" type="
text/css" media="all">
<link rel="stylesheet" id="wdt-business-hours-frontend-css" href="{{ asset('assets/css/business-hours-frontend.css') }}" type="text/css" media="all">
<link rel="stylesheet" href="{{ asset('assets/css/dialog.min.css')}}"><link rel="stylesheet" id="elementor-frontend-css" href="{{ asset('assets/css/custom-frontend-rtl.min.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="elementor-post-8-css" href="{{ asset('assets/css/post-8.css') }}"type="text/css" media="all">
{{-- <link rel="stylesheet" id="font-awesome-5-all-css" href="{{ asset('assets/all(1).min.css" type="text/css" media="all"> --}}
<link rel="stylesheet" id="font-awesome-4-shim-css" href="{{ asset('assets/css/v4-shims.min.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="widget-divider-css" href="{{ asset('assets/css/widget-divider-rtl.min.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="e-animation-fadeInLeft-css" href="{{ asset('assets/css/fadeInLeft.min.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="e-animation-fadeIn-css" href="{{ asset('assets/css/fadeIn.min.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="widget-spacer-css" href="{{ asset('assets/css/widget-spacer-rtl.min.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="widget-image-css" href="{{ asset('assets/css/widget-image-rtl.min.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="e-animation-fadeInRight-css" href="{{ asset('assets/css/fadeInRight.min.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="e-animation-fadeInUp-css" href="{{ asset('assets/css/fadeInUp.min.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="magnific-popup-css" href="{{ asset('assets/css/jquery.magnific-popup.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="wdt-blogcarousel-css" href="{{ asset('assets/css/blogcarousel.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="elementor-post-15720-css" href="{{ asset('assets/css/post-15720.css') }}
" type="text/css" media="all">
<style id="wdt-skin-inline-css" type="text/css">
.wdt-dashbord-container .wdt-dashbord-section-holder .wdt-dashbord-section-title,	.wdt-dashbord-section-holder-content .ui-sortable .wdt-social-item-section div[class*="section-options"] span:hover, .wdt-listings-item-wrapper .wdt-listings-item-bottom-section-content .wdt-listings-item-title a:hover, .wdt-add-listing .wdt-dashbord-section-holder-content .wdt-dashboard-option-item div[class*="wdt-dashboard-option-item"] input[type="checkbox"]:checked ~ label:before, .wdt-my-ads-container .wdt-dashbord-section-holder-content .wdt-dashbord-ads-addnew-wrapper .wdt-dashbord-ad-details input[type="checkbox"]:checked ~ label:before, .wdt-dashboard-addincharge-form .wdt-dashbord-section-holder-content .wdt-dashboard-option-item input[type="checkbox"]:checked ~ label:before, .wdt-dashbord-reviews-listing-wrapper .wdt-dashbord-reviews-listing .wdt-ratings-holder span, .wdt-listings-item-wrapper.type1 .wdt-listings-item-bottom-section-content .custom-button-style.wdt-listing-view-details, .wdt-listings-item-wrapper.type2 .wdt-listings-item-bottom-section-content > div.wdt-listings-item-bottom-pricing-holder .custom-button-style, .wdt-packages-item-wrapper .wdt-item-pricing-details ins, .wdt-packages-item-wrapper.type1 .wdt-packagelist-view-details-button span, .wdt-packages-item-wrapper.type1 .wdt-item-status-details .wdt-proceed-button .custom-button-style span, .wdt-packages-item-wrapper.type2 .wdt-packagelist-view-details .custom-button-style span, .wdt-packages-item-wrapper.type2 .wdt-packagelist-view-details .custom-button-style:hover, .wdt-packages-item-wrapper.type2 .wdt-item-status-details .custom-button-style, .wdt-packages-item-wrapper.type2 .wdt-item-status-details .added_to_cart, .wdt-packages-item-wrapper.type3 .wdt-item-status-details .custom-button-style, .wdt-packages-item-wrapper.type3 .wdt-item-status-details .added_to_cart, .wdt-packages-item-wrapper.type3 .wdt-packagelist-view-details .custom-button-style, ul.wdt-dashboard-menus li a, .wdt-packages-item-wrapper.type3 .wdt-item-status-details .wdt-purchased, .wdt-listings-item-wrapper.type3 .wdt-listings-item-bottom-section a.custom-button-style, .wdt-listings-item-wrapper.type4 .wdt-listings-item-bottom-section>div.wdt-listings-item-bottom-pricing-holder .custom-button-style:before, .wdt-listings-item-wrapper.type5 .wdt-listings-item-bottom-section a.custom-button-style, .wdt-listings-item-wrapper.type4 .wdt-listings-item-top-section .wdt-listings-item-top-section-content > div.wdt-listings-utils-item-holder .wdt-listings-utils-item > *, .wdt-listing-taxonomy-item .wdt-listing-taxonomy-meta-data h3 a, wdt-sf-fields-holder input[type="checkbox"].wdt-sf-field:checked ~ label:before, .wdt-sf-location-field-holder .wdt-sf-location-field-inner-holder .wdt-detect-location, .wdt-sf-fields-holder input[type="checkbox"].wdt-sf-field:checked ~ label::before, .wdt-sf-fields-holder .ui-widget.ui-widget-content .wdt-sf-radius-slider-handle, .wdt-sf-features-field-holder > div > div[class*="-handle"], .wdt-custom-login, .wdt-custom-login li a, .wdt-swiper-arrow-pagination a:hover, .wdt-sf-others-field-holder div.wdt-sf-others-list, .wdt-marker-addition-info.wdt-marker-addition-info-totalviews, .wdt-marker-addition-info.wdt-marker-addition-info-averageratings, .wdt-marker-addition-info.wdt-marker-addition-info-startdate, .wdt-marker-addition-info.wdt-marker-addition-info-distance, .wdt-listing-taxonomy-item.type2 .wdt-listing-taxonomy-icon-image > span, .wdt-listing-taxonomy-item .wdt-listing-taxonomy-starting-price-html ins > span, .wdt-listings-item-wrapper:hover .wdt-listings-item-top-section .wdt-listings-item-ad-section, .wdt-listings-item-wrapper:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container, .wdt-listings-item-wrapper.type2 .wdt-listings-item-top-section .wdt-listings-featured-item-container a:after, .wdt-listings-item-wrapper.type2:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container:before, .wdt-listings-item-wrapper.type7 .wdt-listings-item-top-section .wdt-listings-item-ad-section, .wdt-listings-item-wrapper.type7 .wdt-listings-item-top-section .wdt-listings-featured-item-container, .wdt-listings-item-wrapper.type5 .wdt-listings-item-top-section .wdt-listings-featured-item-container:before, .wdt-listings-item-wrapper.type5:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container:after, .wdt-listings-item-wrapper.type3 .wdt-listings-item-top-section div.wdt-listings-item-ad-section, .wdt-listings-item-wrapper.type3 .wdt-listings-item-top-section div.wdt-listings-featured-item-container a, .wdt-listings-item-wrapper.type3:hover .wdt-listings-item-top-section div.wdt-listings-item-ad-section:before, .wdt-listings-item-wrapper.type1:not(.has-post-thumbnail) .wdt-listings-item-top-section .wdt-listings-item-top-section-content .wdt-listings-utils-item-holder > div a, .wdt-listings-item-wrapper.type1:not(.has-post-thumbnail) .wdt-listings-item-top-section .wdt-listings-item-top-section-content .wdt-listings-utils-item-holder > div div, .wdt-dashbord-section-holder-content ul.wdt-dashbord-inbox-listing-messages-wrapper li:hover, .wdt-dashbord-section-holder-content ul.wdt-dashbord-inbox-listing-messages-wrapper li.active, .wdt-listings-comment-list-holder .commentlist li.comment .comment-body .reply a.comment-reply-link, .wdt-listings-countdown-timer-container.type2 .wdt-listings-countdown-timer-holder .wdt-listings-countdown-timer-notice span, .wdt-listings-item-wrapper ul.wdt-listings-contactdetails-list li span, .single-wdt_packages .wdt-item-pricing-details ins, .single-wdt_packages .wdt-item-pricing-details span.amount, .single-wdt_packages .wdt-packagelist-features li:before, .wdt-listings-item-wrapper.type2:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container a:before, .wdt-listings-item-wrapper.type5:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container a:after, .wdt-listings-item-wrapper.type8:hover .wdt-listings-item-top-section div.wdt-listings-featured-item-container a, .wdt-listing-taxonomy-item.type6 .wdt-category-total-items a:hover, .wdt-comment-form-fields-holder input#wdt_media+label:before, .wdt-listings-item-wrapper.type5 .wdt-listings-item-top-section .wdt-listings-featured-item-container a, .wdt-swiper-arrow-pagination a:before, .wdt-packages-item-wrapper .wdt-packagelist-details > h5 a,  .wdt-listings-item-wrapper.type7 .wdt-listings-item-bottom-section .wdt-listings-item-title a, .wdt-user-list-item .wdt-user-item-meta-data h4 a, .wdt-user-list-item.type1 .wdt-user-sociallinks-list li a, .wdt-user-list-item.type2 .wdt-user-contactdetails-list li a, .wdt-user-list-item.type3 .wdt-user-contactdetails-list li span, .wdt-user-list-item.type2 .wdt-user-contactdetails-list li span, .wdt-listings-item-wrapper.type3 .wdt-listings-taxonomy-container li a, .wdt-listings-taxonomy-container.type3 li a, .wdt-listings-item-wrapper .wdt-listings-excerpt span, .wdt-listings-item-wrapper.type7 .wdt-listings-item-bottom-section-content .wdt-listings-item-bottom-left-content div[class*="wdt-listings-"] label[class*="wdt-listings-"], .wdt-comment-form-fields-holder input#wdt_media + label, p.tpl-forget-pwd a, .wdt-listings-item-wrapper.type5 .wdt-listings-item-bottom-section-content > div .wdt-listings-utils-item-holder a, .wdt-dashbord-recent-activites-holder .wdt-dashbord-recent-activites-content p a, .wdt-dashbord-recent-activites-holder .wdt-dashbord-recent-activites-content p strong, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-details h5 a, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-dashboard-owner a, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-details .wdt-mylisting-options-container > a[data-tooltip]:after, .wdt-dashbord-inbox-listing-conversation-wrapper ul.wdt-dashbord-inbox-conversation-list li>span:before, .wdt-listings-dates-container [class*="date-container"] > :not(:last-child), .wdt-listings-dates-container [class*="date-container"] > div:not(:last-child) > :not(:last-child), .wdt-listings-post-dates-container.type1 .wdt-listings-post-date-container span, .wdt-listings-dates-container.type2 [class*="date-container"] > span, p.login-remember input[type="checkbox"]:checked~label:before, .wdt-login-title h2, .wdt-claim-form-container .wdt-claimform-secure-note > span { color:#1e306e}.wdt-pagination.wdt-ajax-pagination ul.page-numbers li span, .wdt-pagination.wdt-ajax-pagination ul.page-numbers li a:hover, .wdt-pagination.wdt-ajax-pagination .prev-post a:hover, .wdt-pagination.wdt-ajax-pagination .next-post a:hover { color:#1e306e}.wdt-pagination.wdt-ajax-pagination .prev-post a, .wdt-pagination.wdt-ajax-pagination .next-post a, .wdt-pagination.wdt-ajax-pagination ul.page-numbers li span, .wdt-pagination.wdt-ajax-pagination ul.page-numbers li a { border-color:#1e306e}.wdt-dashbord-container .woocommerce-orders-table th, .wdt-pagination.wdt-ajax-pagination .prev-post a, .wdt-pagination.wdt-ajax-pagination .next-post a, .wdt-pagination.wdt-ajax-pagination ul.page-numbers li a { background-color:#1e306e}.wdt-packages-item-wrapper .wdt-packagelist-features li:before, .wdt-listings-average-rating-container .wdt-listings-average-rating-holder span, .wdt-listings-average-rating-container .wdt-listings-average-rating-overall, .wdt-listings-featured-item-container.type1 > span, .wdt-listings-dates-container.type2 .wdt-listings-post-date-container span, .wdt-listings-nearby-places-container .wdt-listings-nearby-places-item .wdt-listings-nearby-places-content .wdt-listings-nearby-places-title, .wdt-listings-nearby-places-container .wdt-listings-nearby-places-item .wdt-listings-nearby-places-content .wdt-listings-nearby-places-ratings:before, .wdt-listings-nearby-places-container .wdt-listings-nearby-places-item .wdt-listings-nearby-places-content .wdt-listings-nearby-places-distance:before, .wdt-listings-nearby-places-container .wdt-listings-nearby-places-item .wdt-listings-nearby-places-content .wdt-listings-nearby-places-address:before, .wdt-listings-contactdetails-container.type2 .wdt-listings-contactdetails-list > li span, .wdt-announcement-listing-holder.booknow span, .wdt-announcement-listing-holder.booknow a:hover, .wdt-announcement-listing-holder.contactus:hover h2, .wdt-announcement-listing-holder.contactus:hover p, .wdt-claim-form-container .wdt-claim-form .wdt-claim-form-title, .wdt-listings-dates-container.type4 [class*="date-container"] span, .wdt-listings-countdown-timer-container.type2 .wdt-countdown-wrapper .wdt-countdown-icon-wrapper, .wdt-listings-countdown-timer-container.type2 .wdt-listings-countdown-timer-holder .wdt-listings-countdown-timer-holder .wdt-listings-countdown-timer-notice span,[class*="wdt-listings-utils-"] .wdt-listings-price-container .wdt-listings-price-item ins, .wdt-yelp-places-container .wdt-yelp-places-item .wdt-yelp-places-content .wdt-yelp-places-title, .wdt-yelp-places-container .wdt-yelp-places-item .wdt-yelp-places-content .wdt-yelp-places-ratings:before, .wdt-yelp-places-container .wdt-yelp-places-item .wdt-yelp-places-content .wdt-yelp-places-distance:before, .wdt-yelp-places-container .wdt-yelp-places-item .wdt-yelp-places-content .wdt-yelp-places-address:before, div[class*="-output-data-container"] .wdt-ajax-load-image .wdt-loader-inner, .wdt-sf-fields-holder input[type="text"] ~ span:not(.wdt-detect-location), .wdt-listings-contactform input ~ span, .wdt-listings-contactform textarea ~ span,.wdt-comment-form-fields-holder p input[type="text"]~span, .wdt-comment-form-fields-holder p input[type="email"]~span, .wdt-comment-form-fields-holder p textarea~span, .wdt-listings-item-wrapper:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container a, form.lidd_mc_form .lidd_mc_input input[type="text"]~span:not(#lidd_mc_total_amount-error):before, form.lidd_mc_form .lidd_mc_input input[type="text"]~span:not(#lidd_mc_total_amount-error):after, .wdt-user-list-item.type3 .wdt-user-sociallinks-list li a, .wdt-user-list-item.type3 .wdt-user-contactdetails-list li a, .wdt-listings-contactdetails-container.type2 .wdt-listings-contactdetails-list > li a, .wdt-listings-item-wrapper.type7 .wdt-listings-item-bottom-section-content .wdt-listings-item-bottom-right-content .wdt-listings-utils-item-holder a, .wdt-listings-features-box-container.type3 .wdt-listings-features-box-item .wdt-listings-features-box-item-icon, .wdt-announcement-listing-holder.announcement, [class*="wdt-listings-utils-"] .wdt-listings-taxonomy-container .wdt-listings-taxonomy-list li a:hover span[class*="wdt"], .wdt-listings-item-wrapper.type6 .wdt-listings-item-bottom-section .wdt-listings-utils-item-holder a.wdt-listings-utils-favourite-item, .wdt-listings-attachment-holder.type1 .wdt-listings-attachment-box-item span, #loginform .wdt-login-field-item input~span, .wdt-listings-claim-form>.wdt-listings-claim-form-item input~span, .wdt-listings-claim-form>.wdt-listings-claim-form-item textarea~span, .wdt-listings-comment-list-holder .comment-body .comment-meta .comment-author b.fn, .wdt-listings-claim-form>.wdt-listings-claim-form-item input#wdt-claimform-verification-file+label, .wdt-listings-social-share-container .wdt-listings-social-share-list li a:hover, .wdt-listings-social-share-container .wdt-listings-social-share-list li a:hover, .wdt-user-list-item.type3 .wdt-user-item-meta-data .wdt-listings-social-share-container .wdt-listings-social-share-list li a:hover { color:#1e306e}ul.wdt-dashboard-menus li a span, .wdt-dashboard-user-package-details .wdt-dashboard-package-detail span.wdt-dashboard-package-detail-value, .wdt-dashboard-user-package-details .wdt-dashboard-package-detail span.wdt-dashboard-package-detail-title, .wdt-dashbord-container .wdt-dashbord-section-holder .wdt-dashbord-statistics-counter-label, .custom-button-style, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-details .wdt-mylisting-options-container > a, .wdt-dashbord-section-holder-content ul.wdt-dashbord-reviews-listing-options-wrapper li:hover, .wdt-dashbord-section-holder-content ul.wdt-dashbord-reviews-listing-options-wrapper li.wdt-active, .wdt-dashboard-container .woocommerce-button.view, .wdt-listings-item-wrapper.type1:hover .wdt-listings-item-bottom-section-content .custom-button-style.wdt-listing-view-details:hover, .wdt-listings-item-wrapper.type2 .wdt-listings-item-bottom-section-content > div.wdt-listings-item-bottom-pricing-holder .custom-button-style:hover,	.wdt-dashbord-container .wdt-packages-container .wdt-packages-item-wrapper .wdt-packagelist-details .wdt-item-status-details .wdt-proceed-button a.custom-button-style, .wdt-packages-item-wrapper.type1 .wdt-packagelist-view-details-button:hover, .wdt-packages-item-wrapper.type1 .wdt-item-status-details .wdt-proceed-button .custom-button-style:hover,  .wdt-packages-item-wrapper.type1 .wdt-item-status-details .wdt-proceed-button .added_to_cart:hover, .wdt-packages-item-wrapper.type2 .wdt-item-status-details .custom-button-style:hover, .wdt-packages-item-wrapper.type2 .wdt-item-status-details .added_to_cart:hover, .wdt-packages-item-wrapper.type3 .wdt-item-status-details .custom-button-style:hover, .wdt-packages-item-wrapper.type3 .wdt-item-status-details .added_to_cart:hover, .wdt-packages-item-wrapper.type3 .wdt-packagelist-view-details .custom-button-style:hover, .wdt-packages-item-wrapper.type3 .wdt-item-status-details .wdt-purchased:hover, .wdt-listings-item-wrapper.type3 .wdt-listings-item-bottom-section a.custom-button-style:hover, .wdt-listings-item-wrapper.type4 .wdt-listings-item-bottom-section>div.wdt-listings-item-bottom-pricing-holder .custom-button-style:hover, .wdt-sf-orderby-field-holder ul.wdt-sf-orderby-list li a:hover, .wdt-sf-orderby-field-holder ul.wdt-sf-orderby-list li a.active, .wdt-sf-fields-holder .ui-widget-content .ui-state-default.ui-state-active, .wdt-sf-fields-holder.wdt-sf-features-field-holder .ui-widget.ui-widget-content, div[class*="-output-data-container"] .wdt-swiper-pagination-holder .wdt-swiper-bullet-pagination.swiper-pagination-bullets .swiper-pagination-bullet:hover, div[class*="-output-data-container"] .wdt-swiper-pagination-holder .wdt-swiper-bullet-pagination.swiper-pagination-bullets .swiper-pagination-bullet.swiper-pagination-bullet-active, .wdt-sf-others-field-holder div.wdt-sf-others-list:hover, .wdt-dashbord-ads-addnew-wrapper ul.wdt-addtocart-purhcase-preview-wrapper li:not(.duration):not(.total-amount) span.active, .wdt-marker-container, .wdt-marker-addition-info.wdt-marker-addition-info-categoryimage .wdt-marker-addition-info-categoryimage-inner, table.wdt-my-incharges-table thead tr th, .wdt-dashbord-load-buyer-listings-content table thead tr th, table.wdt-custom-table > tbody:first-child > tr > th, .wdt-dashbord-ads-listing table.wdt-custom-table tbody tr td:last-child a:hover, .wdt-listings-item-wrapper .wdt-listings-item-top-section .wdt-listings-featured-item-container a, .wdt-listings-item-wrapper .wdt-listings-item-top-section .wdt-listings-item-ad-section, .wdt-listings-item-wrapper.type3 .wdt-listings-item-top-section div.wdt-listings-item-ad-section:before, .wdt-listings-item-wrapper.type3 .wdt-listings-item-top-section div.wdt-listings-featured-item-container a:before, .wdt-listings-item-wrapper.type8 .wdt-listings-item-top-section .wdt-listings-featured-item-container a, .wdt-listings-item-wrapper.type7 .wdt-listings-item-top-section .wdt-listings-item-ad-section span:before, table.wdt-user-claimed-posts-table thead tr th, .wdt-dashbord-load-favourite-listings-content table th, .wdt-dashbord-inbox-listing-conversation-wrapper ul.wdt-dashbord-inbox-conversation-list li a.wdt-dashbord-inbox-conversation-reply-loader, .wdt-dashbord-inbox-listing-conversation-wrapper ul.wdt-dashbord-inbox-conversation-list li .wdt-dashbord-inbox-conversation-reply-wrapper .wdt-inbox-conversation-reply-submit, .wdt-dashbord-ads-addnew-wrapper ul.wdt-addtocart-purhcase-preview-wrapper li.duration span, .wdt-dashbord-ads-addnew-wrapper ul.wdt-addtocart-purhcase-preview-wrapper li.total-amount span, .wdt-listings-contactform a.wdt-contactform-submit-button, .wdt-listings-floorplan-top-section .wdt-listings-floorplan-expand-bottom-section, .wdt-listings-author-container[class*=swiper-container-] .wdt-listings-swiper-pagination-holder.type1 .wdt-swiper-bullet-pagination .swiper-pagination-bullet-active, .wdt-listings-item-wrapper.type2 .wdt-listings-item-top-section div.wdt-listings-item-ad-section:after, .wdt-listings-item-wrapper.type2 .wdt-listings-item-top-section div.wdt-listings-item-ad-section:before, .wdt-listings-item-wrapper.type3.wdt-list:hover .wdt-listings-item-top-section div.wdt-listings-item-ad-section:after, .wdt-listings-item-wrapper.type3.wdt-list:hover .wdt-listings-item-top-section div.wdt-listings-featured-item-container:after, .wdt-listing-taxonomy-item.type7:hover .wdt-listing-taxonomy-starting-price:after, .wdt-listings-social-share-container.type2.active .wdt-listings-social-share-item-icon > span, .wdt-listings-social-share-container.type2:hover .wdt-listings-social-share-item-icon > span, .wdt-listings-item-wrapper.type5 .wdt-listings-item-top-section div.wdt-listings-taxonomy-container ul.wdt-listings-taxonomy-list li>a:before, .wdt-sf-pricerange-field-holder .ui-widget.ui-widget-content .ui-widget-header, .wdt-comment-form-fields-holder .comment-form-media span:hover input#wdt_media + label, .wdt-user-list-item.type3 .wdt-user-item-meta-data .wdt-listings-social-share-container.active .wdt-listings-social-share-item-icon span, .wdt-user-list-item.type3 .wdt-user-item-meta-data .wdt-listings-social-share-container .wdt-listings-social-share-item-icon:hover span, .wdt-user-list-item.type3 .wdt-user-item-meta-data .wdt-listings-utils-favourite .wdt-listings-utils-favourite-author:hover span, .wdt-listings-nearby-places-container .wdt-listings-nearby-places-item .wdt-listings-nearby-places-image .wdt-listings-nearby-places-icon, form.lidd_mc_form .lidd_mc_input input[type="submit"], .comment-form .wdt-comment-form-fields-holder p.form-submit input[type="submit"], .logged-in .wdt-listings-comment-list-holder p.form-submit input[type="submit"], #loginform .login-submit input[type="submit"], .wdt-listings-features-box-container.type1 .wdt-listings-features-box-item .wdt-listings-features-box-item-title:first-child:before, .wdt-announcement-listing-holder.contactus span, .wdt-listings-claim-wrapper .wdt-listings-claim-item, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-details .wdt-mylisting-options-container>a[data-tooltip]:before, .wdt-sf-fields-holder .ui-widget-content .ui-widget-header, .wdt-listings-post-dates-container.type2 .wdt-listings-post-date-container span, .wdt-listings-attachment-holder.type2 .wdt-listings-attachment-box-item span, .wdt-listings-dates-container.type3 [class*="date-container"] span, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-date-container:hover>span, .wdt-dashbord-ads-listing table.wdt-custom-table tbody tr td:last-child>*, .wdt-announcement-listing-holder.announcement h2:after, .wdt-announcement-listing-holder.announcement a,  .wdt-listings-item-wrapper.type8 .wdt-listings-item-bottom-section ul.wdt-listings-taxonomy-list li a { background-color:#1e306e}.wdt-listings-sociallinks-container.type1 .wdt-listings-sociallinks-list li a, .wdt-listings-sociallinks-container.type2 .wdt-listings-sociallinks-list li a, .wdt-listings-sociallinks-container.type3 .wdt-listings-sociallinks-list li a, .wdt-listings-sociallinks-container.type7 .wdt-listings-sociallinks-list li a, .wdt-listings-sociallinks-container.type4 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-sociallinks-container.type5 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-sociallinks-container.type6 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-sociallinks-container.type8 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-average-rating-container.type2 .wdt-listings-average-rating-holder, .wdt-listings-average-rating-container.type2 .wdt-listings-average-rating-overall, .wdt-listings-average-rating-container.type2 .wdt-listings-average-rating-reviews-count, .wdt-listings-average-rating-container.type3 .wdt-listings-average-rating-overall, .wdt-listings-mls-number-container span, .wdt-listings-mls-number-container.type3 > span:before, .wdt-listings-featured-item-container.type2 > span, .wdt-listings-featured-item-container.type3 > span:before, .wdt-listings-price-container.type1 .wdt-listings-price-label-holder ins:before, .wdt-listings-price-container.type1 .wdt-listings-price-label-holder del:before, .wdt-listings-price-container.type3 .wdt-price-currency-symbol, .wdt-listings-price-container.type3 .wdt-listings-price-label-holder .wdt-listings-price-item, .wdt-listings-dates-container.type4 .wdt-listings-post-date-container, .wdt-listings-dates-container.type5 .wdt-listings-post-date-container a:hover, .wdt-listings-contactdetails-request-container.type1 > a, .wdt-listings-contactdetails-request-container.type2 > a:hover, .wdt-listings-address-directions, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-date-container:hover span:before, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-contactdetails-list li:hover span, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-utils-favourite-item:hover span, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-utils-pageview-item:hover span, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-utils-print-item:hover span, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-social-share-item-icon:hover span, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-social-share-container.active .wdt-listings-social-share-item-icon span, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-average-rating-container:hover .wdt-listings-average-rating-overall span, .wdt-listings-utils-container .wdt-listings-utils-item .wdt-listings-featured-item-container:hover span:before, .wdt-listings-utils-container .wdt-listings-taxonomy-container .wdt-listings-taxonomy-list li:hover a span:before, [class*="wdt-listings-utils-"] .wdt-listings-dates-container [class*="-date-container"]:hover span:before, .wdt-listings-contactdetails-container.type1 .wdt-listings-contactdetails-list > li:hover span, .wdt-announcement-listing-holder.booknow a, .wdt-announcement-listing-holder.booknow:hover span, .wdt-claim-form-container .wdt-listings-claim-form .wdt-claimform-submit-button, .wdt-listings-dates-container.type5 [class*="date-container"], .wdt-listings-countdown-timer-container.type1 .wdt-countdown-wrapper .wdt-countdown-icon-wrapper, .wdt-listings-countdown-timer-container.type1 .wdt-listings-countdown-timer-holder .wdt-listings-countdown-timer-notice, .wdt-listings-attachment-holder.type4 .wdt-listings-attachment-box-item, .wdt-listings-attachment-holder.type5 .wdt-listings-attachment-box-item a:hover, .wdt-listings-image-gallery-container .wdt-swiper-bullet-pagination.swiper-pagination-bullets .swiper-pagination-bullet.swiper-pagination-bullet-active, .swiper-pagination-progressbar .swiper-pagination-progressbar-fill, .wdt-swiper-scrollbar .swiper-scrollbar-drag, .wdt-listings-image-gallery-container .wdt-listings-swiper-pagination-holder .wdt-swiper-fraction-pagination, .wdt-listings-media-videos-container .wdt-swiper-bullet-pagination.swiper-pagination-bullets .swiper-pagination-bullet.swiper-pagination-bullet-active, .swiper-pagination-progressbar .swiper-pagination-progressbar-fill, .wdt-swiper-scrollbar .swiper-scrollbar-drag, .wdt-listings-media-videos-container .wdt-listings-swiper-pagination-holder .wdt-swiper-fraction-pagination, .wdt-listings-media-videos-container.swiper-container div[class*="wdt-swiper-arrow-pagination"].type1 a[class*="wdt-swiper-arrow-"]:after, .wdt-sf-others-field-holder div.wdt-sf-others-list div.active, .ui-datepicker th, .single-wdt_packages .wdt-payment-details a.added_to_cart, .wdt-sf-fields-holder .ui-state-default, .wdt-sf-fields-holder .ui-widget-content .ui-state-default, .wdt-listings-taxonomy-container.type3 li a span.wdt-listings-taxonomy-image, .wdt-listings-taxonomy-container.type5 .wdt-listings-taxonomy-list li a:before, .wdt-listings-post-dates-container.type4 .wdt-listings-post-date-container, .wdt-listings-claim-form>.wdt-listings-claim-form-item input#wdt-claimform-verification-file:hover+label { background-color:#1e306e}.wdt-listings-item-wrapper.type2 .wdt-listings-item-bottom-section-content > div.wdt-listings-item-bottom-pricing-holder .custom-button-style:hover, .wdt-listings-item-wrapper.type3 .wdt-listings-item-bottom-section a.custom-button-style:hover, .wdt-packages-item-wrapper.type1 .wdt-packagelist-view-details-button:hover, .wdt-packages-item-wrapper.type1 .wdt-item-status-details .wdt-proceed-button .custom-button-style:hover,  .wdt-packages-item-wrapper.type1 .wdt-item-status-details .wdt-proceed-button .added_to_cart:hover, .wdt-sf-orderby-field-holder ul.wdt-sf-orderby-list li a:hover, .wdt-sf-orderby-field-holder ul.wdt-sf-orderby-list li a.active, .wdt-sf-fields-holder .ui-widget-content .ui-state-default.ui-state-active,
		.wdt-sf-others-field-holder div.wdt-sf-others-list div:hover, .wdt-sf-others-field-holder div.wdt-sf-others-list div.active, .wdt-dashbord-ads-listing table.wdt-custom-table tbody tr td:last-child a:hover, .wdt-sf-fields-holder input[type="text"]~span:not(.wdt-detect-location), form.lidd_mc_form .lidd_mc_input input[type="text"] ~ span:not(#lidd_mc_total_amount-error) { border-color:#1e306e}.wdt-listings-sociallinks-container.type4 .wdt-listings-sociallinks-list li a, .wdt-listings-sociallinks-container.type5 .wdt-listings-sociallinks-list li a, .wdt-listings-sociallinks-container.type6 .wdt-listings-sociallinks-list li a, .wdt-listings-sociallinks-container.type4 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-sociallinks-container.type5 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-sociallinks-container.type6 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-sociallinks-container.type8 .wdt-listings-sociallinks-list li a, .wdt-listings-contactdetails-request-container.type2 > a, .wdt-listings-contactdetails-request-container.type3 > a, .wdt-announcement-listing-holder.booknow, .wdt-announcement-listing-holder.contactus, .wdt-announcement-listing-holder.contactus a, .wdt-announcement-listing-holder.booknow  a, .wdt-claim-form-container .wdt-listings-claim-form textarea:focus, .wdt-listings-dates-container.type4 [class*="date-container"], .wdt-listings-image-gallery-holder .wdt-listings-image-gallery-thumb-container .wdt-listings-image-gallery-thumb .swiper-slide-active:after, .wdt-listings-media-videos-holder .wdt-listings-media-videos-thumb-container .wdt-listings-media-videos-thumb .swiper-slide-active:after, .wdt-listings-media-videos-container.swiper-container div[class*="wdt-swiper-arrow-pagination"].type1 a[class*="wdt-swiper-arrow-"]:last-child:before, .wdt-listings-media-videos-container.swiper-container div[class*="wdt-swiper-arrow-pagination"].type1 a[class*="wdt-swiper-arrow-"]:first-child:before { border-color:#1e306e}.wdt-packages-item-wrapper.type2 .wdt-item-status-details .custom-button-style, .wdt-packages-item-wrapper.type2 .wdt-item-status-details .added_to_cart, .wdt-packages-item-wrapper.type3 .wdt-item-status-details .custom-button-style, .wdt-packages-item-wrapper.type3 .wdt-item-status-details .added_to_cart, .wdt-packages-item-wrapper.type3 .wdt-packagelist-view-details .custom-button-style, .wdt-packages-item-wrapper.type3 .wdt-item-status-details .wdt-purchased,
		.wdt-listings-item-wrapper.type3:not(.wdt-list) .wdt-listings-item-top-section div.wdt-listings-item-ad-section:before { box-shadow: inset 0 0 0 2px #1e306e }input[type="submit"], button, input[type="button"], input[type="reset"] { background-color:#1e306e}input[type="text"]:focus, input[type="text"]:active, input[type="password"]:focus, input[type="password"]:active, input[type="email"]:focus, input[type="email"]:active, input[type="url"]:focus, input[type="url"]:active, input[type="tel"]:focus, input[type="tel"]:active, input[type="number"]:focus, input[type="number"]:active, input[type="range"]:focus, input[type="range"]:active, input[type="date"]:focus, input[type="date"]:active, textarea:focus, textarea:active, input.text:focus, input.text:active, input[type="search"]:focus, input[type="search"]:active { border-color:#1e306e}.wdt-dashbord-container .wdt-my-listings-container .wdt-listing-dashboard-status:after, .wdt-dashbord-container .wdt-packages-container .wdt-packages-item-wrapper .wdt-packagelist-details .wdt-item-status-details .wdt-purchased:after, .wdt-dashbord-container .wdt-packages-container .wdt-packages-item-wrapper .wdt-packagelist-details .wdt-item-status-details .wdt-active:after, .wdt-listings-item-wrapper:hover .wdt-listings-item-bottom-section-content>div .wdt-listings-price-container .wdt-listings-price-label-holder ins, ul.wdt-dashboard-menus li a:hover, ul.wdt-dashboard-menus li a.wdt-active, .wdt-packages-item-wrapper .wdt-item-status-details .wdt-purchased:after, .wdt-listings-item-wrapper.type3 .wdt-listings-item-bottom-section-content > div .wdt-listings-price-container .wdt-listings-price-label-holder ins, .wdt-listings-item-wrapper.type5 .wdt-listings-item-bottom-section a.custom-button-style:hover, .wdt-custom-login li a:hover, .wdt-listing-taxonomy-item .wdt-listing-taxonomy-meta-data h3 a:hover, .wdt-listings-comment-list-holder .commentlist li.comment .comment-body .reply a.comment-reply-link:hover, .wdt-packages-item-wrapper .wdt-packagelist-details > h5 a:hover, .wdt-listings-item-wrapper .wdt-listings-item-bottom-section-content .wdt-listings-item-title a, .wdt-listings-item-wrapper.type7 .wdt-listings-item-bottom-section .wdt-listings-item-title a:hover, .wdt-user-list-item .wdt-user-item-meta-data h4 a:hover, .wdt-user-list-item.type2 .wdt-user-contactdetails-list li a:hover, .wdt-user-list-item.type3 .wdt-user-sociallinks-list li a:hover, .wdt-user-list-item.type3 .wdt-user-contactdetails-list li a:hover, .wdt-listings-item-wrapper.type3 .wdt-listings-taxonomy-container li a:hover, .wdt-listings-taxonomy-container.type3 li a:hover, .wdt-listings-contactdetails-container.type2 .wdt-listings-contactdetails-list > li a:hover, p.tpl-forget-pwd a:hover, .wdt-listings-item-wrapper.type5 .wdt-listings-item-bottom-section-content > div .wdt-listings-utils-item-holder a:hover, .wdt-listings-item-wrapper.type7 .wdt-listings-item-bottom-section-content .wdt-listings-item-bottom-right-content .wdt-listings-utils-item-holder a:hover, .wdt-listings-item-wrapper.type1.has-post-thumbnail .wdt-listings-item-top-section .wdt-listings-item-top-section-content .wdt-listings-utils-item-holder > div a:hover, .wdt-dashbord-recent-activites-holder .wdt-dashbord-recent-activites-content p a:hover, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-details h5 a:hover, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-dashboard-owner a:hover, .wdt-listings-item-wrapper.type5 .wdt-listings-item-bottom-section-content > div .wdt-listings-utils-item-holder [class*="wdt-listings-utils-"] a.wdt-listings-utils-favourite-item span:hover, .wdt-listings-item-wrapper.type1:not(.has-post-thumbnail) .wdt-listings-item-top-section .wdt-listings-item-top-section-content .wdt-listings-utils-item-holder .wdt-listings-utils-item:first-child>* span:hover, .wdt-listings-item-wrapper.type1:not(.has-post-thumbnail) .wdt-listings-item-top-section .wdt-listings-item-top-section-content .wdt-listings-utils-item-holder > div a:hover, .wdt-listings-item-wrapper.type1.has-post-thumbnail .wdt-listings-item-top-section .wdt-listings-item-top-section-content > div.wdt-listings-utils-item-holder .wdt-listings-utils-item > * > span:hover, div[class*="-apply-isotope"] div[class*="-isotope-filter"] a.active-sort, div[class*="-apply-isotope"] div[class*="-isotope-filter"] a:hover,
		.comment-form .wdt-comment-form-fields-holder>p.comment-form-cookies-consent input[type="checkbox"]:checked~label:before { color:#2fa5fb}ul.wdt-dashboard-menus li a:hover span, ul.wdt-dashboard-menus li a.wdt-active span, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-dashboard-status, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-details .wdt-mylisting-options-container > a:hover, .custom-button-style:hover, .wdt-dashbord-container .wdt-packages-container .wdt-packages-item-wrapper .wdt-packagelist-details .wdt-item-status-details .wdt-purchased, .wdt-dashbord-container .wdt-packages-container .wdt-packages-item-wrapper .wdt-packagelist-details .wdt-item-status-details .wdt-active, .wdt-dashboard-container .woocommerce-button.view:hover, .wdt-dashbord-container .wdt-packages-container .wdt-packages-item-wrapper .wdt-packagelist-details .wdt-item-status-details .wdt-proceed-button a.custom-button-style:hover, .wdt-packages-item-wrapper .wdt-item-status-details .wdt-purchased, .wdt-listings-item-wrapper .wdt-listings-features-box-item>div.wdt-listings-features-box-item-title:first-child:before, .wdt-listings-item-wrapper.type6:hover .wdt-listings-item-bottom-section .wdt-listings-utils-item-holder a.wdt-listings-utils-favourite-item, .wdt-user-list-item.type1 .wdt-user-sociallinks-list li a:hover, div[class*="-output-data-container"] .wdt-swiper-pagination-holder .wdt-swiper-bullet-pagination.swiper-pagination-bullets .swiper-pagination-bullet, .wdt-dashbord-inbox-listing-conversation-wrapper ul.wdt-dashbord-inbox-conversation-list li a.wdt-dashbord-inbox-conversation-reply-loader:hover, .wdt-dashbord-inbox-listing-conversation-wrapper ul.wdt-dashbord-inbox-conversation-list li .wdt-dashbord-inbox-conversation-reply-wrapper .wdt-inbox-conversation-reply-submit:hover, .wdt-listings-contactform a.wdt-contactform-submit-button:hover, .wdt-listings-floorplan-top-section .wdt-listings-floorplan-expand-bottom-section:hover, .wdt-announcement-listing-holder a:hover, .single-wdt_packages .wdt-payment-details a.added_to_cart:hover, form.lidd_mc_form .lidd_mc_input input[type="submit"]:hover, .comment-form .wdt-comment-form-fields-holder p.form-submit input[type="submit"]:hover, .logged-in .wdt-listings-comment-list-holder p.form-submit input[type="submit"]:hover, #loginform .login-submit input[type="submit"]:hover, .wdt-listings-contactdetails-request-container.type2 > a:hover, .wdt-listings-claim-wrapper .wdt-listings-claim-item:hover, .wdt-listings-post-dates-container.type2 .wdt-listings-post-date-container:hover span, .wdt-dashbord-ads-listing table.wdt-custom-table tbody tr td:last-child > a:hover, .wdt-claim-form-container .wdt-listings-claim-form .wdt-claimform-submit-button:hover, .dismissButton:hover:hover, .wdt-announcement-listing-holder.announcement a:hover, .wdt-listings-item-wrapper.type4:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container a:hover { background-color:#2fa5fb}.wdt-listings-sociallinks-container.type1 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-sociallinks-container.type2 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-sociallinks-container.type3 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-sociallinks-container.type7 .wdt-listings-sociallinks-list li a:hover, .wdt-listings-average-rating-container.type3, .wdt-listings-mls-number-container.type3 > span, .wdt-listings-featured-item-container.type3 > span, .wdt-listings-price-container.type2 .wdt-listings-price-label-holder .wdt-listings-price-item, .wdt-listings-dates-container.type4 .wdt-listings-post-date-container:hover, .wdt-listings-contactdetails-request-container > a:hover, .wdt-listings-contactdetails-request-container.type3 > a:hover, .wdt-listings-address-directions:hover, .wdt-listings-contactdetails-container.type2 .wdt-listings-contactdetails-list > li:hover span, .wdt-claim-form-container .wdt-listings-claim-form .wdt-claimform-submit-button:hover, .wdt-listings-dates-container.type3 [class*="date-container"]:hover span, .wdt-listings-dates-container.type4 [class*="date-container"]:hover, .wdt-listings-dates-container.type5 [class*="date-container"]:hover, .wdt-listings-attachment-holder.type2 .wdt-listings-attachment-box-item:hover span, .wdt-listings-attachment-holder.type3 .wdt-listings-attachment-box-item:hover, .wdt-listings-attachment-holder.type4 .wdt-listings-attachment-box-item:hover,.wdt-listings-image-gallery-container .wdt-swiper-bullet-pagination.swiper-pagination-bullets .swiper-pagination-bullet, .wdt-listings-media-videos-container .wdt-swiper-bullet-pagination.swiper-pagination-bullets .swiper-pagination-bullet, .wdt-listings-item-wrapper.type4 .wdt-listings-item-top-section .wdt-listings-item-top-section-content > div.wdt-listings-utils-item-holder .wdt-listings-utils-item > *:hover, .wdt-listings-item-wrapper.type4 .wdt-listings-item-top-section .wdt-listings-item-top-section-content > div:not(.wdt-listings-taxonomy-container) a.wdt-listings-utils-favourite-item:hover span,
		.wdt-listings-item-wrapper.type6:not(.has-post-thumbnail):hover .wdt-listings-item-top-section div.wdt-listings-item-ad-section, .wdt-listings-item-wrapper.type6:not(.has-post-thumbnail):hover .wdt-listings-item-top-section div.wdt-listings-featured-item-container a { background-color:#2fa5fb}.wdt-listings-author-container[class*=swiper-container-] .wdt-listings-author-details-holder:hover, .wdt-announcement-listing-holder.contactus a:hover, .wdt-listings-contactdetails-request-container.type2 > a:hover, .wdt-listings-contactdetails-request-container.type3 > a:hover, .wdt-listings-attachment-holder.type3 .wdt-listings-attachment-box-item:hover, .wdt-listings-dates-container.type4 [class*="date-container"]:hover, .dismissButton:hover:hover, .wdt-listings-features-box-container:not(.listing).type7 .wdt-listings-features-box-item,
		.wdt-listings-post-dates-container.type3 .wdt-listings-post-date-container, .wdt-listings-attachment-holder.type3 .wdt-listings-attachment-box-item { border-color:#2fa5fb}.wdt-listings-item-wrapper.type3:not(.wdt-list):hover .wdt-listings-item-top-section div.wdt-listings-featured-item-container a { box-shadow: inset 0 0 0 0px #2fa5fb }input[type="submit"]:hover, button:hover, input[type="button"]:hover, input[type="reset"]:hover { background-color:#2fa5fb}.wdt-packages-item-wrapper.type2 .wdt-packagelist-view-details .custom-button-style, .wdt-listings-item-wrapper.type6:not(.has-post-thumbnail) .wdt-listings-item-bottom-section .wdt-listings-utils-item-holder, .wdt-listings-item-wrapper.type2 .wdt-listings-item-top-section .wdt-listings-featured-item-container a:before, .wdt-listings-item-wrapper.type5:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container:before, .single-wdt_packages .wdt_packages>img, .wdt-listings-item-wrapper.type1 .wdt-listings-item-top-section .wdt-listings-item-top-section-content .wdt-listings-utils-item-holder>div a:hover, .wdt-listings-item-wrapper.type5:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container a:before, p.login-remember input[type="checkbox"]~label:before,
		.wdt-listings-item-wrapper.type6 .wdt-listings-item-bottom-section .wdt-listings-taxonomy-list li a span { color:#d2edf8}.wdt-packages-item-wrapper h5:before, .wdt-listings-item-wrapper.type1:hover .wdt-listings-item-bottom-section-content .custom-button-style.wdt-listing-view-details, .wdt-listings-item-wrapper.type4 .wdt-listings-item-bottom-section>div.wdt-listings-item-bottom-pricing-holder .custom-button-style, .wdt-listings-item-wrapper.type4 .wdt-listings-item-top-section .wdt-listings-item-top-section-content>div a, .wdt-listings-item-wrapper.type4 .wdt-listings-item-top-section .wdt-listings-item-top-section-content>div.wdt-listings-utils-item-holder .wdt-listings-utils-item>*, .wdt-listings-item-wrapper.type6:not(.has-post-thumbnail):hover .wdt-listings-item-bottom-section .wdt-listings-utils-item-holder a.wdt-listings-utils-favourite-item, .wdt-sf-pricerange-field-holder > div > div[class*="-handle"], .wdt-sf-features-field-holder > div > div[class*="-handle"], .wdt-sf-features-field-holder .ui-widget.ui-widget-content .ui-widget-header, .wdt-swiper-arrow-pagination a:hover, .wdt-marker-addition-info.wdt-marker-addition-info-totalviews, .wdt-marker-addition-info.wdt-marker-addition-info-averageratings, .wdt-marker-addition-info.wdt-marker-addition-info-startdate, .wdt-marker-addition-info.wdt-marker-addition-info-distance, .wdt-listing-taxonomy-item.type7 .wdt-listing-taxonomy-starting-price:after, .wdt-listings-item-wrapper:hover .wdt-listings-item-top-section .wdt-listings-item-ad-section, .wdt-listings-item-wrapper:hover .wdt-listings-item-top-section .wdt-listings-featured-item-container a, .wdt-listings-item-wrapper.type7 .wdt-listings-item-top-section .wdt-listings-item-ad-section, .wdt-listings-item-wrapper.type7 .wdt-listings-item-top-section .wdt-listings-featured-item-container, .wdt-listings-item-wrapper.type3 .wdt-listings-item-top-section div.wdt-listings-item-ad-section:after, .wdt-listings-item-wrapper.type3 .wdt-listings-item-top-section div.wdt-listings-featured-item-container a:after, .wdt-listings-item-wrapper.type3:hover .wdt-listings-item-top-section div.wdt-listings-item-ad-section:before, .wdt-listings-item-wrapper.type3:hover .wdt-listings-item-top-section div.wdt-listings-featured-item-container a:before, .wdt-listings-floorplan-top-section, .wdt-listings-contactdetails-request-container.type3 > a, .wdt-listings-contactdetails-container.type2 .wdt-listings-contactdetails-list > li span, .wdt-announcement-listing-holder.contactus:hover, .wdt-listings-dates-container.type4 [class*="date-container"], .wdt-listings-countdown-timer-container.type2 .wdt-listings-countdown-timer-holder .wdt-listings-countdown-timer-notice span, .wdt-listings-attachment-holder.type2 .wdt-listings-attachment-box-item:hover span, .wdt-listings-image-gallery-container .wdt-listings-swiper-pagination-holder .wdt-swiper-progress-pagination, .wdt-listings-image-gallery-container .wdt-listings-swiper-pagination-holder .wdt-swiper-scrollbar, .wdt-listings-media-videos-container .wdt-listings-swiper-pagination-holder .wdt-swiper-progress-pagination, .wdt-listings-media-videos-container .wdt-listings-swiper-pagination-holder .wdt-swiper-scrollbar, .wdt-packages-item-wrapper:before, .single-wdt_packages .wdt-packagelist-items h3:before, .single-wdt_packages .wdt-payment-details .wdt-item-status-details>span, .wdt-listings-item-wrapper.type2:hover .wdt-listings-item-top-section div.wdt-listings-item-ad-section:after, .wdt-listings-item-wrapper.type2:hover .wdt-listings-item-top-section div.wdt-listings-item-ad-section:before, .wdt-sf-fields-holder.wdt-sf-pricerange-field-holder .ui-widget.ui-widget-content, .wdt-listing-taxonomy-item.type6 .wdt-category-total-items a:hover, .wdt-comment-form-fields-holder input#wdt_media+label, .wdt-user-list-item.type3 .wdt-user-contactdetails-list li:hover span, .wdt-user-list-item.type3 .wdt-user-item-meta-data .wdt-listings-social-share-container.active .wdt-listings-social-share-list, .wdt-listings-features-box-container.type5 .wdt-listings-features-box-item, .wdt-announcement-listing-holder, .wdt-listings-item-wrapper.type4 .wdt-listings-item-top-section .wdt-listings-item-top-section-content > div:not(.wdt-listings-taxonomy-container) a.wdt-listings-utils-favourite-item span, .wdt-listings-item-wrapper.type6 .wdt-listings-item-bottom-section .wdt-listings-utils-item-holder a.wdt-listings-utils-favourite-item span:hover, .wdt-sf-fields-holder .ui-widget.ui-widget-content, .wdt-dashbord-section-holder-content ul.wdt-dashbord-inbox-listing-messages-wrapper li.active, .wdt-dashbord-section-holder-content ul.wdt-dashbord-inbox-listing-messages-wrapper li:hover, .wdt-listings-business-hours-container .wdt-listings-business-hours-currenttime, .wdt-listings-claim-form > .wdt-listings-claim-form-item input#wdt-claimform-verification-file + label { background-color:#d2edf8}.wdt-listings-item-wrapper, .wdt-listings-item-wrapper.type1 .wdt-listings-item-bottom-section-content > div.wdt-listings-item-bottom-right-content, .wdt-packages-item-wrapper, .wdt-listings-item-wrapper.type4 .wdt-listings-item-bottom-section .wdt-listings-item-bottom-section-content .wdt-listings-item-title, .wdt-packages-item-wrapper.type1 .wdt-packagelist-view-details-button, .wdt-packages-item-wrapper.type1 .wdt-item-status-details .wdt-proceed-button .custom-button-style, .wdt-packages-item-wrapper.type2>ul.wdt-packagelist-features, .wdt-packages-item-wrapper.type3 .wdt-packagelist-details,  .wdt-packages-item-wrapper.type1 .wdt-item-status-details .wdt-proceed-button .added_to_cart, .wdt-listings-item-wrapper.type4 .wdt-listings-features-box-container>div:not(:last-child), .wdt-listings-item-wrapper.type5 .wdt-listings-item-bottom-section-content > div .wdt-listings-utils-item .wdt-listings-utils-totalimages-item a, .wdt-listings-item-wrapper.type7 .wdt-listings-item-bottom-section-content .wdt-listings-item-bottom-right-content .wdt-listings-utils-item-holder .wdt-listings-utils-item .wdt-listings-utils-totalimages-item a, .wdt-listing-taxonomy-item.type4, .wdt-user-list-item.type3, .wdt-user-list-item.type3 .wdt-user-contactdetails-list li span, .wdt-swiper-arrow-pagination a, .wdt-marker-info-box .wdt-listings-map-item-wrapper.type3 .wdt-listings-item-bottom-section .wdt-listings-item-title, .wdt-listing-taxonomy-item.type4 .wdt-listing-taxonomy-starting-price, .wdt-listings-item-wrapper.type7 .wdt-listings-item-bottom-section-content .wdt-listings-item-bottom-left-content .wdt-listings-post-dates-container, .wdt-dashbord-recent-activites-holder .wdt-dashbord-recent-activites-content p, .wdt-listings-comment-list-holder .comment-body, .comment-form .wdt-comment-form-fields-holder .wdt-ratings-holder, .wdt-marker-info-box .wdt-listings-map-item-wrapper.type3 .wdt-listings-item-bottom-section .wdt-listings-item-title, .wdt-listings-floorplan-box-container .wdt-listings-floorplan-box-item, .wdt-listings-business-hours-container, .wdt-listings-business-hours-container .wdt-listings-business-hours-status, .wdt-listings-business-hours-container .wdt-listings-business-hours-list li, .wdt-listings-dates-container.type1, .wdt-listings-dates-container.type1 > div:not(:last-child), .wdt-listings-dates-container.type1 .wdt-listings-business-hours-list, .wdt-listings-dates-container.type1 .wdt-listings-business-hours-list li, .wdt-listings-image-gallery-thumb-container .wdt-listings-image-gallery-thumb .swiper-slide:hover:after, .wdt-listings-media-videos-thumb-container .wdt-listings-media-videos-thumb .swiper-slide:hover:after, .single-wdt_packages .wdt-payment-details .wdt-item-status-details, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-item-wrapper, .wdt-sf-fields-holder .ui-widget-content .ui-state-default.ui-state-hover, .wdt-listing-taxonomy-item.type6 .wdt-category-total-items a:hover, .wdt-user-list-item.type3 .wdt-user-item-meta-data .wdt-listings-utils-favourite, .wdt-listings-features-box-container.type4 .wdt-listings-features-box-item:not(:last-child), .wdt-listings-features-box-container.type7 .wdt-listings-features-box-item, .wdt-listings-countdown-timer-container.type2 .wdt-listings-countdown-timer-holder .wdt-listings-countdown-timer-notice,  .wdt-announcement-listing-holder.contactus, .wdt-announcement-listing-holder.contactus:hover, .wdt-dashbord-section-holder-content ul.wdt-dashbord-inbox-listing-messages-wrapper li.active, .wdt-dashbord-section-holder-content ul.wdt-dashbord-inbox-listing-messages-wrapper li:hover { border-color:#d2edf8}.wdt-listings-nearby-places-container .wdt-listings-nearby-places-item:not(:last-child), .wdt-listings-author-container .wdt-listings-author-details-holder, .wdt-packages-item-wrapper.type2 .wdt-packagelist-details, #primary.page-with-sidebar .wdt-packages-item-wrapper.type2 .wdt-packagelist-details { border-color:#d2edf8}.wdt-listings-item-wrapper.type1 .wdt-listings-item-bottom-section-content .custom-button-style.wdt-listing-view-details, .wdt-listings-item-wrapper.type2 .wdt-listings-item-bottom-section-content > div.wdt-listings-item-bottom-pricing-holder { border-top-color:#d2edf8}.wdt-packages-item-wrapper:hover, .wdt-packages-item-wrapper.type1:hover .wdt-packagelist-view-details-button, .wdt-packages-item-wrapper.type1:hover .wdt-item-status-details .wdt-proceed-button .custom-button-style, .wdt-user-list-item.type1:hover, .wdt-listings-taxonomy-container.type7 li a:hover, .wdt-listings-author-container .wdt-listings-author-details-holder:hover { box-shadow: 0 15px 30px 0 #d2edf8 }.swiper-wrapper .wdt-listings-item-wrapper:hover { box-shadow: 0 10px 20px 0 #d2edf8 }.comment-form .wdt-comment-form-fields-holder, .wdt-listings-contactform, .logged-in .wdt-listings-comment-list-holder .comment-form, .wdt-listings-nearby-places-container .wdt-listings-nearby-places-item .wdt-listings-nearby-places-image,
		.wdt-yelp-places-container .wdt-yelp-places-item .wdt-yelp-places-image, .wdt-listings-taxonomy-container.type7 li a:hover { box-shadow: 0 0 30px 0 #d2edf8 }
		.wdt-packages-item-container.swiper-wrapper .wdt-packages-item-wrapper:hover, .wdt-packages-item-container.swiper-wrapper .wdt-packages-item-wrapper.type1:hover .wdt-item-status-details .wdt-proceed-button .custom-button-style, .wdt-packages-item-container.swiper-wrapper .wdt-packages-item-wrapper.type1:hover .wdt-packagelist-view-details-button { box-shadow: 0 0 20px 0 #d2edf8 }.wdt-user-list-item.type3 .wdt-user-contactdetails-list li span, .wdt-listings-author-container .wdt-listings-author-details-holder .wdt-listings-author-details .wdt-listings-contactdetails-list li span { box-shadow: inset 0 0 0 2px #d2edf8 }.wdt-listings-media-videos-container.swiper-container div[class*="wdt-swiper-arrow-pagination"].type2 > a[class*="wdt-swiper-arrow"] { background-color:rgba(30,48,110, 0.5)}.wdt-listings-media-videos-container.swiper-container div[class*="wdt-swiper-arrow-pagination"].type2>a[class*="wdt-swiper-arrow"]:hover, .wdt-listings-image-gallery-container.swiper-container div[class*="wdt-swiper-arrow-pagination"].type2>a[class*="wdt-swiper-arrow"]:hover { background-color:rgba(30,48,110, 0.6)}.wdt-listings-image-gallery-container.swiper-container div[class*="wdt-swiper-arrow-pagination"].type2>a[class*="wdt-swiper-arrow"] { background-color:rgba(30,48,110, 0.15)}.wdt-listings-item-wrapper.type6.has-post-thumbnail .wdt-listings-item-top-section .wdt-listings-feature-image-holder:before,
		.wdt-listings-item-wrapper.type6.has-post-thumbnail .wdt-listings-item-top-section .wdt-listings-image-gallery .swiper-slide:before {
		background-color:rgba(30,48,110, 0.8)}.lidd_mc_details .lidd_mc_summary p:not(:last-child), .lidd_mc_details .lidd_mc_results p, .wdt-listing-taxonomy-item.type4:hover, .wdt-listing-taxonomy-item.type4:hover .wdt-listing-taxonomy-starting-price, .wdt-user-list-item.type2 .wdt-user-image img, .wdt-dashbord-section-holder-content ul.wdt-dashbord-inbox-listing-messages-wrapper li:hover span, .wdt-dashbord-section-holder-content ul.wdt-dashbord-inbox-listing-messages-wrapper li.active span { border-color:rgba(47,165,251, 0.2)}.wdt-listings-features-box-container:not(.listing).type7 .wdt-listings-features-box-item,
		.wdt-listings-post-dates-container.type3 .wdt-listings-post-date-container, .wdt-listings-attachment-holder.type3 .wdt-listings-attachment-box-item {
		background-color:rgba(47,165,251, 0.3)}.wdt-dashbord-container .wdt-packages-container .wdt-packages-item-wrapper:hover, .wdt-dashbord-container .wdt-my-listings-container .wdt-listing-item-wrapper:hover { background-color:rgba(210,237,248, 0.135)}.lidd_mc_details, .wdt-listing-taxonomy-item.type4:hover, .wdt-listings-nearby-places-container:hover .wdt-listings-nearby-places-item .wdt-listings-nearby-places-image { background-color:rgba(210,237,248, 0.5)}
</style>
<link rel="stylesheet" id="flatpickr-css" href="{{ asset('assets/css/flatpickr.min.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="a971fbc1c37daacff709eb88c7fe0bfb-css" href="{{ asset('assets/css/css') }}" type="text/css" media="all">
<link rel="stylesheet" id="4de3aa1138d41cb03c7d9d3ddd37d9a4-css" href="{{ asset('assets/css/css(1)') }}" type="text/css" media="all">
<link rel="stylesheet" id="2f61ea5a7b8f2619662f755b6ea6047a-css" href="{{ asset('assets/css/css(2)') }}" type="text/css" media="all">
<link rel="stylesheet" id="13903dec3b9eaf7f110822ba2399eb72-css" href="{{ asset('assets/css/css(3)') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-css" href="{{ asset('assets/css/style.css') }}
" type="text/css" media="all">
<style id="grassroot-inline-css" type="text/css">
:root {--wdtPrimaryColor:#d9ef82;--wdtPrimaryColorRgb:217,239,130;--wdtSecondaryColor:#161616;--wdtSecondaryColorRgb:22,22,22;--wdtTertiaryColor:#365140;--wdtTertiaryColorRgb:54,81,64;--wdtQuaternaryColor: #F9F9F9;--wdtQuaternaryColorRgb: 249,249,249;--wdtBodyBGColor:#fffaf6;--wdtBodyBGColorRgb:255,250,246;--wdtBodyTxtColor:#161616;--wdtBodyTxtColorRgb:22,22,22;--wdtHeadAltColor:#161616;--wdtHeadAltColorRgb:22,22,22;--wdtLinkColor:#161616;--wdtLinkColorRgb:22,22,22;--wdtLinkHoverColor:#d9ef82;--wdtLinkHoverColorRgb:217,239,130;--wdtBorderColor:#e6e6e6;--wdtBorderColorRgb:230,230,230;--wdtAccentTxtColor:#FFFFFF;--wdtAccentTxtColorRgb:255,255,255;--wdtFontTypo_Base: 'Plus Jakarta Sans', sans-serif;--wdtFontWeight_Base: 400;--wdtFontSize_Base: 16px;--wdtLineHeight_Base: 1.625;--wdtFontTypo_Alt: 'Fraunces', serif;--wdtFontWeight_Alt: 600;--wdtFontSize_Alt: 70px;--wdtLineHeight_Alt: 1.27;--wdtFontTypo_H1: 'Fraunces', serif;--wdtFontWeight_H1: 600;--wdtFontSize_H1: 70px;--wdtLineHeight_H1: 1.27;--wdtFontTypo_H2: 'Fraunces', serif;--wdtFontWeight_H2: 600;--wdtFontSize_H2: 55px;--wdtLineHeight_H2: 1.27;--wdtFontTypo_H3: 'Fraunces', serif;--wdtFontWeight_H3: 600;--wdtFontSize_H3: 40px;--wdtLineHeight_H3: 1.27;--wdtFontTypo_H4: 'Fraunces', serif;--wdtFontWeight_H4: 600;--wdtFontSize_H4: 26px;--wdtLineHeight_H4: 1.27;--wdtFontTypo_H5: 'Fraunces', serif;--wdtFontWeight_H5: 600;--wdtFontSize_H5: 22px;--wdtLineHeight_H5: 1.27;--wdtFontTypo_H6: 'Fraunces', serif;--wdtFontWeight_H6: 600;--wdtFontSize_H6: 18px;--wdtLineHeight_H6: 1.27;--wdtFontTypo_Ext: "Plus Jakarta Sans", sans-serif;--wdtFontWeight_Ext: 500;--wdtFontSize_Ext: 14px;--wdtLineHeight_Ext: 1.1;}
</style>
<link rel="stylesheet" id="grassroot-icons-css" href="{{ asset('assets/css/icons.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-base-css" href="{{ asset('assets/css/base(1).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-grid-css" href="{{ asset('assets/css/grid.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-layout-css" href="{{ asset('assets/css/layout.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-additional-css" href="{{ asset('assets/css/additional.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-widget-css" href="{{ asset('assets/css/widget(1).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-rtl-css" href="{{ asset('assets/css/rtl(1).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="site-breadcrumb-css" href="{{ asset('assets/css/breadcrumb.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="site-header-css" href="{{ asset('assets/css/header.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="site-loader-css" href="{{ asset('assets/css/loader-1.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="site-to-top-css" href="{{ asset('assets/css/totop.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="site-sidebar-css" href="{{ asset('assets/css/sidebar.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-blog-css" href="{{ asset('assets/css/blog.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="wdt-blog-archive-minimal-css" href="{{ asset('assets/css/blog-archive-minimal.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="jquery-bxslider-css" href="{{ asset('assets/css/jquery.bxslider.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-breadcrumb-css" href="{{ asset('assets/css/breadcrumb(1).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-comments-css" href="{{ asset('assets/css/comments.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-footer-css" href="{{ asset('assets/css/footer.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-header-css" href="{{ asset('assets/css/header(1).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-pagination-css" href="{{ asset('assets/css/pagination.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-magnific-popup-css" href="{{ asset('assets/css/magnific-popup.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-quick-search-css" href="{{ asset('assets/css/search.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-secondary-css" href="{{ asset('assets/css/sidebar(1).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-woo-css" href="{{ asset('assets/css/default.css') }}" type="text/css" media="all">
<style id="grassroot-woo-cart-notification-inline-css" type="text/css">

/*--------------------------------------------------------------*/
    /* #region - Add-to-Cart Notification Widget */
/*--------------------------------------------------------------*/

    .wdt-shop-cart-widget.cart-notification-widget, .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-inner,
    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content { float: left; width: 100%; }

    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-close-button { font-size: 0; height: 25px; line-height: 0; position: absolute; right: 3px; top: 3px; text-align: center; width: 25px; -webkit-border-radius: 50%; border-radius: 50%; }

    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-close-button:before { content: "\2716"; display: block; font-size: 14px; font-weight: normal; line-height: 25px; }

    .wdt-shop-cart-widget.cart-notification-widget { max-width: 500px; position: fixed; bottom: 32px; left: 18px; width: auto; z-index: 999; -webkit-transition: var(--wdtBaseTransition); transition: var(--wdtBaseTransition); }

    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-inner { padding: 20px; }
    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content > * { display: table-cell; vertical-align: middle; }
    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content-thumb { line-height: 0; padding: 0 10px; width: 120px; }
    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content-info { padding: 5px 10px; text-align: left; }

    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content-thumb a,
    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content-thumb a img { display: block; width: 100%; }

    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content-info a { display: block; font-size: 18px; font-weight: bold; }

    .wdt-shop-cart-widget.cart-notification-widget { opacity: 0; visibility: hidden; }
    .wdt-shop-cart-widget.cart-notification-widget.wdt-shop-cart-widget-active { opacity: 1; visibility: visible; }


    .wdt-shop-cart-widget.cart-notification-widget { background-color: var(--wdtBodyBGColor); }

    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-close-button:before { color: var(--wdtAccentTxtColor); }

    .wdt-shop-cart-widget.cart-notification-widget { -webkit-box-shadow: 0 1px 3px 1px rgba(var(--wdtHeadAltColorRgb),0.25); box-shadow: 0 1px 3px 1px rgba(var(--wdtHeadAltColorRgb),0.25); }

/* #endregion - Add-to-Cart Notification Widget */



/*--------------------------------------------------------------*/
    /* #region - Add-to-Cart Sidebar Widget */
/*--------------------------------------------------------------*/

    .wdt-shop-cart-widget.activate-sidebar-widget { height: 100%; position: fixed; right: 0; top: 0; width: 350px; z-index: 999992; -webkit-transform: translateX(100%); transform: translateX(100%); -webkit-transition: var(--wdtBaseTransition); transition: var(--wdtBaseTransition); }

    .wdt-shop-cart-widget.activate-sidebar-widget:before { content: ""; }

    .wdt-shop-cart-widget.activate-sidebar-widget.wdt-shop-cart-widget-active { -webkit-transform: translateX(0); transform: translateX(0); }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-inner { height: 100%; padding: 45px 0 120px; position: relative; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header { border-width: 0 0 1px; padding-left: 15px; padding-right: 45px; position: absolute; left: 0; top: 0; width: 100%; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 { font-size: 15px; font-weight: bold; line-height: 45px; margin: 0; text-transform: uppercase; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 span, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header a { height: 45px; position: absolute; top: 0; text-align: center; width: 45px; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 span { font-size: 18px; right: 0; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 a { font-size: 0; line-height: 0; margin-right: 1px; overflow: hidden; right: 100%; text-indent: -9999px; -webkit-transform: translateX(100%); transform: translateX(100%); }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 a:before { content: "\2716"; display: block; font-size: 15px; font-weight: normal; line-height: 45px; text-indent: 0; }

    .wdt-shop-cart-widget[class*="sidebar"].activate-sidebar-widget:hover .wdt-shop-cart-widget-header h3 a { -webkit-transform: translateX(0); transform: translateX(0); }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content { float: left; width: 100%; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-inner,
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget,
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li { float: left; width: 100%; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget,
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .total { padding: 0 15px; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li { border-width: 1px 0; display: inline; margin: -1px 0 0 !important; padding: 15px 25px 15px 50px; position: relative; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li:first-child { border-top-width: 0; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li:last-child { border-bottom-width: 0; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li a:not(.remove) { font-weight: 600; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li a img { margin: auto; position: absolute; left: 0; top: 16px; width: 40px; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li a.remove { font-size: 16px; height: 20px; line-height: 20px; margin: auto; position: absolute; bottom: 0; left: auto; right: 0; top: 0 !important; text-align: center; width: 20px; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li a.remove:not(:focus) { text-decoration: none; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li:before { content: none !important; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li .quantity { display: table; margin: 0; font-size: 14px; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer { position: absolute; bottom: 0; left: 0; width: 100%; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer::before { content: ""; height: 1px; position: absolute; left: 0; right: 0; top: 0; width: auto; z-index: -1; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p { height: 50px; line-height: 50px; margin: 0; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p.total { padding: 0 15px; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p.total strong { float: left; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p.total .amount { float: right; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p.buttons { display: flex; grid-gap: 1px; }
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p.buttons a { height: 100%; line-height: inherit; margin: 0; padding-top: 0; padding-bottom: 0; text-align: center; width: 50%; -webkit-border-radius: 0; border-radius: 0; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart__empty-message { margin: 0; padding: 15px; }

    .wdt-shop-cart-widget-overlay { background-color: rgba(var(--wdtHeadAltColorRgb),0.7); height: 100%; position: fixed; top: 0; left: 0; width: 100%; z-index: 999991; -webkit-transition: opacity .25s ease, visibility 0s ease .25s; transition: opacity .25s ease, visibility 0s ease .25s; }


    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header a, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li { border-style: solid;  }


    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 a, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li a.remove, .wdt-shop-cart-widget-overlay { opacity: 0; visibility: hidden; }

    .wdt-shop-cart-widget[class*="sidebar"].activate-sidebar-widget:hover .wdt-shop-cart-widget-header h3 a,
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li:hover a.remove,
    .wdt-shop-cart-widget.activate-sidebar-widget.wdt-shop-cart-widget-active + .wdt-shop-cart-widget-overlay { opacity: 1; visibility: visible; }


    /* Default Color - Colors */
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li a:not(.remove):not(:hover),
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p.total .amount { color: var(--wdtHeadAltColor); }


    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 a, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 a:hover { color: var(--wdtAccentTxtColor); }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li a.remove { color: var(--wdtAccentTxtColor) !important; }


    /* Default Color - Borders */
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer::before { -webkit-box-shadow: 0 2px 6px 0 rgba(var(--wdtHeadAltColorRgb),0.5); box-shadow: 0 2px 6px 0 rgba(var(--wdtHeadAltColorRgb),0.5); }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header a, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li { border-color: rgba(var(--wdtHeadAltColorRgb),0.075); }


    /* Default Color - BG */
    .wdt-shop-cart-widget.activate-sidebar-widget { background-color: #f7f7f7; }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer { background-color: var(--wdtBodyBGColor); }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p.buttons a.checkout, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li a.remove,

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p.buttons a:not(.checkout),

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 a, .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .woocommerce-mini-cart-footer p.buttons a:hover, .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-close-button { background-color: var(--wdtHeadAltColor); }

    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 span { background-color: rgba(var(--wdtBodyBGColorRgb),0.15); }

    .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-close-button:hover,
    .wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-content .product_list_widget li a.remove:hover { background-color: #9f2124; }


    /* #endregion - Add-to-Cart Sidebar Widget */


/*--------------------------------------------------------------*/
    /* #region - Responsive */
/*--------------------------------------------------------------*/

    /*----*****---- << Mobile (Landscape) >> ----*****----*/

    /* Common Styles for the devices below 767px width */
    @media only screen and (max-width: 767px) {

        .wdt-shop-cart-widget.cart-notification-widget { margin: auto; bottom: 5px; left: 0; right: 0; }

    }


    /* Note: Design for a width of 480px */
    @media only screen and (min-width: 480px) and (max-width: 767px) {

        .wdt-shop-cart-widget.cart-notification-widget { max-width: 420px; }

    }

    /* Common Styles for the devices below 479px width */
    @media only screen and (max-width: 479px) {

        .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content > * { display: table; margin: auto; text-align: center !important; }

        .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content-info { font-size: 11px; }
        .wdt-shop-cart-widget.cart-notification-widget .wdt-shop-cart-widget-content-info a { font-size: 13px; }


		.wdt-shop-cart-widget[class*="sidebar"] .wdt-shop-cart-widget-header h3 a { right: 0; -webkit-border-radius: 50%; border-radius: 50%; -webkit-transform: scale(0); transform: scale(0); }

		.wdt-shop-cart-widget[class*="sidebar"].activate-sidebar-widget:hover .wdt-shop-cart-widget-header h3 a { -webkit-border-radius: 0; border-radius: 0; -webkit-transform: scale(1); transform: scale(1); }

    }

    /*----*****---- << Mobile >> ----*****----*/

    /* Mobile Portrait Size to Mobile Landscape Size (devices and browsers) */
    @media only screen and (min-width: 320px) and (max-width: 479px) {

        .wdt-shop-cart-widget.cart-notification-widget { max-width: 290px; }


		.wdt-shop-cart-widget.activate-sidebar-widget { max-width: 290px; }
		.wdt-shop-cart-widget.activate-sidebar-widget { width: 290px; }

    }


/* #endregion - Responsive */

</style>
<link rel="stylesheet" id="grassroot-plus-blog-css" href="{{ asset('assets/css/blog(1).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="dtplugin-nav-menu-animations-css" href="{{ asset('assets/css/nav-menu-animations.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="dtplugin-nav-menu-css" href="{{ asset('assets/css/nav-menu.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-pro-advance-field-css" href="{{ asset('assets/css/style(1).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-pro-blog-css" href="{{ asset('assets/css/blog(2).css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-pro-post-navigation-css" href="{{ asset('assets/css/post-navigation.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-pro-auth-css" href="{{ asset('assets/css/style(2).css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="jquery-select2-css" href="{{ asset('assets/css/select2.css') }}
" type="text/css" media="all">
<link rel="stylesheet" id="grassroot-theme-css" href="{{ asset('assets/css/theme.css') }}
" type="text/css" media="all">
<style id="grassroot-admin-inline-css" type="text/css">
.loader1 { background-color:var( --wdtBodyBGColor );}body { font-family: 'Plus Jakarta Sans', sans-serif;font-weight:400;font-size:16px;line-height:1.625;color:#161616; }
a { color:#161616;}
a:hover { color:#d9ef82;}
h1 { font-family: 'Fraunces', serif;font-weight:600;font-size:70px;line-height:1.27; }
h2 { font-family: 'Fraunces', serif;font-weight:600;font-size:55px;line-height:1.27; }
h3 { font-family: 'Fraunces', serif;font-weight:600;font-size:40px;line-height:1.27; }
h4 { font-family: 'Fraunces', serif;font-weight:600;font-size:26px;line-height:1.27; }
h5 { font-family: 'Fraunces', serif;font-weight:600;font-size:22px;line-height:1.27; }
h6 { font-family: 'Fraunces', serif;font-weight:600;font-size:18px;line-height:1.27; }

</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

<style>
.our-services-section {
  background-color: #f9f9f9;
}
.service-item {
  background: #fff;
  border-radius: 10px;
  padding: 10px;
  cursor: pointer;
  transition: 0.3s;
}
.service-item.active {
  border: 2px solid #0d6efd;
  background: #eaf3ff;
}
.service-item:hover {
  background: #f1f1f1;
}
.service-item img {
  border-radius: 10px;
  object-fit: cover;
}
#features-slider img {
  width: 100%;
  height: 400px;
  object-fit: cover;
  border-radius: 15px;
}
</style>

<link rel="stylesheet" id="elementor-gf-local-fraunces-css" href="{{ asset('assets/css/fraunces.css') }}" type="text/css" media="all">
<link rel="stylesheet" id="elementor-gf-local-plusjakartasans-css" href="{{ asset('assets/css/plusjakartasans.css') }}" type="text/css" media="all">
<script type="text/javascript" src="{{ asset('assets/JS/jquery.min.js') }}" id="jquery-core-js"></script>
<script type="text/javascript" src="{{ asset('assets/JS/jquery-migrate.min.js') }}" id="jquery-migrate-js"></script>
<script type="text/javascript" src="{{ asset('assets/JS/jquery.blockUI.min.js') }}"id="jquery-blockui-js" data-wp-strategy="defer"></script>
<script type="text/javascript" id="wc-add-to-cart-js-extra">
/* <![CDATA[ */
var wc_add_to_cart_params = {"ajax_url":"","wc_ajax_url":"","i18n_view_cart":"View cart","cart_url":"","is_cart":"1","cart_redirect_after_add":"no"};
/* ]]> */
</script>
{{-- WooCommerce cart scripts disabled on Laravel frontend to avoid 404/CORS --}}
<script type="text/javascript" id="woocommerce-js-extra">
/* <![CDATA[ */
var woocommerce_params = {"ajax_url":"","wc_ajax_url":"","i18n_password_show":"Show password","i18n_password_hide":"Hide password"};
/* ]]> */
</script>
<script type="text/javascript" src="{{ asset('assets/JS/v4-shims.min.js') }}" id="font-awesome-4-shim-js"></script>
<link rel="https://api.w.org/" href=""><link rel="alternate" title="JSON" type="application/json" href=""><link rel="EditURI" type="application/rsd+xml" title="RSD" href="">
<link rel="canonical" href="">
<link rel="shortlink" href="">
<link rel="alternate" title="oEmbed (JSON)" type="application/json+oembed" href="">
<link rel="alternate" title="oEmbed (XML)" type="text/xml+oembed" href="">
	<noscript><style>.woocommerce-product-gallery{ opacity: 1 !important; }</style></noscript>
	<meta name="generator" content="Elementor 3.30.0; features: e_font_icon_svg, additional_custom_breakpoints, e_element_cache; settings: css_print_method-external, google_font-enabled, font_display-swap">
<style type="text/css">.recentcomments a{display:inline !important;padding:0 !important;margin:0 !important;}</style>			<style>
				.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload),
				.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload) * {
					background-image: none !important;
				}
				@media screen and (max-height: 1024px) {
					.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload),
					.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload) * {
						background-image: none !important;
					}
				}
				@media screen and (max-height: 640px) {
					.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload),
					.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload) * {
						background-image: none !important;
					}
				}
			</style>
			<style type="text/css" id="custom-background-css">
 background-position: left center; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; }




.hotel-about {
  background: #f8f9f7;
  padding: 80px 20px;
  display: flex;
  justify-content: center;
}

.hotel-container {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  max-width: 1200px;
  gap: 50px;
}

.hotel-images {
  position: relative;
  flex: 1;
}

.hotel-img {
  width: 100%;
  border-radius: 16px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

.hotel-img.overlay {
  position: absolute;
  bottom: -40px;
  right: -40px;
  width: 55%;
  border: 6px solid #fff;
  border-radius: 16px;
}

.hotel-text {
  flex: 1;
  direction: rtl;
  text-align: right;
}

.hotel-text h2 {
  color: #2e4838;
  font-size: 32px;
  margin-bottom: 20px;
}

.hotel-text p {
  color: #555;
  line-height: 1.8;
  margin-bottom: 25px;
}

.hotel-text ul {
  list-style: none;
  padding: 0;
  margin-bottom: 30px;
}

.hotel-text ul li {
  margin-bottom: 10px;
  font-size: 16px;
  color: #333;
}

.btn {
  display: inline-block;
  background: #4CAF50;
  color: white;
  padding: 12px 24px;
  border-radius: 8px;
  text-decoration: none;
  transition: 0.3s;
}

.btn:hover {
  background: #3c8c40;
}






</style>


	<link rel="icon" href="" sizes="32x32">
<link rel="icon" href="" sizes="192x192">
<link rel="apple-touch-icon" href="">
<meta name="msapplication-TileImage" content="">

{{-- <script type="application/ld+json">
 json_encode([
    "@context" => "https://schema.org",
    "@type" => "LocalBusiness",
    "name" => "مضياف لتنسيق الحدائق",
    "image" => asset($setting->logo ?? 'img/default.png'),
    "@id" => "https://mudyaf.sa/",
    "url" => "https://mudyaf.sa/",
    "telephone" => "+966500000000",
    "address" => [
        "@type" => "PostalAddress",
        "streetAddress" => "الرياض",
        "addressLocality" => "الرياض",
        "addressRegion" => "منطقة الرياض",
        "addressCountry" => "SA"
    ],
    "geo" => [
        "@type" => "GeoCoordinates",
        "latitude" => 24.7136,
        "longitude" => 46.6753
    ],
    "openingHoursSpecification" => [
        [
            "@type" => "OpeningHoursSpecification",
            "dayOfWeek" => ["Sunday","Monday","Tuesday","Wednesday","Thursday"],
            "opens" => "08:00",
            "closes" => "18:00"
        ]
    ],
    "description" => "مضياف شركة متخصصة في تنسيق الحدائق وتصميم المسطحات الخضراء وشبكات الري والزراعة التجميلية في السعودية.",
    "priceRange" => "$$"
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
</script>
 --}}

@stack('styles')

</head>
