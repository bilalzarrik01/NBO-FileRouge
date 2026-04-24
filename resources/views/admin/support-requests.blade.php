@extends('layouts.admin')

@section('title', 'Support Requests - '.config('vectalia.brand.name'))
@section('description', 'Review rider support requests, update the status, and save replies from the admin area.')
@section('admin_heading', 'Support Requests')

@section('content')
    <section class="admin-support-page">
        @if (session('support_request_updated'))
            <div class="skill-alert skill-alert--success" role="status">{{ session('support_request_updated') }}</div>
        @endif

        @if ($errors->any())
            <div class="skill-alert skill-alert--error" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="admin-support-toolbar">
            <div class="admin-support-intro">
                <p>Support desk</p>
                <h2>Review and answer rider requests</h2>
                <span>Use a simple workflow: open the request, update the status, and save a short response.</span>
            </div>

            <div class="admin-support-filters" aria-label="Support request filters">
                @foreach ($filterLabels as $status => $label)
                    <a
                        class="admin-support-filter {{ $currentStatus === $status ? 'is-active' : '' }}"
                        href="{{ route('admin.support-requests.index', $status === 'all' ? [] : ['status' => $status]) }}"
                    >
                        <span>{{ $label }}</span>
                        <strong>{{ $statusCounts[$status] ?? 0 }}</strong>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="admin-support-list">
            @forelse ($supportRequests as $supportRequest)
                @php
                    $usingOldInput = old('request_id') == $supportRequest->id;
                    $selectedStatus = $usingOldInput ? old('status', $supportRequest->status) : $supportRequest->status;
                    $savedResponse = $usingOldInput ? old('response', $supportRequest->response) : $supportRequest->response;
                @endphp

                <article class="admin-support-card">
                    <div class="admin-support-card__head">
                        <div>
                            <p class="admin-support-card__eyebrow">{{ $supportRequest->reference }}</p>
                            <h2>{{ $supportRequest->subject }}</h2>
                        </div>

                        <span class="admin-support-badge" data-state="{{ $supportRequest->status }}">
                            {{ ucwords(str_replace('_', ' ', $supportRequest->status)) }}
                        </span>
                    </div>

                    <dl class="admin-support-meta">
                        <div>
                            <dt>Passenger</dt>
                            <dd>{{ $supportRequest->user?->name ?? 'Unknown user' }}</dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd>{{ $supportRequest->user?->email ?? 'Not available' }}</dd>
                        </div>
                        <div>
                            <dt>Category</dt>
                            <dd>{{ ucwords($supportRequest->category) }}</dd>
                        </div>
                        <div>
                            <dt>Created</dt>
                            <dd>{{ $supportRequest->created_at?->format('d M Y - H:i') ?? 'No timestamp' }}</dd>
                        </div>
                        <div>
                            <dt>Handled by</dt>
                            <dd>{{ $supportRequest->handler?->name ?? 'Not assigned' }}</dd>
                        </div>
                        <div>
                            <dt>Last reply</dt>
                            <dd>{{ $supportRequest->responded_at?->format('d M Y - H:i') ?? 'No reply yet' }}</dd>
                        </div>
                    </dl>

                    <div class="admin-support-message">
                        <h3>Message</h3>
                        <p>{{ $supportRequest->message }}</p>
                    </div>

                    <form class="admin-support-form" method="POST" action="{{ route('admin.support-requests.update', $supportRequest) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="request_id" value="{{ $supportRequest->id }}">
                        <input type="hidden" name="filter_status" value="{{ $currentStatus }}">

                        <div class="admin-support-form__grid">
                            <label>
                                <span>Status</span>
                                <select name="status" required>
                                    @foreach ($statusOptions as $status => $label)
                                        <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <label class="admin-support-form__wide">
                                <span>Response</span>
                                <textarea name="response" rows="5" placeholder="Write a short admin reply...">{{ $savedResponse }}</textarea>
                            </label>
                        </div>

                        <div class="admin-support-form__actions">
                            <p class="admin-support-note">
                                {{ $supportRequest->response ? 'The latest reply is saved below and can be updated.' : 'No admin reply has been saved yet.' }}
                            </p>

                            <button type="submit">Save update</button>
                        </div>
                    </form>
                </article>
            @empty
                <article class="admin-support-empty">
                    <h2>No support requests</h2>
                    <p>No rider messages match this filter yet.</p>
                </article>
            @endforelse
        </div>
    </section>
@endsection
