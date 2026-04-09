@extends('layouts.portal')

@section('title', 'Contact - Nador Bus Online')
@section('description', 'Find the official contact details, address, and support entry points for Nador Bus Online.')

@section('content')
    <section class="section section-panel">
        <div class="section-heading section-heading--center">
            <p>Contact</p>
            <h2>Official support channels</h2>
            <span>Use the phone, email, or office address below for transport questions and support.</span>
        </div>

        <div class="cards-grid">
            @foreach ($portal['contact_cards'] as $card)
                <article class="route-card" style="--tone-a: {{ $card['toneA'] }}; --tone-b: {{ $card['toneB'] }};">
                    <div class="route-card__media">
                        <span class="route-card__badge">{{ $card['badge'] }}</span>
                        <span class="route-card__save">{{ $card['save'] }}</span>
                        <div class="route-card__bus" aria-hidden="true"><span></span></div>
                    </div>

                    <div class="route-card__body">
                        <div class="route-card__copy">
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['text'] }}</p>
                        </div>

                        <dl class="route-card__meta">
                            @foreach ($card['meta'] as $meta)
                                <div>
                                    <dt>{{ $meta['label'] }}</dt>
                                    <dd>{{ $meta['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        <div class="route-card__footer">
                            <strong>{{ $card['badge'] }}</strong>
                            @if ($card['badge'] === 'Phone')
                                <a href="{{ $portal['contact']['phone_href'] }}">Call now</a>
                            @elseif ($card['badge'] === 'Email')
                                <a href="{{ $portal['contact']['email_href'] }}">Write email</a>
                            @else
                                <a href="{{ route('faq') }}">View details</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section info-slab">
        <div class="info-slab__intro section-heading section-heading--left">
            <p>Office</p>
            <h2>Where to find the Nador team</h2>
            <span>The office serves the Nador network and the subscriptions portal.</span>
        </div>

        <div class="features-grid">
            @foreach ($portal['features'] as $feature)
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">{{ $feature['icon'] }}</div>
                    <h3>{{ $feature['title'] }}</h3>
                    <p>{{ $feature['text'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
