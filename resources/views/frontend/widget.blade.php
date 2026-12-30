{{-- =========================================================================
     Anthesis Seasonal Campaigns — Config-Driven Festive Animation & Modal
     ========================================================================= --}}
@php
    $primary = $payload['colors']['primary'] ?? '#9e2a2b';
    $accent = $payload['colors']['accent'] ?? '#2d5f3f';
    $modal = $payload['modal'];
    $effects = $payload['effects'];
    $assets = $payload['assets'];
@endphp

<style>
    :root {
        --sc-primary: {{ $primary }};
        --sc-accent: {{ $accent }};
    }
    .sc-logo-badge {
        position: absolute;
        top: -12px;
        left: -6px;
        width: 28px;
        height: auto;
        transform: rotate(-16deg);
        pointer-events: none;
        z-index: 5;
        filter: drop-shadow(0 2px 4px rgba(15, 23, 42, 0.18));
        transition: all 0.25s ease;
    }
    .sc-header-corner {
        position: absolute;
        top: 6px;
        right: 18px;
        width: 44px;
        height: auto;
        pointer-events: none;
        z-index: 5;
        filter: drop-shadow(0 3px 6px rgba(15, 23, 42, 0.16));
        transition: all 0.25s ease;
    }
    .sc-star-cluster {
        position: fixed;
        top: 0;
        width: 220px;
        height: 245px;
        pointer-events: none;
        z-index: 998;
        overflow: visible;
    }
    .sc-star-cluster.left { left: 0; }
    .sc-star-cluster.right { right: 0; }
    .sc-star-cluster svg { width: 100%; height: 100%; overflow: visible; display: block; }
    .sc-star-drop {
        transform-box: fill-box;
        transform-origin: top center;
        animation: sc-star-sway 4.5s ease-in-out infinite alternate;
    }
    .sc-star-drop.s2 { animation-duration: 5.3s; animation-direction: alternate-reverse; }
    .sc-star-drop.s3 { animation-duration: 4.1s; }
    .sc-star-drop.s4 { animation-duration: 5.8s; animation-direction: alternate-reverse; }
    .sc-star-glow { animation: sc-star-twinkle 2.2s ease-in-out infinite alternate; }
    .sc-star-glow.g2 { animation-delay: 0.7s; }
    .sc-star-glow.g3 { animation-delay: 1.3s; }

    @keyframes sc-star-sway {
        0% { transform: rotate(-1.8deg); }
        100% { transform: rotate(1.8deg); }
    }
    @keyframes sc-star-twinkle {
        0% { opacity: 0.78; filter: drop-shadow(0 0 4px rgba(245, 158, 11, 0.55)); }
        100% { opacity: 1; filter: drop-shadow(0 0 11px rgba(245, 158, 11, 0.95)); }
    }
    @media (max-width: 1320px) { .sc-star-cluster { display: none; } }
    @media (max-width: 576px) {
        .sc-logo-badge { width: 22px; top: -9px; left: -4px; }
        .sc-header-corner { width: 32px; top: 4px; right: 10px; }
    }

    #sc-particle-canvas {
        position: fixed;
        inset: 0;
        width: 100vw;
        height: 100vh;
        pointer-events: none;
        z-index: 9990;
    }

    #sc-flyover-el {
        position: fixed;
        top: 0;
        left: 0;
        width: 620px;
        height: auto;
        pointer-events: none;
        z-index: 9996;
        display: none;
        will-change: transform;
        backface-visibility: visible;
        -webkit-backface-visibility: visible;
        filter: drop-shadow(0 16px 32px rgba(15, 23, 42, 0.35));
    }
    @media (max-width: 768px) { #sc-flyover-el { width: 360px; } }

    .sc-sparkle {
        position: fixed;
        pointer-events: none;
        z-index: 9995;
        border-radius: 50%;
        animation: sc-sparkle-fade 0.9s ease-out forwards;
    }
    @keyframes sc-sparkle-fade {
        0% { opacity: 1; transform: scale(1) translateY(0); }
        100% { opacity: 0; transform: scale(0.2) translateY(14px); }
    }

    #sc-offer-overlay {
        position: fixed;
        inset: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(8, 11, 20, 0.58);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
        z-index: 9997;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        transition: opacity 0.35s ease;
    }
    #sc-offer-overlay.show {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        opacity: 1;
    }

    .sc-tossed-item {
        position: fixed;
        top: 0;
        left: 0;
        width: 115px;
        height: auto;
        pointer-events: none;
        z-index: 9998;
        will-change: transform, opacity;
        filter: drop-shadow(0 14px 26px rgba(15, 23, 42, 0.35));
    }
    @media (max-width: 768px) { .sc-tossed-item { width: 82px; } }

    #sc-gift-box-wrap {
        position: fixed;
        left: 0;
        top: 0;
        width: 175px;
        z-index: 9998;
        display: none;
        cursor: pointer;
        text-align: center;
        will-change: transform, opacity;
        pointer-events: auto;
        filter: drop-shadow(0 18px 34px rgba(15, 23, 42, 0.42));
    }
    #sc-gift-box-wrap img { width: 100%; height: auto; display: block; transform-origin: center bottom; }
    #sc-gift-box-wrap.shake img { animation: sc-gift-shake 0.42s cubic-bezier(0.36, 0.07, 0.19, 0.97) infinite; }
    @keyframes sc-gift-shake {
        0%, 100% { transform: rotate(0deg) scale(1, 1); }
        20% { transform: rotate(-7deg) scale(1.04, 0.96); }
        45% { transform: rotate(7deg) scale(0.97, 1.05); }
        70% { transform: rotate(-5deg) scale(1.03, 0.97); }
    }
    #sc-gift-box-wrap.burst {
        transform-origin: center center;
        opacity: 0 !important;
        transition: opacity 0.28s ease, filter 0.28s ease;
        filter: drop-shadow(0 0 40px rgba(251, 191, 36, 0.9));
    }

    .sc-offer-card {
        position: relative;
        width: 100%;
        max-width: 470px;
        margin: 0 auto;
        background: linear-gradient(155deg, #ffffff 0%, #fff8f5 55%, #f3f9f4 100%);
        border: 2px solid rgba(158, 42, 43, 0.22);
        border-radius: 26px;
        padding: 24px 26px 22px;
        text-align: center;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.38), inset 0 1px 0 #ffffff;
        transform: scale(0.72) translateY(20px);
        opacity: 0;
        overflow: hidden;
        transition: transform 0.48s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.35s ease;
    }
    .sc-offer-card::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 160px;
        height: 160px;
        background: radial-gradient(circle, rgba(158, 42, 43, 0.14) 0%, transparent 70%);
        pointer-events: none;
    }
    .sc-offer-card::after {
        content: '';
        position: absolute;
        bottom: -60px;
        left: -60px;
        width: 160px;
        height: 160px;
        background: radial-gradient(circle, rgba(45, 95, 63, 0.14) 0%, transparent 70%);
        pointer-events: none;
    }
    #sc-offer-overlay.card-open .sc-offer-card {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
    .sc-close-btn {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(15, 23, 42, 0.1);
        background: rgba(255, 255, 255, 0.9);
        color: #334155;
        font-size: 18px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        z-index: 2;
    }
    .sc-close-btn:hover { background: var(--sc-primary); color: #ffffff; border-color: var(--sc-primary); }
    .sc-ribbon-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--sc-accent);
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 6px 15px;
        border-radius: 999px;
        margin-bottom: 12px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.18);
    }
    .sc-discount-big {
        font-size: 32px;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.02em;
        color: var(--sc-primary);
        margin: 2px 0 6px;
    }
    .sc-offer-title {
        font-size: 16px;
        font-weight: 700;
        color: #1a2e1a;
        margin-bottom: 12px;
    }
    .sc-offer-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        margin-bottom: 16px;
        text-align: left;
    }
    .sc-offer-item {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.1);
        border-radius: 12px;
        padding: 9px 11px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .sc-offer-num {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: var(--sc-primary);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .sc-offer-item strong { display: block; font-size: 13px; font-weight: 800; color: #1a2e1a; line-height: 1.25; }
    .sc-offer-item span { display: block; font-size: 11.5px; color: #55685a; line-height: 1.3; margin-top: 2px; }
    @media (max-width: 480px) { .sc-offer-list { grid-template-columns: 1fr; } }
    .sc-coupon-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1.5px dashed var(--sc-primary);
        color: var(--sc-primary);
        border-radius: 10px;
        padding: 6px 14px;
        font-weight: 800;
        font-size: 14px;
        letter-spacing: 0.08em;
        margin-bottom: 14px;
        cursor: pointer;
    }
    .sc-notice-box {
        font-size: 13px;
        font-weight: 700;
        color: var(--sc-accent);
        background: #eef7f0;
        border: 1px solid #cce3d2;
        border-radius: 10px;
        padding: 8px 12px;
        margin: 0 0 16px;
    }
    .sc-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 14px 22px;
        border-radius: 14px;
        background: var(--sc-primary);
        color: #ffffff !important;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.25);
        transition: transform 0.2s ease, opacity 0.2s ease;
    }
    .sc-cta-btn:hover { transform: translateY(-2px); opacity: 0.94; color: #ffffff !important; }
    .sc-later-link {
        display: inline-block;
        margin-top: 12px;
        font-size: 12.5px;
        color: #64748b;
        cursor: pointer;
        text-decoration: underline;
        background: none;
        border: none;
    }
    .sc-confetti {
        position: fixed;
        width: 9px;
        height: 9px;
        border-radius: 2px;
        z-index: 9999;
        pointer-events: none;
    }
</style>

@if($effects['particles'] && $effects['particle_type'] !== 'none')
    <canvas id="sc-particle-canvas" aria-hidden="true"></canvas>
@endif

@if($effects['flyover'] && !empty($assets['flyover']))
    <div id="sc-flyover-el" aria-hidden="true">
        <img src="{{ $assets['flyover'] }}" alt="Seasonal Campaign Animation" style="width:100%;height:auto;display:block;">
    </div>
@endif

@if($effects['flyover'] && !empty($assets['gift']))
    <div id="sc-gift-box-wrap" title="Click to open your seasonal gift!">
        <img src="{{ $assets['gift'] }}" alt="Gift Box">
        <div id="sc-gift-label" style="margin-top:6px;color:#fff;font-weight:700;font-size:13px;text-shadow:0 2px 10px rgba(0,0,0,0.75);opacity:0;transition:opacity 0.25s ease;">
            🎁 A Special Gift for You!
        </div>
    </div>
@endif

@if($effects['modal'])
<div id="sc-offer-overlay" role="dialog" aria-modal="true" aria-labelledby="sc-offer-heading">
    <div class="sc-offer-card">
        <button type="button" class="sc-close-btn" id="sc-close-btn" aria-label="Close offer">&times;</button>

        @if(!empty($modal['badge_text']))
            <div class="sc-ribbon-badge">{{ $modal['badge_text'] }}</div>
        @endif

        <div class="sc-discount-big">{{ $modal['title'] }}</div>

        @if(!empty($modal['subtitle']))
            <h3 class="sc-offer-title" id="sc-offer-heading">{{ $modal['subtitle'] }}</h3>
        @endif

        @if(!empty($modal['offers']))
            <div class="sc-offer-list">
                @foreach($modal['offers'] as $idx => $offer)
                    <div class="sc-offer-item">
                        <span class="sc-offer-num">{{ $idx + 1 }}</span>
                        <div>
                            <strong>{{ $offer['title'] }}</strong>
                            @if(!empty($offer['subtitle']))
                                <span>{{ $offer['subtitle'] }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if(!empty($modal['coupon_code']))
            <div>
                <button type="button" class="sc-coupon-pill" id="sc-copy-coupon" data-code="{{ $modal['coupon_code'] }}" title="Click to copy code">
                    <span>CODE: {{ $modal['coupon_code'] }}</span>
                    <small style="font-size:11px;opacity:0.75;">Copy</small>
                </button>
            </div>
        @endif

        @if(!empty($modal['notice']))
            <p class="sc-notice-box">{{ $modal['notice'] }}</p>
        @endif

        <a href="{{ $modal['cta_url'] }}" class="sc-cta-btn" id="sc-cta-btn">
            <span>🎁 {{ $modal['cta_text'] }}</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
        <button type="button" class="sc-later-link" id="sc-later-btn">{{ $modal['dismiss_text'] }}</button>
    </div>
</div>
@endif

<script>
(function() {
    var cfg = @json($payload);
    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function sendTrack(eventName) {
        if (!cfg.tracking || !cfg.tracking.enabled || !cfg.tracking.url) return;
        try {
            fetch(cfg.tracking.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': cfg.tracking.csrf_token || ''
                },
                body: JSON.stringify({ event: eventName }),
                keepalive: true
            }).catch(function() {});
        } catch (e) {}
    }

    function shouldShowOfferModal() {
        if (!cfg.effects.modal || !overlay) return false;
        if (cfg.is_preview || cfg.frequency === 'always') return true;
        var key = 'sc_seen_' + cfg.id;
        try {
            if (cfg.frequency === 'once_per_session') {
                if (sessionStorage.getItem(key)) return false;
                sessionStorage.setItem(key, '1');
                return true;
            }
            if (cfg.frequency === 'once_per_day') {
                var last = parseInt(localStorage.getItem(key) || '0', 10);
                if (Date.now() - last < 86400000) return false;
                localStorage.setItem(key, String(Date.now()));
                return true;
            }
        } catch (e) {}
        return true;
    }

    /* 1. Header & Corner Decorations */
    (function decorateSite() {
        if (cfg.effects.header_decor) {
            var logoLink = document.querySelector(cfg.selectors.logo);
            if (logoLink && !logoLink.querySelector('.sc-logo-badge')) {
                var logoStyle = window.getComputedStyle(logoLink);
                if (logoStyle.position === 'static') logoLink.style.position = 'relative';
                if (logoStyle.display === 'inline') logoLink.style.display = 'inline-block';
                var badge = document.createElement('div');
                badge.className = 'sc-logo-badge';
                badge.setAttribute('aria-hidden', 'true');
                if (cfg.preset === 'christmas') {
                    badge.innerHTML = '<svg viewBox="0 0 64 52" fill="none"><path d="M12 36 C16 14, 34 4, 52 16 C45 20, 46 32, 48 36 Z" fill="#c82333" stroke="#9e2a2b" stroke-width="1.5"/><circle cx="53" cy="17" r="6" fill="#fff" stroke="#e2e8f0" stroke-width="1.2"/><rect x="7" y="33" width="45" height="11" rx="5.5" fill="#fff" stroke="#e2e8f0" stroke-width="1.2"/></svg>';
                } else if (cfg.preset === 'new_year') {
                    badge.innerHTML = '<svg viewBox="0 0 40 40" fill="none"><polygon points="20,2 25,14 38,15 28,23 31,36 20,29 9,36 12,23 2,15 15,14" fill="#fbbf24" stroke="#b45309" stroke-width="1.5"/></svg>';
                } else {
                    badge.innerHTML = '<svg viewBox="0 0 40 40" fill="none"><path d="M20 35 C20 35 5 24 5 13.5 C5 8.5 9 5 13.5 5 C16.5 5 19 6.8 20 9.2 C21 6.8 23.5 5 26.5 5 C31 5 35 8.5 35 13.5 C35 24 20 35 20 35 Z" fill="' + cfg.colors.primary + '"/></svg>';
                }
                logoLink.appendChild(badge);
            }

            var headerEl = document.querySelector(cfg.selectors.header);
            if (headerEl) {
                var hStyle = window.getComputedStyle(headerEl);
                if (hStyle.position === 'static') headerEl.style.position = 'relative';
                if (hStyle.zIndex === 'auto' || parseInt(hStyle.zIndex, 10) < 999) headerEl.style.zIndex = '999';
                if (!headerEl.querySelector('.sc-header-corner')) {
                    var corner = document.createElement('div');
                    corner.className = 'sc-header-corner';
                    corner.setAttribute('aria-hidden', 'true');
                    corner.innerHTML = cfg.preset === 'christmas'
                        ? '<svg viewBox="0 0 64 36" fill="none"><path d="M30 18 Q18 6 4 14 Q12 22 6 28 Q20 26 30 18 Z" fill="#15803d" stroke="#166534" stroke-width="1.2"/><path d="M34 18 Q46 6 60 14 Q52 22 58 28 Q44 26 34 18 Z" fill="#16a34a" stroke="#15803d" stroke-width="1.2"/><circle cx="28" cy="18" r="4.5" fill="#c82333"/><circle cx="36" cy="18" r="4.5" fill="#9e2a2b"/><circle cx="32" cy="13" r="4.5" fill="#c82333"/></svg>'
                        : '';
                    if (corner.innerHTML) headerEl.appendChild(corner);
                }
            }
        }

        if (cfg.effects.corner_lights && !document.querySelector('.sc-star-cluster')) {
            var starColor = cfg.preset === 'christmas' ? '#fbbf24' : cfg.colors.primary;
            function buildClusterSVG(drops, wirePath) {
                var svgDrops = drops.map(function(d) {
                    var ledDots = '';
                    for (var ly = 22; ly < d.len - 20; ly += 26) {
                        ledDots += '<circle cx="' + d.x + '" cy="' + ly + '" r="2.6" fill="' + starColor + '" stroke="#b45309" stroke-width="0.7"/>';
                    }
                    var starEl = d.big
                        ? '<g class="sc-star-glow ' + d.g + '" transform="translate(' + d.x + ',' + d.len + ')"><polygon points="0,-20 5.8,-6.5 20,-6.5 8.8,2.5 13,17 0,8.5 -13,17 -8.8,2.5 -20,-6.5 -5.8,-6.5" fill="rgba(254, 240, 138, 0.28)" stroke="' + starColor + '" stroke-width="2.4" stroke-linejoin="round"/></g>'
                        : '<g class="sc-star-glow ' + d.g + '" transform="translate(' + d.x + ',' + d.len + ')"><polygon points="0,-11 3.2,-3.6 11,-3.6 4.8,1.4 7.2,9.2 0,4.6 -7.2,9.2 -4.8,1.4 -11,-3.6 -3.2,-3.6" fill="' + starColor + '" stroke="#b45309" stroke-width="1.1" stroke-linejoin="round"/></g>';
                    return '<g class="sc-star-drop ' + d.cls + '"><line x1="' + d.x + '" y1="0" x2="' + d.x + '" y2="' + (d.len - (d.big ? 19 : 10)) + '" stroke="#92400e" stroke-width="1.15" opacity="0.7"/>' + ledDots + starEl + '</g>';
                }).join('');
                return '<svg viewBox="0 0 220 245"><path d="' + wirePath + '" stroke="#78350f" stroke-width="1.5" fill="none" opacity="0.7"/>' + svgDrops + '</svg>';
            }
            var leftCluster = document.createElement('div');
            leftCluster.className = 'sc-star-cluster left';
            leftCluster.setAttribute('aria-hidden', 'true');
            leftCluster.innerHTML = buildClusterSVG([
                { x: 30, len: 155, big: true, cls: 's1', g: 'g1' },
                { x: 72, len: 95, big: false, cls: 's2', g: 'g2' },
                { x: 114, len: 195, big: true, cls: 's3', g: 'g3' },
                { x: 156, len: 115, big: false, cls: 's4', g: 'g1' },
                { x: 196, len: 145, big: false, cls: 's2', g: 'g2' }
            ], 'M0,2 Q110,16 220,2');
            document.body.appendChild(leftCluster);

            var rightCluster = document.createElement('div');
            rightCluster.className = 'sc-star-cluster right';
            rightCluster.setAttribute('aria-hidden', 'true');
            rightCluster.innerHTML = buildClusterSVG([
                { x: 24, len: 145, big: false, cls: 's3', g: 'g2' },
                { x: 64, len: 115, big: false, cls: 's1', g: 'g3' },
                { x: 106, len: 195, big: true, cls: 's4', g: 'g1' },
                { x: 148, len: 95, big: false, cls: 's2', g: 'g2' },
                { x: 190, len: 155, big: true, cls: 's3', g: 'g3' }
            ], 'M0,2 Q110,16 220,2');
            document.body.appendChild(rightCluster);
        }
    })();

    /* 2. Multi-Theme Particle Canvas */
    var canvas = document.getElementById('sc-particle-canvas');
    if (canvas && canvas.getContext && !prefersReducedMotion) {
        var ctx = canvas.getContext('2d');
        var w = canvas.width = window.innerWidth;
        var h = canvas.height = window.innerHeight;
        var pType = cfg.effects.particle_type;
        var count = Math.min(cfg.effects.particle_count || 60, Math.floor(w / 14));
        var palette = [cfg.colors.primary, cfg.colors.accent, '#fbbf24', '#f472b6', '#ffffff'];
        var particles = [];

        for (var i = 0; i < count; i++) {
            var isCrystal = pType === 'snow_crystals' && i % 3 === 0;
            particles.push({
                x: Math.random() * w,
                y: Math.random() * h,
                r: isCrystal ? (Math.random() * 4.5 + 4.5) : (Math.random() * 3.5 + 2.2),
                speedY: Math.random() * 1.0 + 0.5,
                speedX: Math.random() * 0.6 - 0.3,
                angle: Math.random() * Math.PI * 2,
                spin: (Math.random() - 0.5) * 0.03,
                swayAmp: Math.random() * 0.5 + 0.25,
                opacity: Math.random() * 0.35 + 0.55,
                crystal: isCrystal,
                color: palette[i % palette.length]
            });
        }

        window.addEventListener('resize', function() {
            w = canvas.width = window.innerWidth;
            h = canvas.height = window.innerHeight;
        });

        function drawCrystal(x, y, r, angle, alpha) {
            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(angle);
            ctx.globalAlpha = alpha;
            ctx.strokeStyle = 'rgba(148, 163, 184, 0.58)';
            ctx.lineWidth = 1.65;
            for (var k = 0; k < 3; k++) {
                ctx.beginPath();
                ctx.moveTo(-r, 0);
                ctx.lineTo(r, 0);
                ctx.stroke();
                ctx.rotate(Math.PI / 3);
            }
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 1.25;
            for (var j = 0; j < 6; j++) {
                ctx.beginPath();
                ctx.moveTo(0, 0);
                ctx.lineTo(r, 0);
                ctx.moveTo(r * 0.55, 0);
                ctx.lineTo(r * 0.8, -r * 0.26);
                ctx.moveTo(r * 0.55, 0);
                ctx.lineTo(r * 0.8, r * 0.26);
                ctx.stroke();
                ctx.rotate(Math.PI / 3);
            }
            ctx.restore();
        }

        function drawHeart(x, y, r, angle, alpha, color) {
            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(angle * 0.25);
            ctx.globalAlpha = alpha;
            ctx.fillStyle = color;
            var s = r * 1.1;
            ctx.beginPath();
            ctx.moveTo(0, s * 0.4);
            ctx.bezierCurveTo(-s, -s * 0.4, -s * 1.3, s * 0.8, 0, s * 1.5);
            ctx.bezierCurveTo(s * 1.3, s * 0.8, s, -s * 0.4, 0, s * 0.4);
            ctx.fill();
            ctx.restore();
        }

        function drawPetal(x, y, r, angle, alpha, color) {
            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(angle);
            ctx.globalAlpha = alpha;
            ctx.fillStyle = color;
            ctx.beginPath();
            ctx.ellipse(0, 0, r * 1.4, r * 0.75, 0, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }

        function stepParticles() {
            ctx.clearRect(0, 0, w, h);
            for (var i = 0; i < particles.length; i++) {
                var p = particles[i];
                if (p.crystal) {
                    drawCrystal(p.x, p.y, p.r, p.angle, p.opacity);
                } else if (pType === 'hearts') {
                    drawHeart(p.x, p.y, p.r, p.angle, p.opacity, p.color === '#ffffff' ? cfg.colors.primary : p.color);
                } else if (pType === 'petals') {
                    drawPetal(p.x, p.y, p.r, p.angle, p.opacity, p.color === '#ffffff' ? '#fda4af' : p.color);
                } else if (pType === 'confetti') {
                    ctx.save();
                    ctx.translate(p.x, p.y);
                    ctx.rotate(p.angle);
                    ctx.globalAlpha = p.opacity;
                    ctx.fillStyle = p.color;
                    ctx.fillRect(-p.r, -p.r * 0.5, p.r * 2, p.r);
                    ctx.restore();
                } else {
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fillStyle = pType === 'sparkles' ? '#fbbf24' : 'rgba(255,255,255,' + p.opacity + ')';
                    ctx.shadowColor = pType === 'sparkles' ? '#fbbf24' : 'rgba(100,116,139,0.55)';
                    ctx.shadowBlur = pType === 'sparkles' ? 8 : 4;
                    ctx.fill();
                    if (pType !== 'sparkles') {
                        ctx.strokeStyle = 'rgba(148,163,184,0.35)';
                        ctx.lineWidth = 0.7;
                        ctx.stroke();
                    }
                    ctx.restore();
                }

                p.angle += p.spin;
                p.y += p.speedY;
                p.x += p.speedX + Math.sin(p.y * 0.015) * p.swayAmp;

                if (p.y > h + 14) { p.y = -14; p.x = Math.random() * w; }
                if (p.x > w + 14) p.x = -14;
                if (p.x < -14) p.x = w + 14;
            }
            requestAnimationFrame(stepParticles);
        }
        stepParticles();
    }

    /* 3. Flyover + Gift Drop + Modal */
    var flyEl = document.getElementById('sc-flyover-el');
    var giftWrap = document.getElementById('sc-gift-box-wrap');
    var overlay = document.getElementById('sc-offer-overlay');
    var closeBtn = document.getElementById('sc-close-btn');
    var laterBtn = document.getElementById('sc-later-btn');
    var ctaBtn = document.getElementById('sc-cta-btn');
    var copyCouponBtn = document.getElementById('sc-copy-coupon');

    function spawnSparkle(x, y) {
        var sp = document.createElement('span');
        sp.className = 'sc-sparkle';
        var size = (Math.random() * 6 + 4) + 'px';
        sp.style.width = size;
        sp.style.height = size;
        sp.style.left = (x + (Math.random() * 24 - 12)) + 'px';
        sp.style.top = (y + (Math.random() * 20 - 10)) + 'px';
        sp.style.background = Math.random() > 0.45 ? '#fbbf24' : '#ffffff';
        sp.style.boxShadow = '0 0 8px #fbbf24';
        document.body.appendChild(sp);
        setTimeout(function() { if (sp.parentNode) sp.parentNode.removeChild(sp); }, 900);
    }

    function spawnConfettiBurst() {
        var colors = [cfg.colors.primary, cfg.colors.accent, '#fbbf24', '#ffffff', '#38bdf8'];
        var cx = window.innerWidth / 2;
        var cy = window.innerHeight / 2;
        for (var i = 0; i < 42; i++) {
            (function() {
                var c = document.createElement('div');
                c.className = 'sc-confetti';
                c.style.background = colors[Math.floor(Math.random() * colors.length)];
                c.style.left = cx + 'px';
                c.style.top = cy + 'px';
                document.body.appendChild(c);
                var angle = Math.random() * Math.PI * 2;
                var velocity = Math.random() * 180 + 70;
                var dx = Math.cos(angle) * velocity;
                var dy = Math.sin(angle) * velocity - 40;
                var rot = Math.random() * 520 - 260;
                c.animate([
                    { transform: 'translate(0, 0) rotate(0deg) scale(1)', opacity: 1 },
                    { transform: 'translate(' + dx + 'px, ' + (dy + 90) + 'px) rotate(' + rot + 'deg) scale(0.7)', opacity: 0 }
                ], { duration: 950 + Math.random() * 450, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' });
                setTimeout(function() { if (c.parentNode) c.parentNode.removeChild(c); }, 1500);
            })();
        }
    }

    function openOfferModalOnly() {
        if (!overlay) return;
        overlay.style.display = 'flex';
        requestAnimationFrame(function() {
            overlay.classList.add('show', 'card-open');
        });
        if (!prefersReducedMotion) spawnConfettiBurst();
        sendTrack('impression');
    }

    function closeOffer() {
        if (!overlay) return;
        overlay.classList.remove('card-open', 'show');
        setTimeout(function() {
            overlay.style.display = 'none';
            if (giftWrap) {
                giftWrap.style.display = 'none';
                giftWrap.classList.remove('shake', 'burst');
            }
        }, 350);
    }

    function catmullRom(p0, p1, p2, p3, t) {
        var t2 = t * t, t3 = t2 * t;
        return 0.5 * ((2 * p1) + (-p0 + p2) * t + (2 * p0 - 5 * p1 + 4 * p2 - p3) * t2 + (-p0 + 3 * p1 - 3 * p2 + p3) * t3);
    }

    function tossItems(cx, cy) {
        if (!cfg.assets.tossed) return;
        var vw = window.innerWidth, vh = window.innerHeight;
        var configs = [
            { targetX: vw * 0.30, targetY: vh * 0.56, vyInit: -5.4, rotStart: -18, rotEnd: -12, delay: 40 },
            { targetX: vw * 0.70, targetY: vh * 0.56, vyInit: -5.8, rotStart: 16, rotEnd: 12, delay: 130 },
            { targetX: vw * 0.42, targetY: vh * 0.64, vyInit: -4.2, rotStart: -8, rotEnd: 6, delay: 220 }
        ];
        configs.forEach(function(item) {
            setTimeout(function() {
                var el = document.createElement('img');
                el.src = cfg.assets.tossed;
                el.alt = 'Seasonal Gift';
                el.className = 'sc-tossed-item';
                document.body.appendChild(el);
                var bx = cx + 35, by = cy - 8;
                var bvx = (item.targetX - bx) * 0.032, bvy = item.vyInit;
                var scale = 0.25, rot = item.rotStart, bounces = 0;

                function step() {
                    bvy += 0.46; bx += bvx; by += bvy;
                    scale += (1 - scale) * 0.075;
                    rot += (item.rotEnd - rot) * 0.06;
                    var hw = (el.offsetWidth || 115) / 2, hh = (el.offsetHeight || 126) / 2;
                    if (by >= item.targetY) {
                        by = item.targetY; bounces++;
                        if (bounces === 1) { bvy = -bvy * 0.35; bvx = 0; }
                        else {
                            el.style.transform = 'translate3d(' + (bx - hw).toFixed(1) + 'px,' + (by - hh).toFixed(1) + 'px,0) scale(1) rotate(' + item.rotEnd + 'deg)';
                            setTimeout(function() {
                                el.style.transition = 'opacity 0.45s ease'; el.style.opacity = '0';
                                setTimeout(function() { if (el.parentNode) el.parentNode.removeChild(el); }, 480);
                            }, 550);
                            return;
                        }
                    }
                    el.style.transform = 'translate3d(' + (bx - hw).toFixed(1) + 'px,' + (by - hh).toFixed(1) + 'px,0) scale(' + scale.toFixed(3) + ') rotate(' + rot.toFixed(1) + 'deg)';
                    requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            }, item.delay);
        });
    }

    function flySleighAway(cx, cy) {
        if (!flyEl) return;
        var vw = window.innerWidth, vh = window.innerHeight;
        setTimeout(function() {
            var exitStart = null;
            function flyAway(ts) {
                if (!exitStart) exitStart = ts;
                var p = Math.min((ts - exitStart) / 2200, 1);
                var easeIn = p * p * p;
                var ex = cx - easeIn * (vw * 0.78 + 300);
                var ey = cy - easeIn * (vh * 0.35 + 140) + Math.sin(p * Math.PI * 3) * 8;
                var hw = flyEl.offsetWidth ? flyEl.offsetWidth / 2 : 210;
                var hh = flyEl.offsetHeight ? flyEl.offsetHeight / 2 : 85;
                flyEl.style.transform = 'translate3d(' + (ex - hw).toFixed(1) + 'px,' + (ey - hh).toFixed(1) + 'px,0) rotate(' + (-14 * p).toFixed(1) + 'deg)';
                flyEl.style.opacity = p > 0.65 ? String(1 - (p - 0.65) / 0.35) : '1';
                if (p < 0.85 && Math.random() > 0.45) {
                    spawnSparkle(ex + 125, ey + 15);
                }
                if (p < 1) requestAnimationFrame(flyAway);
                else { flyEl.style.display = 'none'; flyEl.style.opacity = '1'; }
            }
            requestAnimationFrame(flyAway);
        }, 280);
    }

    function dropGiftAndReveal(cx, cy, showModal) {
        tossItems(cx, cy);
        flySleighAway(cx, cy);

        // If coupons/modal are off (or suppressed by frequency), finish cleanly with a confetti burst without dropping an interactive modal box
        if (!showModal || !giftWrap) {
            if (showModal) {
                openOfferModalOnly();
            } else {
                setTimeout(spawnConfettiBurst, 220);
            }
            return;
        }

        var vw = window.innerWidth, vh = window.innerHeight;
        var gx = cx + 60, gy = cy - 10;
        var gvx = (vw * 0.5 - gx) * 0.035, gvy = -3.2;
        var targetY = vh * 0.50, scale = 0.28, rot = -14, bounces = 0;
        var lbl = document.getElementById('sc-gift-label');
        giftWrap.style.opacity = '1';
        giftWrap.style.display = 'block';

        function stepGift() {
            gvy += 0.58; gx += gvx; gy += gvy;
            scale += (1 - scale) * 0.08; rot += (0 - rot) * 0.08;
            if (gy >= targetY) {
                gy = targetY; bounces++;
                if (bounces === 1) { gvy = -gvy * 0.38; gvx = 0; spawnSparkle(gx, gy + 55); }
                else if (bounces === 2) { gvy = -gvy * 0.25; }
                else {
                    giftWrap.style.transform = 'translate3d(' + (vw * 0.5 - 87.5) + 'px,' + (targetY - 95) + 'px,0) scale(1)';
                    if (lbl) lbl.style.opacity = '1';
                    if (overlay) {
                        overlay.style.display = 'flex';
                        requestAnimationFrame(function() { overlay.classList.add('show'); });
                    }
                    giftWrap.classList.add('shake');
                    setTimeout(function() {
                        giftWrap.classList.remove('shake');
                        giftWrap.classList.add('burst');
                        spawnConfettiBurst();
                        if (overlay) {
                            overlay.classList.add('card-open');
                            sendTrack('impression');
                        }
                        setTimeout(function() {
                            giftWrap.style.display = 'none';
                            if (lbl) lbl.style.opacity = '0';
                        }, 450);
                    }, 780);
                    return;
                }
            }
            giftWrap.style.transform = 'translate3d(' + (gx - 87.5).toFixed(1) + 'px,' + (gy - 95).toFixed(1) + 'px,0) scale(' + scale.toFixed(3) + ') rotate(' + rot.toFixed(1) + 'deg)';
            requestAnimationFrame(stepGift);
        }
        requestAnimationFrame(stepGift);
    }

    function runFlyover(showModal) {
        var vw = window.innerWidth, vh = window.innerHeight;
        flyEl.style.opacity = '1';
        flyEl.style.display = 'block';

        var pts = [
            { x: vw + 280,  y: vh * 0.08 },
            { x: vw * 0.86, y: vh * 0.11 },
            { x: vw * 0.16, y: vh * 0.15 },
            { x: vw * 0.14, y: vh * 0.74 },
            { x: vw * 0.83, y: vh * 0.72 },
            { x: vw * 0.50, y: vh * 0.25 },
            { x: vw * 0.50, y: vh * 0.25 }
        ];

        var duration = 8200, startTime = null, lastSparkle = 0;
        var currentTurnDeg = 0, currentPitchDeg = 0;
        var prevX = pts[1].x, prevY = pts[1].y;

        function animate(ts) {
            if (!startTime) startTime = ts;
            var elapsed = ts - startTime;
            var progress = Math.min(elapsed / duration, 1);
            var eased = progress < 0.5 ? 4 * progress * progress * progress : 1 - Math.pow(-2 * progress + 2, 3) / 2;
            var totalSeg = pts.length - 3;
            var scaled = eased * totalSeg;
            var seg = Math.min(Math.floor(scaled), totalSeg - 1);
            var t = scaled - seg;

            var x = catmullRom(pts[seg].x, pts[seg + 1].x, pts[seg + 2].x, pts[seg + 3].x, t);
            var y = catmullRom(pts[seg].y, pts[seg + 1].y, pts[seg + 2].y, pts[seg + 3].y, t);
            var vx = x - prevX, vy = y - prevY;
            prevX = x; prevY = y;

            var targetTurn = (vx > 0.45 && progress < 0.88) ? 180 : 0;
            currentTurnDeg += (targetTurn - currentTurnDeg) * 0.12;

            var speed = Math.sqrt(vx * vx + vy * vy);
            var targetPitch = 0;
            if (speed > 0.3 && progress < 0.90) {
                targetPitch = Math.max(-20, Math.min(20, Math.atan2(vy, Math.max(Math.abs(vx), 4)) * (180 / Math.PI)));
            }
            currentPitchDeg += (targetPitch - currentPitchDeg) * 0.14;

            var gallopAmp = Math.max(0, 1 - Math.max(0, (progress - 0.78) / 0.22));
            var gallopY = Math.sin(elapsed * 0.011) * 7 * gallopAmp;
            var gallopTilt = Math.cos(elapsed * 0.011) * 2.4 * gallopAmp;

            var hw = flyEl.offsetWidth ? flyEl.offsetWidth / 2 : 310;
            var hh = flyEl.offsetHeight ? flyEl.offsetHeight / 2 : 125;

            flyEl.style.transform =
                'translate3d(' + (x - hw).toFixed(1) + 'px,' + (y - hh + gallopY).toFixed(1) + 'px,0) ' +
                'perspective(950px) rotateY(' + currentTurnDeg.toFixed(1) + 'deg) rotate(' + (currentPitchDeg + gallopTilt).toFixed(1) + 'deg)';

            if (ts - lastSparkle > 38 && progress < 0.94) {
                spawnSparkle(x + (currentTurnDeg > 90 ? -190 : 190), y + 22 + gallopY);
                lastSparkle = ts;
            }

            if (progress < 1) requestAnimationFrame(animate);
            else dropGiftAndReveal(x, y, showModal);
        }
        requestAnimationFrame(animate);
    }

    function startSequence() {
        var showModal = shouldShowOfferModal();

        if (prefersReducedMotion || !flyEl || !cfg.effects.flyover) {
            if (showModal) openOfferModalOnly();
            return;
        }

        var flyImg = flyEl.querySelector('img');
        if (!flyImg || flyImg.complete) {
            if (flyImg && flyImg.naturalWidth === 0) {
                if (showModal) openOfferModalOnly();
                return;
            }
            runFlyover(showModal);
            return;
        }

        var started = false;
        function launch() {
            if (started) return;
            started = true;
            if (flyImg.naturalWidth === 0) {
                if (showModal) openOfferModalOnly();
                return;
            }
            runFlyover(showModal);
        }
        flyImg.addEventListener('load', launch, { once: true });
        flyImg.addEventListener('error', launch, { once: true });
        setTimeout(function() {
            if (!started) {
                started = true;
                runFlyover(showModal);
            }
        }, 2000);
    }

    if (closeBtn) closeBtn.addEventListener('click', closeOffer);
    if (laterBtn) laterBtn.addEventListener('click', closeOffer);
    if (overlay) overlay.addEventListener('click', function(e) { if (e.target === overlay) closeOffer(); });
    if (ctaBtn) ctaBtn.addEventListener('click', function() { sendTrack('click'); });
    if (copyCouponBtn) {
        copyCouponBtn.addEventListener('click', function() {
            var code = copyCouponBtn.getAttribute('data-code');
            if (navigator.clipboard && code) {
                navigator.clipboard.writeText(code).then(function() {
                    copyCouponBtn.querySelector('small').textContent = 'Copied!';
                });
            }
        });
    }

    function boot() {
        setTimeout(startSequence, cfg.delay_ms !== undefined ? cfg.delay_ms : 950);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
        document.addEventListener('livewire:navigated', boot);
    } else {
        boot();
    }
})();
</script>
