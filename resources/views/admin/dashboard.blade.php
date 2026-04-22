@extends('layouts.admin')

@section('title', 'Admin Dashboard - '.config('vectalia.brand.name'))
@section('description', 'Track ticketing, recharge, support, and network operations from the Nador Bus Online admin dashboard.')

@section('content')
    @php
        $firstName = collect(preg_split('/\s+/', trim(auth()->user()->name)))
            ->filter()
            ->first() ?? auth()->user()->name;

        $passengerCard = $summaryCards[0];
        $revenueCard = $summaryCards[1];
        $queueCard = $summaryCards[2];
        $coverageCard = $summaryCards[3];

        $chartBars = collect($statusPanels)
            ->map(function ($panel) {
                $label = match ($panel['title']) {
                    'Ticket orders' => 'Tickets',
                    'Card recharges' => 'Recharge',
                    'Support cases' => 'Support',
                    default => 'Appointments',
                };

                return [
                    'label' => $label,
                    'value' => collect($panel['items'])->sum('count'),
                ];
            })
            ->concat([
                ['label' => 'Lines', 'value' => count($networkLines)],
                ['label' => 'Promos', 'value' => count($promotionHighlights)],
            ])
            ->take(6)
            ->values();

        $maxBarValue = max(1, $chartBars->max('value'));
        $highlightIndex = $chartBars->search(fn ($item) => $item['value'] === $maxBarValue);
        $averageBarValue = max(1, (int) round($chartBars->avg('value') ?: 1));
        $highlightDelta = max(0, (int) round((($maxBarValue - $averageBarValue) / $averageBarValue) * 100));

        $sparkPoints = $chartBars->values()
            ->map(function ($item, $index) use ($chartBars, $maxBarValue) {
                $segments = max(1, $chartBars->count() - 1);
                $x = $chartBars->count() === 1 ? 12 : 12 + (($index / $segments) * 240);
                $y = 84 - (($item['value'] / $maxBarValue) * 54);

                return round($x, 1).','.round($y, 1);
            })
            ->implode(' ');

        $sparkArea = '12,88 '.$sparkPoints.' 252,88';

        $historyRows = collect($recentTickets)
            ->take(3)
            ->map(function ($item) {
                preg_match('/MAD [0-9.,]+/', $item['subtitle'], $matches);

                return [
                    'badge' => 'TK',
                    'name' => $item['title'],
                    'detail' => trim((string) preg_replace('/\s-\sMAD [0-9.,]+$/', '', $item['subtitle'])) ?: $item['meta'],
                    'flow' => 'Ticket order',
                    'updated' => $item['date'],
                    'status' => $item['status'],
                    'amount' => $matches[0] ?? 'MAD 0.00',
                ];
            })
            ->concat(
                collect($recentRecharges)
                    ->take(3)
                    ->map(function ($item) {
                        preg_match('/MAD [0-9.,]+/', $item['subtitle'], $matches);

                        return [
                            'badge' => 'RC',
                            'name' => $item['title'],
                            'detail' => trim((string) preg_replace('/\s-\sMAD [0-9.,]+$/', '', $item['subtitle'])) ?: $item['meta'],
                            'flow' => 'Card recharge',
                            'updated' => $item['date'],
                            'status' => $item['status'],
                            'amount' => $matches[0] ?? 'MAD 0.00',
                        ];
                    })
            )
            ->take(6)
            ->values();
    @endphp

    <section class="admin-stage">
        @if (session('line_created'))
            <div class="admin-notice admin-notice--success" role="status">
                {{ session('line_created') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="admin-notice admin-notice--error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="admin-stage__header">
            <div class="admin-stage__copy">
                <p class="admin-stage__eyebrow">Admin operations dashboard</p>
                <h1 class="admin-stage__title">Welcome Back, <span>{{ $firstName }}</span></h1>
                <p class="admin-stage__description">
                    Review ticket flow, recharge volume, rider activity, and support pressure from one clean
                    operational surface.
                </p>
            </div>

            <div class="admin-stage__controls">
                <div class="admin-chip">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="4" y="5" width="16" height="15" rx="3"></rect>
                        <path d="M8 3v4"></path>
                        <path d="M16 3v4"></path>
                        <path d="M4 10h16"></path>
                    </svg>
                    <span>{{ now()->subDays(60)->format('d M, Y') }} - {{ now()->format('d M, Y') }}</span>
                </div>

                <a class="admin-chip admin-chip--action" href="{{ route('services') }}">
                    <span>+</span>
                    <span>Open Portal</span>
                </a>
            </div>
        </div>

        <div class="admin-dashboard-grid">
            <div class="admin-wallet-stack">
                <article class="admin-panel">
                    <div class="admin-panel__head">
                        <div>
                            <p class="admin-panel__eyebrow">Revenue wallet</p>
                            <h2>{{ $revenueCard['label'] }}</h2>
                        </div>

                        <span class="admin-link-round" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M8 16L16 8"></path>
                                <path d="M10 8h6v6"></path>
                            </svg>
                        </span>
                    </div>

                    <div class="admin-wallet-card">
                        <div class="admin-wallet-card__top">
                            <span class="admin-wallet-card__brand">NBO Treasury</span>
                            <small>Operational balance</small>
                        </div>

                        <div class="admin-wallet-card__body">
                            <strong>{{ $revenueCard['value'] }}</strong>
                            <p>{{ $revenueCard['caption'] }}</p>
                        </div>

                        <div class="admin-wallet-card__meta">
                            <span>Updated</span>
                            <span>{{ $updatedAt }}</span>
                        </div>
                    </div>
                </article>

                <article class="admin-panel admin-panel--mini">
                    <div class="admin-panel__head">
                        <div>
                            <p class="admin-panel__eyebrow">Audience</p>
                            <h2>{{ $passengerCard['label'] }}</h2>
                        </div>
                        <span class="admin-bubble">Live</span>
                    </div>

                    <strong class="admin-emphasis">{{ $passengerCard['value'] }}</strong>
                    <p class="admin-muted-copy">{{ $passengerCard['caption'] }}</p>
                </article>
            </div>

            <article class="admin-panel admin-panel--chart">
                <div class="admin-chart-header">
                    <div class="admin-chart-header__copy">
                        <span class="admin-chart-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <rect x="4" y="6" width="16" height="12" rx="3"></rect>
                                <path d="M8 11h8"></path>
                                <path d="M8 15h5"></path>
                            </svg>
                        </span>
                        <div>
                            <p class="admin-panel__eyebrow">Activity board</p>
                            <h2>Platform flow overview</h2>
                            <p class="admin-muted-copy">
                                Live mix across transactions, support queues, route coverage, and promotions.
                            </p>
                        </div>
                    </div>

                    <div class="admin-toggle" aria-label="Chart mode">
                        <span>Monthly</span>
                        <span class="is-active">Live</span>
                    </div>
                </div>

                @if ($highlightDelta > 0)
                    <span class="admin-growth-tag">+{{ $highlightDelta }}%</span>
                @endif

                <div class="admin-chart">
                    @foreach ($chartBars as $index => $bar)
                        <div class="admin-chart__column">
                            <span class="admin-chart__value">{{ number_format($bar['value']) }}</span>
                            <div
                                class="admin-bar {{ $index === $highlightIndex ? 'admin-bar--active' : '' }}"
                                style="height: {{ 68 + (($bar['value'] / $maxBarValue) * 130) }}px;"
                            ></div>
                            <span class="admin-chart__label">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>

            <div class="admin-side-stack">
                <article class="admin-panel admin-panel--balance">
                    <div class="admin-panel__head">
                        <div>
                            <p class="admin-panel__eyebrow">Payment goal</p>
                            <h2>Total platform balance</h2>
                        </div>

                        <span class="admin-link-round" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M8 16L16 8"></path>
                                <path d="M10 8h6v6"></path>
                            </svg>
                        </span>
                    </div>

                    <strong class="admin-balance-figure">{{ $heroMetrics[0]['value'] }}</strong>
                    <p class="admin-muted-copy">{{ $coverageCard['caption'] }}</p>

                    <div class="admin-spark">
                        <svg viewBox="0 0 264 92" preserveAspectRatio="none" aria-hidden="true">
                            <polygon points="{{ $sparkArea }}" class="admin-spark__area"></polygon>
                            <polyline points="{{ $sparkPoints }}" class="admin-spark__line"></polyline>
                        </svg>
                    </div>

                    <div class="admin-action-row">
                        <a class="admin-soft-button admin-soft-button--primary" href="{{ route('subscriptions') }}">Send</a>
                        <a class="admin-soft-button" href="{{ route('appointments') }}">Receive</a>
                    </div>
                </article>

                <article class="admin-panel admin-panel--metric">
                    <div class="admin-panel__head">
                        <div>
                            <p class="admin-panel__eyebrow">Queue control</p>
                            <h2>{{ $queueCard['label'] }}</h2>
                        </div>
                        <span class="admin-bubble">{{ $heroMetrics[2]['value'] }}</span>
                    </div>

                    <strong class="admin-emphasis">{{ $queueCard['value'] }}</strong>
                    <p class="admin-muted-copy">{{ $queueCard['caption'] }}</p>
                </article>

                <article class="admin-panel admin-panel--support">
                    <div class="admin-panel__head">
                        <div>
                            <p class="admin-panel__eyebrow">Support desk</p>
                            <h2>Recent support requests</h2>
                        </div>

                        <span class="admin-link-round" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M8 16L16 8"></path>
                                <path d="M10 8h6v6"></path>
                            </svg>
                        </span>
                    </div>

                    @if (count($recentSupportRequests))
                        <div class="admin-support-list">
                            @foreach (array_slice($recentSupportRequests, 0, 3) as $item)
                                <div class="admin-support-item">
                                    <div class="admin-support-item__identity">
                                        <span class="admin-mini-avatar">{{ strtoupper(substr($item['title'], 0, 2)) }}</span>
                                        <div>
                                            <strong>{{ $item['title'] }}</strong>
                                            <p>{{ $item['subtitle'] }}</p>
                                        </div>
                                    </div>
                                    <span class="admin-status-tag">{{ $item['status'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="admin-muted-copy">No support activity has been recorded yet.</p>
                    @endif

                    <div class="admin-avatar-strip">
                        @foreach (array_slice($networkLines, 0, 4) as $line)
                            <span class="admin-avatar-pill">{{ $line['code'] }}</span>
                        @endforeach
                        <span class="admin-avatar-pill admin-avatar-pill--accent">+{{ count($promotionHighlights) }}</span>
                    </div>

                    @if (count($promotionHighlights))
                        <div class="admin-promo-stack">
                            @foreach (array_slice($promotionHighlights, 0, 2) as $promotion)
                                <div class="admin-promo-stack__item">
                                    <strong>{{ $promotion['title'] }}</strong>
                                    <small>{{ $promotion['status'] }} - {{ $promotion['window'] }}</small>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
            </div>

            <article class="admin-panel admin-panel--line-form">
                <div class="admin-panel__head">
                    <div>
                        <p class="admin-panel__eyebrow">Simple create flow</p>
                        <h2>Add a new transport line</h2>
                        <p class="admin-muted-copy">
                            Fill these basic fields and the line will be stored directly in
                            <code>transport_lines</code>.
                        </p>
                    </div>

                    <span class="admin-link-round" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 5v14"></path>
                            <path d="M5 12h14"></path>
                        </svg>
                    </span>
                </div>

                <form class="admin-form-grid" method="POST" action="{{ route('admin.lines.store') }}">
                    @csrf

                    <label class="admin-field">
                        <span>Code</span>
                        <input type="text" name="code" value="{{ old('code') }}" placeholder="L06" required>
                    </label>

                    <label class="admin-field">
                        <span>Name</span>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Centre - Aeroport" required>
                    </label>

                    <label class="admin-field">
                        <span>Origin</span>
                        <input type="text" name="origin" value="{{ old('origin') }}" placeholder="Centre Ville" required>
                    </label>

                    <label class="admin-field">
                        <span>Destination</span>
                        <input type="text" name="destination" value="{{ old('destination') }}" placeholder="Aeroport" required>
                    </label>

                    <label class="admin-field">
                        <span>Single fare</span>
                        <input type="number" step="0.01" min="0" name="fare_single" value="{{ old('fare_single', '5.00') }}" required>
                    </label>

                    <label class="admin-field">
                        <span>Day pass</span>
                        <input type="number" step="0.01" min="0" name="fare_day_pass" value="{{ old('fare_day_pass', '18.00') }}" required>
                    </label>

                    <label class="admin-field">
                        <span>Student fare</span>
                        <input type="number" step="0.01" min="0" name="fare_student" value="{{ old('fare_student', '3.00') }}" required>
                    </label>

                    <label class="admin-field">
                        <span>Sort order</span>
                        <input type="number" min="0" name="sort_order" value="{{ old('sort_order') }}" placeholder="Auto">
                    </label>

                    <label class="admin-field admin-field--wide">
                        <span>Description</span>
                        <textarea name="description" rows="4" placeholder="Short description for the line">{{ old('description') }}</textarea>
                    </label>

                    <div class="admin-form-actions admin-field--wide">
                        <label class="admin-checkbox">
                            <input type="checkbox" name="active" value="1" @checked(old('active', true))>
                            <span>Line is active</span>
                        </label>

                        <button class="admin-submit" type="submit">Add line</button>
                    </div>
                </form>
            </article>

            <article class="admin-panel admin-panel--history">
                <div class="admin-panel__head">
                    <div>
                        <p class="admin-panel__eyebrow">Operations ledger</p>
                        <h2>Payment history</h2>
                        <p class="admin-muted-copy">
                            Recent ticket and recharge activity captured across the admin dashboard.
                        </p>
                    </div>

                    <span class="admin-link-round" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M8 16L16 8"></path>
                            <path d="M10 8h6v6"></path>
                        </svg>
                    </span>
                </div>

                @if ($historyRows->isNotEmpty())
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Operation</th>
                                    <th>Flow</th>
                                    <th>Updated</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($historyRows as $row)
                                    <tr>
                                        <td>
                                            <div class="admin-table__identity">
                                                <span class="admin-table__badge">{{ $row['badge'] }}</span>
                                                <div>
                                                    <strong>{{ $row['name'] }}</strong>
                                                    <small>{{ $row['detail'] }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $row['flow'] }}</td>
                                        <td>{{ $row['updated'] }}</td>
                                        <td><span class="admin-status-tag">{{ $row['status'] }}</span></td>
                                        <td class="admin-table__amount">{{ $row['amount'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="admin-muted-copy">No payments are available yet.</p>
                @endif
            </article>
        </div>
    </section>
@endsection
