/**
 * TreeLine home — night valley hero (original WebGL scene).
 */
(function () {
  'use strict';

  var hero = document.getElementById('fhHero');
  if (!hero || typeof THREE === 'undefined') {
    // Load three then boot
    if (hero && typeof THREE === 'undefined') {
      var s = document.createElement('script');
      s.src = 'https://unpkg.com/three@0.154.0/build/three.min.js';
      s.onload = boot;
      document.head.appendChild(s);
    }
    return;
  }
  boot();

  function boot() {
    var canvas = document.getElementById('fhCanvas');
    var loader = document.getElementById('fhLoader');
    var ui = document.getElementById('fhUi');
    var go = document.getElementById('fhGo');
    var soundBtn = document.getElementById('fhSound');
    if (!canvas) return;

    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var COUNT = reduced ? 4000 : 12000;

    function hash(n) {
      var x = Math.sin(n * 127.1) * 43758.5453;
      return x - Math.floor(x);
    }
    function noise2(x, y) {
      var xi = Math.floor(x), yi = Math.floor(y);
      var xf = x - xi, yf = y - yi;
      var u = xf * xf * (3 - 2 * xf);
      var v = yf * yf * (3 - 2 * yf);
      var a = hash(xi + yi * 57);
      var b = hash(xi + 1 + yi * 57);
      var c = hash(xi + (yi + 1) * 57);
      var d = hash(xi + 1 + (yi + 1) * 57);
      return a * (1 - u) * (1 - v) + b * u * (1 - v) + c * (1 - u) * v + d * u * v;
    }
    function fbm(x, y) {
      var val = 0, a = 0.5, f = 1;
      for (var i = 0; i < 5; i++) {
        val += a * noise2(x * f, y * f);
        f *= 2.03;
        a *= 0.5;
      }
      return val;
    }

    function makeSprite(kind) {
      var c = document.createElement('canvas');
      c.width = c.height = 64;
      var g = c.getContext('2d');
      if (kind === 'flower') {
        var grd = g.createRadialGradient(32, 32, 2, 32, 32, 28);
        grd.addColorStop(0, 'rgba(255,250,230,1)');
        grd.addColorStop(0.25, 'rgba(255,190,120,0.95)');
        grd.addColorStop(0.55, 'rgba(255,110,160,0.75)');
        grd.addColorStop(1, 'rgba(80,40,120,0)');
        g.fillStyle = grd;
        g.beginPath();
        g.arc(32, 32, 28, 0, Math.PI * 2);
        g.fill();
      } else if (kind === 'leaf') {
        g.fillStyle = 'rgba(90,210,130,0.85)';
        g.beginPath();
        g.moveTo(32, 8);
        g.quadraticCurveTo(52, 32, 32, 56);
        g.quadraticCurveTo(12, 32, 32, 8);
        g.fill();
      } else {
        var d = g.createRadialGradient(32, 32, 0, 32, 32, 28);
        d.addColorStop(0, 'rgba(255,255,255,0.9)');
        d.addColorStop(1, 'rgba(255,255,255,0)');
        g.fillStyle = d;
        g.beginPath();
        g.arc(32, 32, 28, 0, Math.PI * 2);
        g.fill();
      }
      return new THREE.CanvasTexture(c);
    }

    /* Audio */
    var audio = (function () {
      var ctx, filter, master, muted = true, ready = false;
      return {
        get isInitialized() { return ready; },
        initAudio: function () {
          if (ready) return;
          ctx = new (window.AudioContext || window.webkitAudioContext)();
          master = ctx.createGain();
          master.gain.value = 0;
          filter = ctx.createBiquadFilter();
          filter.type = 'lowpass';
          filter.frequency.value = 1800;
          filter.connect(master);
          master.connect(ctx.destination);
          [110, 165, 220, 330].forEach(function (f, i) {
            var o = ctx.createOscillator();
            var g = ctx.createGain();
            o.type = i % 2 ? 'sine' : 'triangle';
            o.frequency.value = f;
            g.gain.value = 0.03 + i * 0.008;
            o.connect(g);
            g.connect(filter);
            o.start();
          });
          ready = true;
        },
        toggleMute: function () {
          if (!ready) return true;
          if (ctx.state === 'suspended') ctx.resume();
          muted = !muted;
          var now = ctx.currentTime;
          master.gain.cancelScheduledValues(now);
          master.gain.setValueAtTime(master.gain.value, now);
          master.gain.linearRampToValueAtTime(muted ? 0 : 0.5, now + 0.8);
          return muted;
        },
        setHoverMuffle: function (t) {
          if (!ready) return;
          filter.frequency.value = 1800 - t * 1400;
        }
      };
    })();

    var renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setClearColor(0x000000, 0);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;

    var scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x050810, 0.008);
    var camera = new THREE.PerspectiveCamera(48, 1, 0.1, 200);

    var pts = [];
    for (var i = 0; i < 24; i++) {
      var tt = i / 23;
      pts.push(new THREE.Vector3(
        Math.sin(tt * Math.PI * 2.2) * (6 + tt * 4),
        2.2 + Math.sin(tt * Math.PI * 3) * 0.9 + tt * 1.2,
        22 - tt * 38
      ));
    }
    var camPath = new THREE.CatmullRomCurve3(pts);
    camPath.tension = 0.35;

    var positions = new Float32Array(COUNT * 3);
    var seeds = new Float32Array(COUNT);
    var kinds = new Float32Array(COUNT);
    var phases = new Float32Array(COUNT);
    for (var j = 0; j < COUNT; j++) {
      var rx = (hash(j * 3.1) - 0.5) * 48;
      var rz = (hash(j * 7.7) - 0.5) * 48;
      var ry = fbm(rx * 0.06 + 10, rz * 0.06) * 3.5 - 0.6 + hash(j * 1.9) * 0.4;
      positions[j * 3] = rx;
      positions[j * 3 + 1] = ry;
      positions[j * 3 + 2] = rz;
      seeds[j] = hash(j * 13.3);
      kinds[j] = hash(j * 2.2) > 0.62 ? 1 : 0;
      phases[j] = hash(j * 5.5) * Math.PI * 2;
    }
    var geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geo.setAttribute('aSeed', new THREE.BufferAttribute(seeds, 1));
    geo.setAttribute('aKind', new THREE.BufferAttribute(kinds, 1));
    geo.setAttribute('aPhase', new THREE.BufferAttribute(phases, 1));

    var mat = new THREE.ShaderMaterial({
      transparent: true,
      depthWrite: false,
      blending: THREE.AdditiveBlending,
      uniforms: {
        uTime: { value: 0 },
        uHover: { value: 0 },
        uMouse: { value: new THREE.Vector2(0, 0) },
        uRes: { value: new THREE.Vector2(1, 1) },
        uFlower: { value: makeSprite('flower') },
        uLeaf: { value: makeSprite('leaf') },
        uCamPos: { value: new THREE.Vector3() }
      },
      vertexShader: [
        'attribute float aSeed; attribute float aKind; attribute float aPhase;',
        'uniform float uTime; uniform float uHover; uniform vec2 uMouse; uniform vec2 uRes; uniform vec3 uCamPos;',
        'varying float vGlow; varying float vKind; varying float vAlpha;',
        'void main(){',
        'vKind=aKind; vec3 p=position;',
        'p.x+=sin(uTime*(0.6+aSeed)+aPhase)*0.08;',
        'p.y+=sin(uTime*0.4+aPhase)*0.05;',
        'vec3 dir=normalize(p-uCamPos+vec3(aSeed-0.5,0.4,aPhase*0.1));',
        'p+=dir*uHover*(1.2+aSeed*3.5);',
        'vec4 mv=modelViewMatrix*vec4(p,1.0); vec4 clip=projectionMatrix*mv;',
        'vec2 ndc=clip.xy/clip.w; vec2 screen=ndc*0.5+0.5; vec2 mouseUV=uMouse*0.5+0.5;',
        'vec2 d=(screen-mouseUV)*vec2(uRes.x/uRes.y,1.0); float dist=length(d);',
        'float push=smoothstep(0.35,0.0,dist)*(1.0-uHover*0.3);',
        'mv.xy+=normalize(d+0.0001)*push*0.55; vGlow=push;',
        'float camDist=length(p-uCamPos);',
        'float bloom=smoothstep(28.0,4.0,camDist); float leafGrow=smoothstep(35.0,12.0,camDist);',
        'float sizeBase=mix(bloom,leafGrow*0.7,aKind);',
        'float size=(42.0+aSeed*55.0)*max(sizeBase,0.22)*(1.0+push*1.6)*mix(1.0,0.35+aSeed,uHover);',
        'gl_PointSize=clamp(size*(450.0/max(-mv.z,0.1)),2.0,180.0);',
        'vAlpha=mix(bloom,leafGrow,aKind)*(0.55+vGlow*0.8)*mix(1.0,0.85,uHover);',
        'gl_Position=projectionMatrix*mv;',
        '}'
      ].join('\n'),
      fragmentShader: [
        'uniform sampler2D uFlower; uniform sampler2D uLeaf;',
        'varying float vGlow; varying float vKind; varying float vAlpha;',
        'void main(){',
        'vec4 tex=mix(texture2D(uFlower,gl_PointCoord),texture2D(uLeaf,gl_PointCoord),step(0.5,vKind));',
        'if(tex.a<0.04) discard;',
        'vec3 col=tex.rgb+vec3(0.35,0.2,0.45)*vGlow;',
        'col*=0.85+vGlow*1.4;',
        'gl_FragColor=vec4(col,tex.a*vAlpha);',
        '}'
      ].join('\n')
    });
    scene.add(new THREE.Points(geo, mat));

    var progress = 0.02, targetProgress = 0.02, hover = 0, hoverTarget = 0;
    var mouse = new THREE.Vector2(), smoothMouse = new THREE.Vector2();
    var clock = new THREE.Clock();
    var introShown = false;

    function resize() {
      var rect = hero.getBoundingClientRect();
      var w = Math.max(1, rect.width), h = Math.max(1, rect.height);
      renderer.setSize(w, h, false);
      camera.aspect = w / h;
      camera.updateProjectionMatrix();
      mat.uniforms.uRes.value.set(w, h);
    }
    resize();
    window.addEventListener('resize', resize);

    hero.addEventListener('pointermove', function (e) {
      var rect = hero.getBoundingClientRect();
      mouse.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
      mouse.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
    });

    hero.addEventListener('wheel', function (e) {
      e.preventDefault();
      targetProgress = Math.max(0, Math.min(0.98, targetProgress + e.deltaY * 0.00022));
    }, { passive: false });

    var touchY = 0;
    hero.addEventListener('touchstart', function (e) { touchY = e.touches[0].clientY; }, { passive: true });
    hero.addEventListener('touchmove', function (e) {
      var y = e.touches[0].clientY;
      targetProgress = Math.max(0, Math.min(0.98, targetProgress + (touchY - y) * 0.0044));
      touchY = y;
    }, { passive: true });

    if (go) {
      go.addEventListener('pointerenter', function () { hoverTarget = 1; });
      go.addEventListener('pointerleave', function () { hoverTarget = 0; });
    }
    if (soundBtn) {
      soundBtn.addEventListener('click', function () {
        audio.initAudio();
        var muted = audio.toggleMute();
        soundBtn.setAttribute('aria-pressed', String(!muted));
      });
    }

    canvas.classList.add('is-ready');
    if (loader) setTimeout(function () { loader.classList.add('is-gone'); }, 400);
    audio.initAudio();

    function frame() {
      var dt = Math.min(clock.getDelta(), 0.05);
      var t = clock.elapsedTime;
      hover += (hoverTarget - hover) * Math.min(1, dt * 2.2);
      audio.setHoverMuffle(hover);
      if (hover < 0.85) targetProgress = Math.min(0.98, targetProgress + 0.000018 * 60 * dt * 60 * (1 - hover));
      var prev = progress;
      progress += (targetProgress - progress) * Math.min(1, dt * (hover > 0.01 ? 1.5 : 2.8));
      if (hover > 0.2) progress += (prev - progress) * hover * 0.65;

      var pathT = progress;
      var pos = camPath.getPointAt(pathT);
      var look = camPath.getPointAt(Math.min(pathT + 0.02, 1));
      smoothMouse.lerp(mouse, 1 - Math.pow(0.001, dt));
      camera.position.copy(pos);
      camera.position.x += -smoothMouse.x * 0.18;
      camera.position.y += smoothMouse.y * 0.12;
      camera.lookAt(look.x - smoothMouse.x * 0.35, look.y + smoothMouse.y * 0.2, look.z);

      mat.uniforms.uTime.value = t;
      mat.uniforms.uHover.value = hover;
      mat.uniforms.uMouse.value.copy(smoothMouse);
      mat.uniforms.uCamPos.value.copy(camera.position);
      renderer.render(scene, camera);

      if (!introShown && t > 1.0) {
        introShown = true;
        if (ui) ui.classList.add('is-on');
      }
      requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  }
})();
