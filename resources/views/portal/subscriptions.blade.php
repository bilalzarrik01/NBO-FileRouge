@extends('layouts.portal')

@section('title', 'Tickets - Nador Bus Online')
@section('description', 'Buy digital bus tickets, generate QR codes, and review your ticket history in Nador Bus Online.')

@section('content')
    <section class="section section-panel">
        <div class="section-heading section-heading--center">
            <p>Tickets</p>
            <h2>Digital ticketing made simple</h2>
            <span>Choose the right ticket type, complete payment, and keep the digital ticket on your account.</span>
        </div>

        <div class="cards-grid">
            @foreach ($portal['subscription_cards'] as $card)
                <article class="route-card" style="--tone-a: {{ $card['toneA'] }}; --tone-b: {{ $card['toneB'] }};">
                    <div class="route-card__media">
                        <img
                            class="route-card__image"
                            src="{{ asset($card['image']) }}"
                            alt="{{ $card['image_alt'] }}"
                        >
                        <span class="route-card__badge">{{ $card['badge'] }}</span>
                        <span class="route-card__save">{{ $card['save'] }}</span>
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
                            <a href="{{ route('contact') }}">Need help?</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section info-slab">
        <div class="info-slab__intro section-heading section-heading--left">
            <p>Purchase flow</p>
            <h2>How the ticket journey works</h2>
            <span>The flow is built to remove queues and keep the ticket available in a digital form.</span>
        </div>

        <div class="features-grid">
            <article class="feature-card">
                <div class="feature-card__icon" aria-hidden="true">01</div>
                <h3>Choose a ticket</h3>
                <p>Select the right ticket type for your trip or daily usage.</p>
            </article>
            <article class="feature-card">
                <div class="feature-card__icon" aria-hidden="true">02</div>
                <h3>Pay online</h3>
                <p>Complete the payment flow securely from the portal.</p>
            </article>
            <article class="feature-card">
                <div class="feature-card__icon" aria-hidden="true">03</div>
                <h3>Download QR code</h3>
                <p>Receive the digital ticket and QR code once payment is validated.</p>
            </article>
            <article class="feature-card">
                <div class="feature-card__icon" aria-hidden="true">04</div>
                <h3>View history</h3>
                <p>Keep track of past purchases for future trips and support checks.</p>
            </article>
        </div>
    </section>

    <section class="section promo-grid">
        <article class="promo-card promo-card--blue">
            <div>
                <p>Recharge</p>
                <h3>Need to top up a card instead?</h3>
                <span>Open the recharge page to check the balance and load credit online.</span>
            </div>
            <a class="button button--primary" href="{{ route('appointments') }}">Open recharge</a>
        </article>

        <article class="promo-card promo-card--rose">
            <div>
                <p>Support</p>
                <h3>Questions about ticketing?</h3>
                <span>The support page lists the office, email, and phone number for help.</span>
            </div>
            <a class="button button--ghost" href="{{ route('contact') }}">Go to support</a>
        </article>
    </section>
@endsection
