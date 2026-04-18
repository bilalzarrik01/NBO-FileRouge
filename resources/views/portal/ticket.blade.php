@extends('layouts.portal')

@section('title', 'Digital Ticket - Nador Bus Online')
@section('description', 'Digital ticket confirmation page for a Nador Bus Online order.')

@section('content')
    @php
        $meta = $order->metadata ?? [];
        $isValidated = $order->status === 'validated';
        $boarding = $meta['boarding_stop_name'] ?? 'N/A';
        $destination = $meta['destination_stop_name'] ?? 'N/A';
        $lineLabel = trim(($meta['line_code'] ?? '') . ' ' . ($meta['line_name'] ?? ''));
        $ticketCode = strtoupper(substr($order->qr_token ?? $order->reference, 0, 8));
        $payment = $order->payment;
    @endphp

    <section class="section ticket-page">
        <div class="section-heading section-heading--center">
            <p>Digital ticket</p>
            <h2>{{ $isValidated ? 'Your boarding pass is ready' : 'Confirm payment to install the ticket' }}</h2>
            <span>
                {{ $isValidated
                    ? 'Show this ticket to the driver or inspector.'
                    : 'The order is created. Confirm payment to activate the digital ticket.' }}
            </span>
        </div>

        @if (session('ticket_created'))
            @php($ticketCreated = session('ticket_created'))
            <div class="ticket-alert">
                <strong>Ticket request created: {{ $ticketCreated['reference'] }}</strong>
                <p>
                    {{ $ticketCreated['line'] }} - from {{ $ticketCreated['boarding'] }}
                    to {{ $ticketCreated['destination'] }}. Estimated amount MAD {{ $ticketCreated['amount'] }}.
                </p>
            </div>
        @endif

        @if (session('ticket_confirmed'))
            <div class="ticket-alert">
                <strong>Ticket activated successfully.</strong>
                <p>Your digital ticket is now ready for use.</p>
            </div>
        @endif

        @if (session('payment_success'))
            <div class="ticket-alert">
                <strong>Payment completed.</strong>
                <p>Your digital ticket is now ready for use.</p>
            </div>
        @endif

        @if (session('payment_cancelled'))
            <div class="ticket-alert">
                <strong>Payment cancelled.</strong>
                <p>The ticket was not activated. You can retry the Stripe payment below.</p>
            </div>
        @endif

        @if (session('payment_error'))
            <div class="ticket-alert">
                <strong>Payment could not start.</strong>
                <p>{{ session('payment_error') }}</p>
            </div>
        @endif

        @if (!$isValidated)
            <div class="support-layout">
                <div class="support-panel purchase-summary">
                    <div class="section-heading section-heading--left">
                        <p>Payment</p>
                        <h2>Confirm payment before ticket generation</h2>
                        <span>The ticket and QR code will appear only after payment confirmation.</span>
                    </div>

                    <div class="ticket-summary">
                        <div class="ticket-summary__item">
                            <span>Reference</span>
                            <strong>{{ $order->reference }}</strong>
                        </div>
                        <div class="ticket-summary__item">
                            <span>Line</span>
                            <strong>{{ $lineLabel ?: 'N/A' }}</strong>
                        </div>
                        <div class="ticket-summary__item">
                            <span>Trip</span>
                            <strong>{{ $boarding }} to {{ $destination }}</strong>
                        </div>
                        <div class="ticket-summary__item ticket-summary__item--price">
                            <span>Amount to pay</span>
                            <strong>MAD {{ number_format((float) $order->amount, 2) }}</strong>
                        </div>
                        <div class="ticket-summary__item">
                            <span>Payment method</span>
                            <strong>Stripe card</strong>
                        </div>
                        <div class="ticket-summary__item">
                            <span>Payment status</span>
                            <strong>{{ ucfirst($payment->status ?? 'pending') }}</strong>
                        </div>
                    </div>
                </div>

                <aside class="support-panel support-panel--accent">
                    <div class="section-heading section-heading--left">
                        <p>Next step</p>
                        <h2>Activate the digital ticket</h2>
                        <span>After confirmation, the order becomes validated and the QR ticket is generated.</span>
                    </div>

                    <div class="form-actions">
                        <form method="POST" action="{{ $payment ? route('payments.checkout', $payment) : route('subscriptions.confirm', $order->reference) }}">
                            @csrf
                            <button class="button button--primary" type="submit">Pay with Stripe</button>
                        </form>
                        <a class="button button--ghost" href="{{ route('subscriptions') }}">Back</a>
                    </div>
                    <p class="mini-notes__line">Test mode card: 4242 4242 4242 4242, any future date, any CVC.</p>
                </aside>
            </div>
        @else
            <div class="ticket-pass ticket-pass--boarding">
                <div class="ticket-pass__header">
                    <div class="ticket-pass__header-brand">
                        <span class="ticket-pass__brand-logo" aria-hidden="true">
                            <img src="{{ asset('images/logo/logo.png') }}" alt="">
                        </span>
                        <div>
                            <strong>BOARDING PASS</strong>
                            <span>Nador Bus Online</span>
                        </div>
                    </div>
                    <div class="ticket-pass__status is-valid">
                        Validated
                    </div>
                </div>

                <div class="ticket-pass__layout">
                    <div class="ticket-pass__side-label">
                        <span>TICKET</span>
                    </div>

                    <div class="ticket-pass__content">
                        <div class="ticket-pass__topline">
                            <div class="ticket-pass__topline-item">
                                <span>LINE</span>
                                <strong>{{ $meta['line_code'] ?? '--' }}</strong>
                            </div>
                            <div class="ticket-pass__topline-item">
                                <span>BOARDING TIME</span>
                                <strong>07:20</strong>
                            </div>
                            <div class="ticket-pass__topline-item">
                                <span>TYPE</span>
                                <strong>{{ ucfirst(str_replace('_', ' ', $order->ticket_type)) }}</strong>
                            </div>
                            <div class="ticket-pass__topline-item">
                                <span>AMOUNT</span>
                                <strong>MAD {{ number_format((float) $order->amount, 2) }}</strong>
                            </div>
                        </div>

                        <div class="ticket-pass__center">
                            <div class="ticket-pass__route">
                                <div>
                                    <span>FROM</span>
                                    <strong>{{ $boarding }}</strong>
                                </div>
                                <div>
                                    <span>PASSENGER NAME</span>
                                    <strong>{{ $meta['passenger_name'] ?? 'N/A' }}</strong>
                                </div>
                                <div>
                                    <span>TO</span>
                                    <strong>{{ $destination }}</strong>
                                </div>
                                <div>
                                    <span>DATE</span>
                                    <strong>{{ optional($order->journey_date)->format('d M Y') ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <div class="ticket-pass__icon" aria-hidden="true">
                                <img src="{{ asset('images/logo/logo.png') }}" alt="">
                            </div>
                        </div>
                    </div>

                    <div class="ticket-pass__separator" aria-hidden="true"></div>

                    <aside class="ticket-pass__aside">
                        <div class="ticket-pass__aside-block">
                            <span>REFERENCE</span>
                            <strong>{{ $order->reference }}</strong>
                        </div>
                        <div class="ticket-pass__aside-block">
                            <span>PAYMENT</span>
                            <strong>{{ ucfirst(str_replace('_', ' ', $meta['payment_method'] ?? 'card')) }}</strong>
                        </div>
                        <div class="ticket-pass__aside-block">
                            <span>QR</span>
                            <strong>{{ $ticketCode }}</strong>
                        </div>
                        <div class="ticket-pass__aside-block">
                            <span>STATUS</span>
                            <strong>Ready to use</strong>
                        </div>

                        <div class="ticket-pass__actions">
                            <button class="button button--primary" type="button" onclick="window.print()">Print ticket</button>
                            <a class="button button--ghost" href="{{ route('subscriptions') }}">Back</a>
                        </div>
                    </aside>
                </div>
            </div>
        @endif
    </section>
@endsection
