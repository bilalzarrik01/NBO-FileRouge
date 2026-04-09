@extends('layouts.portal')

@section('title', 'Subscriptions - Nador Bus Online')
@section('description', 'Review school and university subscriptions, required documents, and the submission flow.')

@section('content')
    <section class="section section-panel">
        <div class="section-heading section-heading--center">
            <p>Subscriptions</p>
            <h2>Student passes and request flow</h2>
            <span>Use the portal to understand the documents, eligibility, and sequence before you visit the office.</span>
        </div>

        <div class="cards-grid">
            @foreach ($portal['subscription_cards'] as $card)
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
                            <a href="{{ route('appointments') }}">View details</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section info-slab">
        <div class="info-slab__intro section-heading section-heading--left">
            <p>Documents</p>
            <h2>What to prepare before visiting</h2>
            <span>Having the right documents ready helps avoid back-and-forth at the office.</span>
        </div>

        <div class="features-grid">
            @foreach ($portal['appointment_cards'] as $step)
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">{{ $step['save'] }}</div>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['text'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section promo-grid">
        <article class="promo-card promo-card--blue">
            <div>
                <p>Next step</p>
                <h3>Move to appointments when you are ready.</h3>
                <span>The appointment page explains the visit flow and what happens after approval.</span>
            </div>
            <a class="button button--primary" href="{{ route('appointments') }}">Open appointments</a>
        </article>

        <article class="promo-card promo-card--rose">
            <div>
                <p>Need help</p>
                <h3>Contact the support desk.</h3>
                <span>Use the official phone number or email if you need clarification before applying.</span>
            </div>
            <a class="button button--ghost" href="{{ route('contact') }}">Go to contact</a>
        </article>
    </section>
@endsection
