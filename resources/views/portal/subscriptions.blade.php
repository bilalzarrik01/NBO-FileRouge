@extends('layouts.portal')

@section('title', 'Tickets - Nador Bus Online')
@section('description', 'Buy digital bus tickets, generate QR codes, and review your ticket history in Nador Bus Online.')

@section('content')
    @php
        $firstLine = $lineOptions->first();
        $selectedLineId = (int) old('line_id', $firstLine['id'] ?? 0);
        $selectedLine = $lineOptions->firstWhere('id', $selectedLineId) ?? $firstLine;
        $selectedStops = $selectedLine['stops'] ?? [];
        $selectedTicketType = old('ticket_type', $ticketTypes[0]['value'] ?? 'single');
        $selectedPaymentMethod = old('payment_method', 'card');
        $selectedBoardingId = old('boarding_stop_id', $selectedStops[0]['id'] ?? null);
        $selectedDestinationId = old('destination_stop_id', $selectedStops[1]['id'] ?? ($selectedStops[0]['id'] ?? null));
    @endphp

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

    @if (session('ticket_success'))
        @php($ticketSuccess = session('ticket_success'))
        <section class="section ticket-alert">
            <strong>Ticket request created: {{ $ticketSuccess['reference'] }}</strong>
            <p>
                {{ $ticketSuccess['line'] }} - from {{ $ticketSuccess['boarding'] }}
                to {{ $ticketSuccess['destination'] }}. Estimated amount MAD {{ $ticketSuccess['amount'] }}.
            </p>
        </section>
    @endif

    @if ($lineOptions->isNotEmpty())
        <section class="section support-layout" id="purchase">
            <div class="support-panel support-form">
                <div class="section-heading section-heading--left">
                    <p>Purchase flow</p>
                    <h2>Choose where you board and where you go</h2>
                    <span>Select the line, boarding stop, destination stop, then continue to payment.</span>
                </div>

                <form
                    class="support-form"
                    method="POST"
                    action="{{ route('subscriptions.store') }}"
                    data-ticket-purchase
                    data-line-stops='@json($lineOptions->values())'
                    data-ticket-types='@json($ticketTypes)'
                    data-selected-line="{{ $selectedLineId }}"
                    data-selected-boarding="{{ $selectedBoardingId }}"
                    data-selected-destination="{{ $selectedDestinationId }}"
                    data-selected-ticket="{{ $selectedTicketType }}"
                    data-selected-payment="{{ $selectedPaymentMethod }}"
                >
                    @csrf

                    <div class="field-grid">
                        <label class="field">
                            <span>Passenger name</span>
                            <input type="text" name="passenger_name" value="{{ old('passenger_name') }}" placeholder="Full name">
                            @error('passenger_name')<small class="field-error">{{ $message }}</small>@enderror
                        </label>

                        <label class="field">
                            <span>Email</span>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com">
                            @error('email')<small class="field-error">{{ $message }}</small>@enderror
                        </label>
                    </div>

                    <div class="field-grid">
                        <label class="field">
                            <span>Line</span>
                            <select name="line_id" data-line-select>
                                @foreach ($lineOptions as $line)
                                    <option value="{{ $line['id'] }}" @selected((int) $selectedLineId === (int) $line['id'])>
                                        {{ $line['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('line_id')<small class="field-error">{{ $message }}</small>@enderror
                        </label>

                        <label class="field">
                            <span>Boarding stop</span>
                            <select name="boarding_stop_id" data-boarding-select>
                                @foreach ($selectedStops as $stop)
                                    <option value="{{ $stop['id'] }}" @selected((int) $selectedBoardingId === (int) $stop['id'])>
                                        {{ $stop['name'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('boarding_stop_id')<small class="field-error">{{ $message }}</small>@enderror
                        </label>

                        <label class="field">
                            <span>Destination stop</span>
                            <select name="destination_stop_id" data-destination-select>
                                @foreach ($selectedStops as $stop)
                                    <option value="{{ $stop['id'] }}" @selected((int) $selectedDestinationId === (int) $stop['id'])>
                                        {{ $stop['name'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('destination_stop_id')<small class="field-error">{{ $message }}</small>@enderror
                        </label>

                        <label class="field">
                            <span>Journey date</span>
                            <input type="date" name="journey_date" value="{{ old('journey_date') }}">
                            @error('journey_date')<small class="field-error">{{ $message }}</small>@enderror
                        </label>
                    </div>

                    <div class="field-grid">
                        <label class="field">
                            <span>Ticket type</span>
                            <select name="ticket_type" data-ticket-type-select>
                                @foreach ($ticketTypes as $type)
                                    <option
                                        value="{{ $type['value'] }}"
                                        @selected($selectedTicketType === $type['value'])
                                    >
                                        {{ $type['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('ticket_type')<small class="field-error">{{ $message }}</small>@enderror
                            <small class="mini-notes__line">Fare is calculated from the selected line.</small>
                        </label>

                        <label class="field">
                            <span>Payment method</span>
                            <select name="payment_method" data-payment-method-select>
                                <option value="card" @selected($selectedPaymentMethod === 'card')>Card</option>
                                <option value="mobile_money" @selected($selectedPaymentMethod === 'mobile_money')>Mobile money</option>
                                <option value="cash" @selected($selectedPaymentMethod === 'cash')>Cash at office</option>
                            </select>
                            @error('payment_method')<small class="field-error">{{ $message }}</small>@enderror
                        </label>
                    </div>

                    <div class="form-actions">
                        <button class="button button--primary" type="submit">Continue to payment</button>
                        <p class="mini-notes__line">The request stays pending until the payment is confirmed.</p>
                    </div>
                </form>
            </div>

            <aside class="support-panel support-panel--accent purchase-summary">
                <div class="section-heading section-heading--left">
                    <p>Summary</p>
                    <h2>Ticket checkout</h2>
                    <span>Review the line, stop points, and estimated amount before payment.</span>
                </div>

                <div class="ticket-summary">
                    <div class="ticket-summary__item">
                        <span>Line</span>
                        <strong data-summary-line>{{ $selectedLine['label'] ?? 'Select a line' }}</strong>
                    </div>
                    <div class="ticket-summary__item">
                        <span>Boarding</span>
                        <strong data-summary-boarding>{{ $selectedStops[0]['name'] ?? 'Select a stop' }}</strong>
                    </div>
                    <div class="ticket-summary__item">
                        <span>Destination</span>
                        <strong data-summary-destination>{{ $selectedStops[1]['name'] ?? $selectedStops[0]['name'] ?? 'Select a stop' }}</strong>
                    </div>
                    <div class="ticket-summary__item ticket-summary__item--price">
                        <span>Estimated fare</span>
                        <strong data-summary-price>MAD 0.00</strong>
                    </div>
                    <div class="ticket-summary__item">
                        <span>Payment</span>
                        <strong data-summary-payment>
                            {{ $selectedPaymentMethod === 'mobile_money' ? 'Mobile money' : ($selectedPaymentMethod === 'cash' ? 'Cash at office' : 'Card') }}
                        </strong>
                    </div>
                </div>

                <div class="mini-notes">
                    <p>1. Choose the line and the stops on that line.</p>
                    <p>2. Select the ticket type and payment method.</p>
                    <p>3. Submit the request to move to payment.</p>
                </div>
            </aside>
        </section>
    @else
        <section class="section ticket-alert">
            <strong>No transport lines available yet.</strong>
            <p>Run the transport seeder to load the ticket purchase options.</p>
        </section>
    @endif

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
