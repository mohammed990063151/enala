@php
    $isEn = app()->getLocale() === 'en';
    $siteName = $isEn ? ($setting->name_en ?? 'TreeLine') : ($setting->name ?? 'TreeLine');

    $seo = \App\Models\SeoSetting::where('page', 'Home')->first();
    $pageTitle = $seo->title
        ?? ('TreeLine | ' . ($isEn ? 'Nurturing The Nature' : 'نحتضن الطبيعة'));
    $pageDesc = $seo->description
        ?? ($isEn
            ? 'TreeLine — a regenerative landscape studio. Wander through a night valley of flowers that grows as you move.'
            : 'تري لاين — استوديو للمناظر الطبيعية المستدامة. تجوّل في وادٍ ليلي من الزهور ينمو مع حركتك.');

    $cmsTitle = null;
    if ($section ?? null) {
        $cmsTitle = $isEn
            ? ($section->title_en ?: $section->title)
            : ($section->title ?: $section->title_en);
    }
    if ($section && $section->relationLoaded('media') && $section->media->count()) {
        $m = $section->media->first();
        $cmsTitle = $isEn
            ? ($m->title_en ?: $m->title ?: $cmsTitle)
            : ($m->title ?: $m->title_en ?: $cmsTitle);
    }

    $headline = $cmsTitle ?: ($isEn ? 'Grown, not built.' : 'نحتضن الطبيعة');
    $cap = $isEn
        ? 'Rooted in nature.<br>Built for what’s next.'
        : 'متجذّرون في الطبيعة.<br>نصمّم لما هو قادم.';
    $btnText = $isEn
        ? (($section->button_text_en ?? null) ?: "Let's talk")
        : (($section->button_text ?? null) ?: 'تواصل معنا');
    $scrollText = $isEn ? 'Scroll to wander' : 'مرّر للاستكشاف';
    $soundLabel = $isEn ? 'Ambient sound' : 'الصوت المحيطي';
    $goLabel = $isEn ? 'See our work' : 'شاهد أعمالنا';
    $langLabel = $isEn ? 'AR' : 'EN';
    $langHref = route('switch.language', $isEn ? 'ar' : 'en');
