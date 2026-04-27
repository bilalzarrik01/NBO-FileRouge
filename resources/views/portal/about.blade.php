@extends('layouts.portal')

@section('title', 'About - Nador Bus Online')
@section('description', 'See the official service scope and key figures behind the Nador Bus Online portal.')

@section('content')
    <section class="about-hero">
        <figure class="about-hero__media">
            <img
                src="{{ asset('images/services/university-students.jpg') }}"
                alt="Students and daily riders using public transport"
            >
        </figure>

        <div class="about-hero__content">
            <p>About NBO</p>
            <h1>Digital transport service for Grand Nador riders.</h1>
            <span>
                Nador Bus Online brings tickets, card recharge, support, and service information
                into one secure portal for students, workers, families, and daily passengers.
            </span>
        </div>
    </section>

    <section class="section info-slab">
        <div class="info-slab__intro section-heading section-heading--left">
            <p>About</p>
            <h2>Built around rider needs</h2>
            <span>
                The portal keeps the most important transport actions simple: find service
                information, buy a ticket, recharge a card, and contact support.
            </span>
        </div>

        <div class="features-grid">
            @foreach ($portal['stats'] as $stat)
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">{{ $stat['value'] }}</div>
                    <h3>{{ $stat['label'] }}</h3>
                    <p>Key network information presented in a clean format for passengers and families.</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section about-story">
        <div class="about-story__copy section-heading section-heading--left">
            <p>Mission</p>
            <h2>One portal for daily mobility</h2>
            <span>
                NBO reduces the distance between passengers and the transport office. Users can
                prepare a trip, keep digital receipts, and follow support requests without moving
                between different channels.
            </span>

            <div class="about-story__points">
                <article>
                    <strong>Simple access</strong>
                    <span>Login once and manage transport services from the same account.</span>
                </article>
                <article>
                    <strong>Clear follow-up</strong>
                    <span>Every ticket, recharge, and support request keeps a reference.</span>
                </article>
            </div>
        </div>

        <figure class="about-story__media">
            <img
                src="{{ asset('images/services/contact-support.jpg') }}"
                alt="Customer support team helping passengers"
            >
        </figure>
    </section>

@endsection
