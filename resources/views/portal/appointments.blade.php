@extends('layouts.portal')

@section('title', 'Recharge - Nador Bus Online')
@section('description', 'Recharge your transport card online, check the balance, and keep the recharge history in one place.')

@section('content')
    <section class="section section-panel">
        <div class="section-heading section-heading--center">
            <p>Recharge</p>
            <h2>Top up the transport card online</h2>
            <span>Check the current balance, complete the recharge, and keep the proof available for later.</span>
        </div>

        <div class="cards-grid">
            @foreach ($portal['appointment_cards'] as $card)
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
            <p>Recharge flow</p>
            <h2>How top-up works</h2>
            <span>The recharge sequence is short, clear, and designed to reduce office visits.</span>
        </div>

        <div class="features-grid">
            <article class="feature-card">
                <div class="feature-card__icon" aria-hidden="true">01</div>
                <h3>Check the balance</h3>
                <p>Confirm the card balance before starting the recharge.</p>
            </article>
            <article class="feature-card">
                <div class="feature-card__icon" aria-hidden="true">02</div>
                <h3>Choose the amount</h3>
                <p>Select the recharge value that matches your transport needs.</p>
            </article>
            <article class="feature-card">
                <div class="feature-card__icon" aria-hidden="true">03</div>
                <h3>Pay securely</h3>
                <p>Use the online payment step to validate the recharge request.</p>
            </article>
            <article class="feature-card">
                <div class="feature-card__icon" aria-hidden="true">04</div>
                <h3>Keep the history</h3>
                <p>Review previous recharges when you need proof or a quick check.</p>
            </article>
        </div>
    </section>

    <section class="section promo-grid">
        <article class="promo-card promo-card--blue">
            <div>
                <p>Tickets</p>
                <h3>Need a digital ticket too?</h3>
                <span>Open the ticket page for QR-based ticket purchase and purchase history.</span>
            </div>
            <a class="button button--primary" href="{{ route('subscriptions') }}">Open tickets</a>
        </article>

        <article class="promo-card promo-card--rose">
            <div>
                <p>Support</p>
                <h3>Need to contact the office?</h3>
                <span>The support page gives the official office address, phone, and email.</span>
            </div>
            <a class="button button--ghost" href="{{ route('contact') }}">Go to support</a>
        </article>
    </section>
@endsection