@endphp
<!doctype html>
<html lang="{{ $isEn ? 'en' : 'ar' }}" dir="{{ $isEn ? 'ltr' : 'rtl' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDesc }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Antonio:wght@400&family=Manrope:wght@400;500&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
@php $siteLogo = file_exists(public_path('images/treeline-logo.png')) ? 'images/treeline-logo.png' : ($setting->logo ?? null); @endphp
@if($siteLogo)<link rel="icon" href="{{ asset($siteLogo) }}">@endif
<style>
:root{--u:min(calc(100vw/1600),calc(100vh/900));--cream:#f5efe2;--ink:#151510;--lime:#97C922}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;background:#000;overflow:hidden}
body{color:var(--cream);font-family:Manrope,system-ui,sans-serif;-webkit-font-smoothing:antialiased}
html[lang=ar] body{font-family:Tajawal,Manrope,system-ui,sans-serif}
a{color:inherit;text-decoration:none}
button{font:inherit;color:inherit;background:none;border:0;cursor:pointer}
#valley{position:fixed;inset:0;background:#03060a}
.js-canvas-container{position:absolute;inset:0;z-index:1}
.js-canvas-container canvas{display:block;width:100%!important;height:100%!important}
.lil-gui{display:none!important}
.ui{position:fixed;inset:0;z-index:2;pointer-events:none;opacity:0;transition:opacity 1.6s ease}
.ui.on{opacity:1}
.ui a,.ui button{pointer-events:auto}
header{position:absolute;left:0;right:0;top:0;display:flex;align-items:center;justify-content:space-between;padding:calc(24*var(--u)) calc(44*var(--u)) 0;gap:16px}
.logo{font-size:calc(26*var(--u));font-weight:500;letter-spacing:-.02em}
html[lang=ar] .logo{font-weight:800}
nav{display:flex;align-items:center;gap:calc(36*var(--u));font-size:calc(14.5*var(--u));font-weight:500}
html[lang=en] nav{gap:calc(44*var(--u));letter-spacing:.16em;text-transform:uppercase}
html[lang=ar] nav{letter-spacing:.04em}
nav a:not(.pill){transition:opacity .2s}nav a:not(.pill):hover{opacity:.6}
.pill{display:inline-flex;align-items:center;height:calc(46*var(--u));padding:0 calc(26*var(--u));border-radius:99px;background:var(--cream);color:var(--ink);transition:transform .25s,background .25s}
.pill:hover{transform:translateY(-1px);background:var(--lime)}
.hero{position:absolute;left:0;right:0;top:50%;transform:translateY(-46%);display:flex;flex-direction:column;align-items:center;text-align:center;padding:0 20px}
h1{font:400 calc(120*var(--u))/.92 Antonio,"Arial Narrow",sans-serif;letter-spacing:-.012em;white-space:nowrap}
html[lang=ar] h1{font:800 calc(88*var(--u))/.95 Tajawal,Antonio,sans-serif;white-space:normal;max-width:12ch;letter-spacing:0}
.cap{margin-top:calc(48*var(--u));font-size:calc(20*var(--u));line-height:1.35;opacity:.92}
html[lang=ar] .cap{margin-top:calc(36*var(--u));line-height:1.5}
.go{display:grid;place-items:center;margin-top:calc(34*var(--u));width:calc(58*var(--u));height:calc(58*var(--u));border:1.5px solid var(--cream);border-radius:50%;transition:background .3s,color .3s,border-color .3s}
.go:hover{background:var(--cream);color:var(--ink)}
.go svg{width:calc(22*var(--u));height:calc(22*var(--u));fill:none;stroke:currentColor;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}
html[dir=rtl] .go svg{transform:scaleX(-1)}
.corner{position:absolute;inset-inline-end:calc(44*var(--u));bottom:calc(44*var(--u));display:flex;align-items:center;gap:calc(18*var(--u));font-size:calc(12.5*var(--u));font-weight:500}
html[lang=en] .corner{letter-spacing:.16em;text-transform:uppercase}
.corner i{width:1px;height:calc(26*var(--u));background:rgba(245,239,226,.45)}
.sound{display:grid;place-items:center;width:calc(28*var(--u));height:calc(28*var(--u))}
.sound svg{width:100%;height:100%;fill:none;stroke:currentColor;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
.sound .w{transition:opacity .3s}.sound[aria-pressed=false] .w{opacity:0}
.sound[aria-pressed=true] .x{opacity:0}
.lang{position:absolute;inset-inline-start:calc(44*var(--u));bottom:calc(44*var(--u));font-size:calc(13*var(--u));font-weight:700;letter-spacing:.08em;opacity:.85;transition:opacity .2s}
.lang:hover{opacity:1}
.loader{position:fixed;inset:0;z-index:3;display:grid;place-items:center;background:#000;transition:opacity 1s ease;pointer-events:none}
.loader.gone{opacity:0}
.loader span{width:calc(9*var(--u));height:calc(9*var(--u));min-width:6px;min-height:6px;border-radius:50%;background:var(--cream);animation:pulse 1.2s ease-in-out infinite}
@keyframes pulse{50%{transform:scale(.4);opacity:.4}}
a:focus-visible,button:focus-visible{outline:2px solid var(--cream);outline-offset:3px}
@media (max-width:820px){
  :root{--u:1px}
  header{padding:max(14px,env(safe-area-inset-top)) max(16px,env(safe-area-inset-right)) 0 max(16px,env(safe-area-inset-left))}
  nav a:not(.pill){display:none}
  .pill{height:40px;padding:0 18px;font-size:12px;min-height:40px}
  .hero{left:16px;right:16px;padding:0 4px}
  h1{font-size:clamp(48px,13vw,78px);white-space:normal;line-height:1}
  html[lang=ar] h1{font-size:clamp(36px,10vw,58px);max-width:11ch}
  .cap{font-size:16px;line-height:1.45;max-width:28ch}
  .go{width:52px;height:52px;margin-top:28px}
  .corner,.lang{bottom:max(22px,env(safe-area-inset-bottom));font-size:11px}
  .corner{inset-inline-end:max(16px,env(safe-area-inset-right))}
  .lang{inset-inline-start:max(16px,env(safe-area-inset-left))}
}
@media (max-width:390px){
  h1{font-size:clamp(40px,12vw,56px)}
  html[lang=ar] h1{font-size:clamp(32px,9.5vw,48px)}
  .cap{font-size:14.5px}
  .logo{font-size:20px}
  .pill{height:36px;padding:0 14px;font-size:11px}
}
@media (max-height:700px) and (max-width:820px){
  .hero{transform:translateY(-40%)}
  .cap{margin-top:24px}
  .go{margin-top:20px;width:46px;height:46px}
}
@media (prefers-reduced-motion:reduce){.loader span{animation:none}}
</style>
</head>
<body>
<div id="valley" aria-hidden="true"><div class="js-canvas-container"></div></div>
<div class="ui" id="ui">
  <header>
    <a class="logo" href="{{ url('/') }}" aria-label="{{ $siteName }}">{{ $siteName }}</a>
    <nav aria-label="{{ $isEn ? 'Main' : 'القائمة' }}">
      <a href="{{ route('projects.items') }}">{{ $isEn ? 'Work' : 'أعمالنا' }}</a>
      <a href="{{ route('frontend.about-us') }}">{{ $isEn ? 'About' : 'من نحن' }}</a>
      <a href="{{ route('frontend.services') }}">{{ $isEn ? 'Services' : 'خدماتنا' }}</a>
      <a class="pill" href="{{ route('pag.contact') }}">{{ $btnText }}</a>
    </nav>
  </header>
  <section class="hero">
    <h1>{{ $headline }}</h1>
    <p class="cap">{!! $cap !!}</p>
    <a class="go" href="{{ route('projects.items') }}" id="go" aria-label="{{ $goLabel }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg>
    </a>
  </section>
  <a class="lang" href="{{ $langHref }}">{{ $langLabel }}</a>
  <div class="corner">
    <span>{{ $scrollText }}</span><i></i>
    <button class="sound" id="sound" aria-pressed="false" aria-label="{{ $soundLabel }}">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M4 9.5v5h3.5L12 18V6L7.5 9.5Z"/>
        <path class="w" d="M15.5 9a4 4 0 0 1 0 6M18 6.5a7.5 7.5 0 0 1 0 11"/>
        <path class="x" d="m16 10 4 4m0-4-4 4"/>
      </svg>
    </button>
  </div>
</div>
<div class="loader" id="loader"><span></span></div>
@php
    $valleyBase = rtrim(asset('assets/valley'), '/');
    $valleyScripts = [
        'engine/static/chunks/webpack-a76c04a7ba9aa4ef.js',
        'engine/static/chunks/fd9d1056-76aadce26f555392.js',
        'engine/static/chunks/123-3b7f3df3cc5866d7.js',
        'engine/static/chunks/450-96e2a31dde902aa5.js',
        'engine/static/chunks/567-6466d5cc81546a43.js',
        'engine/static/chunks/340-4c85e05b44fc7370.js',
        'engine/static/chunks/15-91b52fecfdd8e21a.js',
        'engine/static/chunks/780-35f43a00462f78e8.js',
        'engine/static/chunks/419-c9aec889e32d9e7b.js',
        'engine/static/chunks/131-8efcfd03f067c029.js',
        'engine/static/chunks/app/layout-681f1a9fe4dd4628.js',
        'engine/static/chunks/4b5b508e-6dceef0b9f02cb18.js',
        'engine/static/chunks/8-5234b317a5794281.js',
        'engine/static/chunks/785-3ec288b614fa287f.js',
        'engine/static/chunks/b536a0f1-51636bd4ac051d8f.js',
        'engine/static/chunks/596-40a806be0d0d2bb3.js',
        'engine/static/chunks/app/page-4c279de0997d388f.js',
    ];
@endphp
<script>
(function () {
  var scripts = @json(array_map(fn ($s) => $valleyBase . '/' . $s, $valleyScripts));

  var introShown = false;
  function showUi() {
    if (introShown) return;
    introShown = true;
    var loader = document.getElementById('loader');
    var ui = document.getElementById('ui');
    if (loader) loader.classList.add('gone');
    if (ui) ui.classList.add('on');
  }

  setTimeout(showUi, 10000);

  function loadScript(src) {
    return new Promise(function (resolve, reject) {
      var s = document.createElement('script');
      s.src = src;
      s.async = false;
      s.onload = resolve;
      s.onerror = function () { reject(new Error('Failed: ' + src)); };
      document.body.appendChild(s);
    });
  }

  scripts.reduce(function (chain, src) {
    return chain.then(function () { return loadScript(src); });
  }, Promise.resolve()).then(function () {
    if (!self.webpackChunk_N_E) throw new Error('Webpack runtime missing');
    self.webpackChunk_N_E.push([[90001], {}, function (r) { window.__req = r; }]);
    __req(889);
    if (!window.__GE) throw new Error('Valley module failed to expose __GE');
    var Valley = window.__GE.et();
    var audioStore = window.__GE.Y();
    var valley = new Valley(
      document.getElementById('valley'),
      function () {
        document.getElementById('loader').classList.add('gone');
        setTimeout(showUi, 900);
      },
      showUi
    );
    audioStore().initAudio();
    var sound = document.getElementById('sound');
    sound.onclick = function () {
      var s = audioStore();
      if (!s.isInitialized) return;
      var muted = s.toggleMute();
      sound.setAttribute('aria-pressed', String(!muted));
    };
    var go = document.getElementById('go');
    go.addEventListener('pointerenter', function () { valley.startHoverTransition(); });
    go.addEventListener('pointerleave', function () { valley.stopHoverTransition(); });
  }).catch(function (err) {
    console.error(err);
    showUi();
  });
})();
</script>
</body>
</html>
