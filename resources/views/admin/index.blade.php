@php
    $routePrefix = config('seasonal-campaigns.admin_route_name_prefix', 'admin.seasonal-campaigns.');
    $layout = config('seasonal-campaigns.admin_layout', 'layouts.app');
    $section = config('seasonal-campaigns.admin_content_section', 'content');
@endphp

@extends($layout)

@section('title', 'Seasonal Campaigns')

@section($section)
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Seasonal Campaigns</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ url(config('seasonal-campaigns.admin_dashboard_url', '/admin/dashboard')) }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Seasonal Campaigns</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3 align-items-center">
                    <div class="col-md-6">
                        <h4 class="card-title mb-1">Festive Themes & Offer Animations</h4>
                        <p class="text-muted mb-0 font-size-13">
                            Manage animated storefront themes, schedules, offers, and CTAs without editing code.
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end mt-2 mt-md-0">
                        <a href="{{ route($routePrefix . 'create') }}" class="btn btn-primary d-inline-flex align-items-center gap-1">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Create Campaign</span>
                        </a>
                    </div>
                </div>

                <form method="GET" action="{{ route($routePrefix . 'index') }}" class="row g-2 mb-3">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Search campaign name, title, or coupon..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="theme_preset" class="form-select">
                            <option value="">All Themes</option>
                            @foreach($presets as $key => $preset)
                                <option value="{{ $key }}" {{ request('theme_preset') === $key ? 'selected' : '' }}>
                                    {{ $preset['label'] ?? ucfirst($key) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-secondary">Filter</button>
                        <a href="{{ route($routePrefix . 'index') }}" class="btn btn-light">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Theme</th>
                                <th>Schedule</th>
                                <th>Target Pages</th>
                                <th>Stats</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($campaigns as $campaign)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="rounded-circle d-inline-block" style="width:12px;height:12px;background:{{ $campaign->primary_color }};flex-shrink:0;"></span>
                                            <div>
                                                <strong>{{ $campaign->name }}</strong>
                                                <div class="text-muted font-size-12">
                                                    {{ $campaign->title }}
                                                    @if($campaign->coupon_code)
                                                        <span class="badge bg-light text-dark ms-1">Code: {{ $campaign->coupon_code }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-soft-primary text-primary">
                                            {{ $presets[$campaign->theme_preset]['label'] ?? ucfirst($campaign->theme_preset) }}
                                        </span>
                                        <div class="text-muted font-size-11 mt-1">Priority: {{ $campaign->priority }}</div>
                                    </td>
                                    <td class="font-size-12">
                                        @if($campaign->starts_at || $campaign->ends_at)
                                            <div>Start: {{ $campaign->starts_at ? $campaign->starts_at->format('d M Y H:i') : 'Immediate' }}</div>
                                            <div>End: {{ $campaign->ends_at ? $campaign->ends_at->format('d M Y H:i') : 'No expiry' }}</div>
                                        @else
                                            <span class="text-muted">Always while active</span>
                                        @endif
                                    </td>
                                    <td class="font-size-12">
                                        @foreach(($campaign->target_routes ?: ['home']) as $routeItem)
                                            <span class="badge bg-light text-dark border">{{ $routeItem }}</span>
                                        @endforeach
                                        <div class="text-muted font-size-11 mt-1">{{ str_replace('_', ' ', ucfirst($campaign->frequency)) }}</div>
                                    </td>
                                    <td class="font-size-12">
                                        <div>Views: <strong>{{ number_format($campaign->impressions_count) }}</strong></div>
                                        <div>Clicks: <strong>{{ number_format($campaign->clicks_count) }}</strong></div>
                                        @php
                                            $ctr = $campaign->impressions_count > 0
                                                ? round(($campaign->clicks_count / $campaign->impressions_count) * 100, 1)
                                                : 0;
                                        @endphp
                                        <div class="text-muted small">CTR: <strong>{{ $ctr }}%</strong></div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $campaign->statusBadgeClass() }}">
                                            {{ $campaign->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ url('/?preview_campaign=' . $campaign->id) }}" target="_blank" class="btn btn-sm btn-info d-inline-flex align-items-center" title="Preview animation on homepage">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            </a>
                                            <form action="{{ route($routePrefix . 'toggle', $campaign) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $campaign->is_active ? 'btn-warning' : 'btn-success' }} d-inline-flex align-items-center" title="{{ $campaign->is_active ? 'Pause' : 'Activate' }}">
                                                    @if($campaign->is_active)
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                                                    @else
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                                    @endif
                                                </button>
                                            </form>
                                            <form action="{{ route($routePrefix . 'duplicate', $campaign) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-secondary d-inline-flex align-items-center" title="Duplicate">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                                </button>
                                            </form>
                                            <a href="{{ route($routePrefix . 'edit', $campaign) }}" class="btn btn-sm btn-primary d-inline-flex align-items-center" title="Edit">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                            <form action="{{ route($routePrefix . 'destroy', $campaign) }}" method="POST" onsubmit="return confirm('Delete this campaign permanently?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger d-inline-flex align-items-center" title="Delete">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        No seasonal campaigns yet. Click <strong>Create Campaign</strong> to add one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($campaigns->hasPages())
                    <div class="mt-3">
                        {{ $campaigns->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
