@extends('layouts.portal')

@section('title', 'Support - Nador Bus Online')
@section('description', 'Use the official phone, email, office address, and complaint form for Nador Bus Online support.')

@section('content')
    <section class="section section-panel">
        <div class="section-heading section-heading--center">
            <p>Support</p>
            <h2>Official contact and complaint channels</h2>
            <span>Use the contact details below for questions, claims, and service support.</span>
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

    <section class="section support-layout">
        <div class="support-panel">
            <div class="section-heading section-heading--left">
                <p>Complaint form</p>
                <h2>Submit a support request</h2>
                <span>Prototype form for the NBO portal. The backend can later store requests in the database.</span>
            </div>

            <form class="support-form" action="{{ route('contact') }}" method="get">
                <div class="field-grid">
                    <label class="field">
                        <span>Name</span>
                        <input type="text" name="name" placeholder="Your full name">
                    </label>

                    <label class="field">
                        <span>Email</span>
                        <input type="email" name="email" placeholder="you@example.com">
                    </label>
                </div>

                <div class="field-grid">
                    <label class="field">
                        <span>Issue type</span>
                        <select name="issue_type">
                            <option>Ticket purchase</option>
                            <option>Card recharge</option>
                            <option>Line information</option>
                            <option>Complaint / claim</option>
                            <option>Promotion / offer</option>
                        </select>
                    </label>

                    <label class="field">
                        <span>Reference</span>
                        <input type="text" name="reference" placeholder="Ticket, card, or request reference">
                    </label>
                </div>

                <label class="field">
                    <span>Message</span>
                    <textarea name="message" rows="6" placeholder="Describe your request or complaint clearly..."></textarea>
                </label>

                <div class="form-actions">
                    <button class="button button--primary" type="submit">Send request</button>
                    <a class="button button--ghost" href="{{ route('faq') }}">Read FAQ</a>
                </div>
            </form>
        </div>

        <aside class="support-panel support-panel--accent">
            <div class="section-heading section-heading--left">
                <p>Tracking</p>
                <h2>How support is handled</h2>
                <span>Keep your reference number, then follow the progress of the request from the support desk.</span>
            </div>

            <div class="features-grid features-grid--single">
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">01</div>
                    <h3>Submit</h3>
                    <p>Fill the form or contact the office by phone or email.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">02</div>
                    <h3>Reference</h3>
                    <p>Receive a reference number to follow the request later.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">03</div>
                    <h3>Resolve</h3>
                    <p>The team reviews the issue and provides the answer or correction.</p>
                </article>
            </div>

            <div class="mini-notes">
                <p><strong>Email:</strong> {{ $portal['contact']['email'] }}</p>
                <p><strong>Phone:</strong> {{ $portal['contact']['phone_display'] }}</p>
                <p><strong>Address:</strong> {{ $portal['contact']['address'] }}</p>
            </div>
        </aside>
    </section>

    <section class="section promo-grid">
        <article class="promo-card promo-card--blue">
            <div>
                <p>Lines</p>
                <h3>Need route information?</h3>
                <span>Open the lines page to check the service network and schedule overview.</span>
            </div>
            <a class="button button--primary" href="{{ route('services') }}">Open lines</a>
        </article>

        <article class="promo-card promo-card--rose">
            <div>
                <p>Offers</p>
                <h3>Check promotions and student offers.</h3>
                <span>We can add a dedicated promotions page next if you want it fully separated.</span>
            </div>
            <a class="button button--ghost" href="{{ route('about') }}">Read about</a>
        </article>
    </section>
@endsection
