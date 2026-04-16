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

    <section class="section support-layout">
        <div class="support-panel">
            <div class="section-heading section-heading--left">
                <p>Online recharge</p>
                <h2>Recharge a bus card</h2>
                <span>Enter the card number, choose an amount, and keep the recharge reference.</span>
            </div>

            @if (session('recharge_created'))
                <div class="ticket-alert">
                    <strong>Recharge completed</strong>
                    <p>
                        Reference {{ session('recharge_created.reference') }} added
                        MAD {{ session('recharge_created.amount') }}.
                        New balance: MAD {{ session('recharge_created.balance_after') }}.
                    </p>
                </div>
            @endif

            <form class="support-form" action="{{ route('appointments.store') }}" method="post">
                @csrf
                <div class="field-grid">
                    <label class="field">
                        <span>Card number</span>
                        <input type="text" name="card_number" value="{{ old('card_number') }}" placeholder="NBO-2026-0001" required>
                        @error('card_number')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="field">
                        <span>Holder name</span>
                        <input type="text" name="holder_name" value="{{ old('holder_name', auth()->user()->name) }}" placeholder="Card holder name" required>
                        @error('holder_name')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </label>
                </div>

                <div class="field-grid">
                    <label class="field">
                        <span>Amount</span>
                        <select name="amount" required>
                            <option value="10" @selected(old('amount') === '10')>MAD 10</option>
                            <option value="20" @selected(old('amount') === '20')>MAD 20</option>
                            <option value="50" @selected(old('amount') === '50')>MAD 50</option>
                            <option value="100" @selected(old('amount') === '100')>MAD 100</option>
                        </select>
                        @error('amount')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="field">
                        <span>Payment method</span>
                        <select name="payment_method" required>
                            <option value="card" @selected(old('payment_method') === 'card')>Bank card</option>
                            <option value="mobile_money" @selected(old('payment_method') === 'mobile_money')>Mobile money</option>
                            <option value="cash" @selected(old('payment_method') === 'cash')>Cash at office</option>
                        </select>
                        @error('payment_method')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </label>
                </div>

                <div class="form-actions">
                    <button class="button button--primary" type="submit">Confirm recharge</button>
                    <a class="button button--ghost" href="{{ route('contact') }}">Need help?</a>
                </div>
            </form>
        </div>

        <aside class="support-panel support-panel--accent">
            <div class="section-heading section-heading--left">
                <p>Balance</p>
                <h2>What happens after payment?</h2>
                <span>The recharge is saved with a reference and the card balance is updated immediately.</span>
            </div>

            <div class="features-grid features-grid--single">
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">01</div>
                    <h3>Find or create card</h3>
                    <p>The system searches the card number. If it does not exist, it creates it for the user.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">02</div>
                    <h3>Add amount</h3>
                    <p>The selected amount is added to the current balance.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">03</div>
                    <h3>Save proof</h3>
                    <p>A recharge reference is stored in the database for history and support.</p>
                </article>
            </div>
        </aside>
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
