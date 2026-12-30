@php
    $routePrefix = config('seasonal-campaigns.admin_route_name_prefix', 'admin.seasonal-campaigns.');
    $layout = config('seasonal-campaigns.admin_layout', 'layouts.app');
    $section = config('seasonal-campaigns.admin_content_section', 'content');
    $formAction = $isEdit ? route($routePrefix . 'update', $campaign) : route($routePrefix . 'store');

    $offers = old('offers', $campaign->offers ?? [['title' => '', 'subtitle' => '']]);
    if (empty($offers)) {
        $offers = [['title' => '', 'subtitle' => '']];
    }

    $targetRoutesText = old('target_routes_text', implode(', ', $campaign->target_routes ?? ['home', 'frontend.home']));
@endphp

@extends($layout)

@section('title', $isEdit ? 'Edit Seasonal Campaign' : 'Create Seasonal Campaign')

@section($section)
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">{{ $isEdit ? 'Edit Campaign: ' . $campaign->name : 'Create Seasonal Campaign' }}</h4>
            <div class="page-title-right d-flex gap-2">
                @if($isEdit)
                    <a href="{{ url('/?preview_campaign=' . $campaign->id) }}" target="_blank" class="btn btn-info btn-sm d-inline-flex align-items-center gap-1">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span>Preview Animation</span>
                    </a>
                @endif
                <a href="{{ route($routePrefix . 'index') }}" class="btn btn-light btn-sm d-inline-flex align-items-center gap-1">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    <span>Back to List</span>
                </a>
            </div>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="row">
        <div class="col-lg-8">
            <!-- General & Theme Preset -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">1. Campaign Details & Preset</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Internal Campaign Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $campaign->name) }}" placeholder="e.g. Christmas 2026 Perth Offer" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Theme Preset</label>
                            <div class="input-group">
                                <select name="theme_preset" id="sc-theme-preset" class="form-select">
                                    @foreach($presets as $key => $preset)
                                        <option value="{{ $key }}" {{ old('theme_preset', $campaign->theme_preset) === $key ? 'selected' : '' }}>
                                            {{ $preset['label'] ?? ucfirst($key) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" id="sc-apply-preset" class="btn btn-outline-secondary" title="Fill default colors, particles, and headings from selected preset">
                                    Apply Defaults
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Start Date & Time</label>
                            <input type="datetime-local" name="starts_at" class="form-control" value="{{ old('starts_at', $campaign->starts_at?->format('Y-m-d\TH:i')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">End Date & Time</label>
                            <input type="datetime-local" name="ends_at" class="form-control" value="{{ old('ends_at', $campaign->ends_at?->format('Y-m-d\TH:i')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Priority (higher wins)</label>
                            <input type="number" name="priority" class="form-control" min="0" max="9999" value="{{ old('priority', $campaign->priority ?? 10) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Content & Offers -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">2. Offer Modal Copy & Perks</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Ribbon Badge Text</label>
                            <input type="text" name="badge_text" id="sc-badge-text" class="form-control" value="{{ old('badge_text', $campaign->badge_text) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Optional Promo / Coupon Code (Display & Copy)</label>
                            <input type="text" name="coupon_code" class="form-control" value="{{ old('coupon_code', $campaign->coupon_code) }}" placeholder="e.g. XMAS10 (optional)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Modal Main Heading</label>
                            <input type="text" name="title" id="sc-title" class="form-control" value="{{ old('title', $campaign->title) }}" placeholder="Defaults to campaign name if modal is off">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Modal Subtitle</label>
                            <input type="text" name="subtitle" id="sc-subtitle" class="form-control" value="{{ old('subtitle', $campaign->subtitle) }}">
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Offer Cards (up to 6)</label>
                                <button type="button" id="sc-add-offer" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                    <span>Add Offer Card</span>
                                </button>
                            </div>
                            <div id="sc-offers-list" class="d-flex flex-column gap-2">
                                @foreach($offers as $idx => $offer)
                                    <div class="row g-2 align-items-center sc-offer-row">
                                        <div class="col-md-5">
                                            <input type="text" name="offers[{{ $idx }}][title]" class="form-control" placeholder="Offer title (e.g. 5% OFF)" value="{{ $offer['title'] ?? '' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="offers[{{ $idx }}][subtitle]" class="form-control" placeholder="Short description (e.g. On your order)" value="{{ $offer['subtitle'] ?? '' }}">
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger sc-remove-offer">&times;</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Notice Box (Guests)</label>
                            <textarea name="notice_guest" rows="2" class="form-control">{{ old('notice_guest', $campaign->notice_guest) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Notice Box (Logged-in Users)</label>
                            <textarea name="notice_auth" rows="2" class="form-control">{{ old('notice_auth', $campaign->notice_auth) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Guest CTA Button Text</label>
                            <input type="text" name="guest_cta_text" class="form-control" value="{{ old('guest_cta_text', $campaign->guest_cta_text) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Guest CTA URL or Route Name</label>
                            <input type="text" name="guest_cta_url" class="form-control" value="{{ old('guest_cta_url', $campaign->guest_cta_url) }}" placeholder="/register or route:register">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Logged-in CTA Button Text</label>
                            <input type="text" name="auth_cta_text" class="form-control" value="{{ old('auth_cta_text', $campaign->auth_cta_text) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Logged-in CTA URL or Route Name</label>
                            <input type="text" name="auth_cta_url" class="form-control" value="{{ old('auth_cta_url', $campaign->auth_cta_url) }}" placeholder="/products or route:home">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dismiss Link Text</label>
                            <input type="text" name="dismiss_text" class="form-control" value="{{ old('dismiss_text', $campaign->dismiss_text ?: 'Maybe later') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Custom Artwork Overrides -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">3. Custom Artwork Overrides (Optional)</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted font-size-13">Leave blank to use the selected theme preset's built-in images.</p>
                    <div class="row g-3">
                        @foreach([
                            'flyover_image' => 'Flyover Image (e.g. Santa Sleigh)',
                            'gift_image' => 'Dropping Gift Box Image',
                            'tossed_image' => 'Tossed Item Image (e.g. Bouquet)',
                        ] as $col => $label)
                            @php
                                $previewUrl = $campaign->exists ? $campaign->resolveMediaUrl($campaign->{$col}, str_replace('_image', '_asset', $col)) : null;
                            @endphp
                            <div class="col-md-4">
                                <label class="form-label">{{ $label }}</label>
                                <input type="file" name="{{ $col }}_file" class="form-control" accept="image/*">
                                @if($previewUrl)
                                    <div class="mt-2 p-2 border rounded bg-light text-center">
                                        <img src="{{ $previewUrl }}" alt="{{ $label }}" style="max-height:70px;max-width:100%;object-fit:contain;">
                                        @if($campaign->{$col})
                                            <div class="form-check mt-2 text-start">
                                                <input class="form-check-input" type="checkbox" name="remove_{{ $col }}" value="1" id="remove_{{ $col }}">
                                                <label class="form-check-label font-size-12 text-danger" for="remove_{{ $col }}">Revert to preset default</label>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar Controls -->
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Publishing & Targeting</h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="sc-is-active" name="is_active" value="1" {{ old('is_active', $campaign->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="sc-is-active">Enable Campaign</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Target Routes or Paths</label>
                        <input type="text" name="target_routes_text" class="form-control" value="{{ $targetRoutesText }}" placeholder="home, frontend.home, /products*, *">
                        <small class="text-muted">Comma-separated route names (<code>home</code>), paths (<code>/products*</code>), or <code>*</code> for all pages.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Coupon / Offer Modal Frequency</label>
                        <select name="frequency" class="form-select">
                            <option value="once_per_session" {{ old('frequency', $campaign->frequency) === 'once_per_session' ? 'selected' : '' }}>Once per browser session (Recommended)</option>
                            <option value="once_per_day" {{ old('frequency', $campaign->frequency) === 'once_per_day' ? 'selected' : '' }}>Once every 24 hours</option>
                            <option value="always" {{ old('frequency', $campaign->frequency) === 'always' ? 'selected' : '' }}>Every page load</option>
                        </select>
                        <small class="text-muted">Applies only when the Coupon / Offer Popup Modal is enabled.</small>
                    </div>

                    <div class="mb-0">
                        <label class="form-label">Start Delay (ms)</label>
                        <input type="number" name="delay_ms" class="form-control" min="0" max="15000" value="{{ old('delay_ms', $campaign->delay_ms ?? 950) }}">
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Visual Effects & Colors</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Primary Color</label>
                            <input type="color" name="primary_color" id="sc-primary-color" class="form-control form-control-color w-100" value="{{ old('primary_color', $campaign->primary_color ?: '#9e2a2b') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Accent Color</label>
                            <input type="color" name="accent_color" id="sc-accent-color" class="form-control form-control-color w-100" value="{{ old('accent_color', $campaign->accent_color ?: '#2d5f3f') }}">
                        </div>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="enable_particles" value="1" id="sc-particles" {{ old('enable_particles', $campaign->enable_particles ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="sc-particles">Enable Falling Particles</label>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <select name="particle_type" id="sc-particle-type" class="form-select form-select-sm">
                                <option value="snow_crystals" {{ old('particle_type', $campaign->particle_type) === 'snow_crystals' ? 'selected' : '' }}>Crystal Snowflakes</option>
                                <option value="snow_soft" {{ old('particle_type', $campaign->particle_type) === 'snow_soft' ? 'selected' : '' }}>Soft Snow Dots</option>
                                <option value="hearts" {{ old('particle_type', $campaign->particle_type) === 'hearts' ? 'selected' : '' }}>Floating Hearts</option>
                                <option value="petals" {{ old('particle_type', $campaign->particle_type) === 'petals' ? 'selected' : '' }}>Flower Petals</option>
                                <option value="sparkles" {{ old('particle_type', $campaign->particle_type) === 'sparkles' ? 'selected' : '' }}>Golden Sparkles</option>
                                <option value="confetti" {{ old('particle_type', $campaign->particle_type) === 'confetti' ? 'selected' : '' }}>Festive Confetti</option>
                                <option value="none" {{ old('particle_type', $campaign->particle_type) === 'none' ? 'selected' : '' }}>None</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <input type="number" name="particle_count" id="sc-particle-count" class="form-control form-control-sm" min="0" max="200" value="{{ old('particle_count', $campaign->particle_count ?? 85) }}" title="Particle count">
                        </div>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="enable_header_decor" value="1" id="sc-header-decor" {{ old('enable_header_decor', $campaign->enable_header_decor ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="sc-header-decor">Enable Header & Logo Decor</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="enable_corner_lights" value="1" id="sc-corner-lights" {{ old('enable_corner_lights', $campaign->enable_corner_lights ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="sc-corner-lights">Enable Swaying Corner Lights</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="enable_flyover" value="1" id="sc-flyover" {{ old('enable_flyover', $campaign->enable_flyover ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="sc-flyover">Enable Flyover &amp; Gift Toss Animation</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="enable_modal" value="1" id="sc-modal" {{ old('enable_modal', $campaign->exists ? $campaign->enable_modal : false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="sc-modal">Enable Coupons / Offer Popup Modal</label>
                        <div class="form-text font-size-11">Off by default. Turning coupons/modal on or off does not affect animations.</div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label font-size-12">Header CSS Selector</label>
                        <input type="text" name="header_selector" class="form-control form-control-sm" value="{{ old('header_selector', $campaign->header_selector ?: '#header') }}">
                    </div>
                    <div class="mb-0">
                        <label class="form-label font-size-12">Logo Link CSS Selector</label>
                        <input type="text" name="logo_selector" class="form-control form-control-sm" value="{{ old('logo_selector', $campaign->logo_selector ?: '#header .logo-header a') }}">
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg d-inline-flex align-items-center justify-content-center gap-2">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    <span>{{ $isEdit ? 'Update Campaign' : 'Save Campaign' }}</span>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function() {
    var presets = @json($presets);
    var offersList = document.getElementById('sc-offers-list');
    var addOfferBtn = document.getElementById('sc-add-offer');
    var applyPresetBtn = document.getElementById('sc-apply-preset');

    function reindexOffers() {
        var rows = offersList.querySelectorAll('.sc-offer-row');
        rows.forEach(function(row, idx) {
            var inputs = row.querySelectorAll('input');
            if (inputs[0]) inputs[0].name = 'offers[' + idx + '][title]';
            if (inputs[1]) inputs[1].name = 'offers[' + idx + '][subtitle]';
        });
    }

    if (addOfferBtn) {
        addOfferBtn.addEventListener('click', function() {
            var count = offersList.querySelectorAll('.sc-offer-row').length;
            if (count >= 6) {
                alert('Maximum 6 offer cards allowed.');
                return;
            }
            var row = document.createElement('div');
            row.className = 'row g-2 align-items-center sc-offer-row';
            row.innerHTML =
                '<div class="col-md-5"><input type="text" name="offers[' + count + '][title]" class="form-control" placeholder="Offer title"></div>' +
                '<div class="col-md-6"><input type="text" name="offers[' + count + '][subtitle]" class="form-control" placeholder="Short description"></div>' +
                '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger sc-remove-offer">&times;</button></div>';
            offersList.appendChild(row);
        });
    }

    if (offersList) {
        offersList.addEventListener('click', function(e) {
            if (e.target.classList.contains('sc-remove-offer')) {
                var rows = offersList.querySelectorAll('.sc-offer-row');
                if (rows.length <= 1) {
                    rows[0].querySelectorAll('input').forEach(function(i) { i.value = ''; });
                    return;
                }
                e.target.closest('.sc-offer-row').remove();
                reindexOffers();
            }
        });
    }

    if (applyPresetBtn) {
        applyPresetBtn.addEventListener('click', function() {
            var key = document.getElementById('sc-theme-preset').value;
            var p = presets[key];
            if (!p) return;
            if (p.particle_type) document.getElementById('sc-particle-type').value = p.particle_type;
            if (p.particle_count !== undefined) document.getElementById('sc-particle-count').value = p.particle_count;
            if (p.primary_color) document.getElementById('sc-primary-color').value = p.primary_color;
            if (p.accent_color) document.getElementById('sc-accent-color').value = p.accent_color;
            if (p.badge_text) document.getElementById('sc-badge-text').value = p.badge_text;
            if (p.title) document.getElementById('sc-title').value = p.title;
            if (p.subtitle) document.getElementById('sc-subtitle').value = p.subtitle;
        });
    }
})();
</script>
@endpush
