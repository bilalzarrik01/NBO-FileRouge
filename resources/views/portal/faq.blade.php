@extends('layouts.portal')

@section('title', 'FAQ - Nador Bus Online')
@section('description', 'Read the most common questions about tickets, recharge, office location, and support.')

@section('content')
    <section class="section section-panel">
        <div class="section-heading section-heading--center">
            <p>FAQ</p>
            <h2>Questions we get most often</h2>
            <span>Quick answers help riders move faster through ticketing, recharge, and support steps.</span>
        </div>

        <div class="features-grid">
            @foreach ($portal['faq'] as $faq)
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">?</div>
                    <h3>{{ $faq['question'] }}</h3>
                    <p>{{ $faq['answer'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section promo-grid">
        <article class="promo-card promo-card--blue">
            <div>
                <p>Need tickets</p>
                <h3>Check the tickets page first.</h3>
                <span>It explains digital ticket types, QR codes, and the purchase flow.</span>
            </div>
            <a class="button button--primary" href="{{ route('subscriptions') }}">Open tickets</a>
        </article>

        <article class="promo-card promo-card--rose">
            <div>
                <p>Need support</p>
                <h3>Go to contact for the official address.</h3>
                <span>Use the support details if you need help with a claim or request.</span>
            </div>
            <a class="button button--ghost" href="{{ route('contact') }}">Go to contact</a>
        </article>
    </section>
@endsection
