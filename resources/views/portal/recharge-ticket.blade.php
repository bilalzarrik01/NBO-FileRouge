@extends('layouts.portal')

@section('title', 'Recharge Ticket - Nador Bus Online')
@section('description', 'Recharge confirmation ticket for a Nador Bus Online transport card.')

@section('content')
    @php
        $card = $recharge->card;
        $meta = $recharge->metadata ?? [];
        $holderName = $card->holder_name ?? $meta['holder_name'] ?? 'N/A';
        $cardNumber = $card->card_number ?? $meta['card_number'] ?? 'N/A';
        $ticketCode = strtoupper(substr($recharge->reference, -6));
        $payment = $recharge->payment;
        $isCompleted = $recharge->status === 'completed';
    @endphp

    <section class="section ticket-page">
        <div class="section-heading section-heading--center">
            <p>Recharge ticket</p>
            <h2>{{ $isCompleted ? 'Your recharge receipt is ready' : 'Complete payment to recharge the card' }}</h2>
            <span>
                {{ $isCompleted
                    ? 'Keep this ticket as proof that the bus card balance was updated.'
                    : 'The recharge request is pending until Stripe confirms the payment.' }}
            </span>
        </div>

        @if (session('recharge_created'))
            <div class="ticket-alert">
                <strong>Recharge completed: {{ session('recharge_created.reference') }}</strong>
                <p>
                    MAD {{ session('recharge_created.amount') }} added.
                    New balance: MAD {{ session('recharge_created.balance_after') }}.
                </p>
            </div>
        @endif

        @if (session('payment_success'))
            <div class="ticket-alert">
                <strong>Payment completed.</strong>
                <p>The bus card balance was updated successfully.</p>
            </div>
        @endif

        @if (session('payment_cancelled'))
            <div class="ticket-alert">
                <strong>Payment cancelled.</strong>
                <p>The recharge was not applied. You can retry the Stripe payment below.</p>
            </div>
        @endif

        @if (session('payment_error'))
            <div class="ticket-alert">
                <strong>Payment could not start.</strong>
                <p>{{ session('payment_error') }}</p>
            </div>
        @endif

        @if (!$isCompleted)
            <div class="support-layout">
                <div class="support-panel purchase-summary">
                    <div class="section-heading section-heading--left">
                        <p>Payment</p>
                        <h2>Confirm the Stripe payment</h2>
                        <span>The card balance changes only after Stripe confirms the payment.</span>
                    </div>

                    <div class="ticket-summary">
                        <div class="ticket-summary__item">
                            <span>Reference</span>
                            <strong>{{ $recharge->reference }}</strong>
                        </div>
                        <div class="ticket-summary__item">
                            <span>Card</span>
                            <strong>{{ $cardNumber }}</strong>
                        </div>
                        <div class="ticket-summary__item ticket-summary__item--price">
                            <span>Amount to pay</span>
                            <strong>MAD {{ number_format((float) $recharge->amount, 2) }}</strong>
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
                        <h2>Pay with Stripe Checkout</h2>
                        <span>Stripe opens a hosted payment page and returns here after payment.</span>
                    </div>

                    <div class="form-actions">
                        @if ($payment)
                            <form method="POST" action="{{ route('payments.checkout', $payment) }}">
                                @csrf
                                <button class="button button--primary" type="submit">Pay with Stripe</button>
                            </form>
                        @endif
                        <a class="button button--ghost" href="{{ route('appointments') }}">Back</a>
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
                        <strong>RECHARGE TICKET</strong>
                        <span>Nador Bus Online</span>
                    </div>
                </div>
                <div class="ticket-pass__status is-valid">Completed</div>
            </div>

            <div class="ticket-pass__layout">
                <div class="ticket-pass__side-label">
                    <span>RECHARGE</span>
                </div>

                <div class="ticket-pass__content">
                    <div class="ticket-pass__topline">
                        <div class="ticket-pass__topline-item">
                            <span>AMOUNT</span>
                            <strong>MAD {{ number_format((float) $recharge->amount, 2) }}</strong>
                        </div>
                        <div class="ticket-pass__topline-item">
                            <span>BEFORE</span>
                            <strong>MAD {{ number_format((float) $recharge->balance_before, 2) }}</strong>
                        </div>
                        <div class="ticket-pass__topline-item">
                            <span>AFTER</span>
                            <strong>MAD {{ number_format((float) $recharge->balance_after, 2) }}</strong>
                        </div>
                        <div class="ticket-pass__topline-item">
                            <span>METHOD</span>
                            <strong>{{ ucfirst(str_replace('_', ' ', $recharge->payment_method ?? 'card')) }}</strong>
                        </div>
                    </div>

                    <div class="ticket-pass__center">
                        <div class="ticket-pass__route">
                            <div>
                                <span>CARD NUMBER</span>
                                <strong>{{ $cardNumber }}</strong>
                            </div>
                            <div>
                                <span>HOLDER NAME</span>
                                <strong>{{ $holderName }}</strong>
                            </div>
                            <div>
                                <span>DATE</span>
                                <strong>{{ optional($recharge->recharged_at)->format('d M Y') ?? 'N/A' }}</strong>
                            </div>
                            <div>
                                <span>STATUS</span>
                                <strong>Balance updated</strong>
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
                        <strong>{{ $recharge->reference }}</strong>
                    </div>
                    <div class="ticket-pass__aside-block">
                        <span>CODE</span>
                        <strong>{{ $ticketCode }}</strong>
                    </div>
                    <div class="ticket-pass__aside-block">
                        <span>TYPE</span>
                        <strong>Card recharge</strong>
                    </div>
                    <div class="ticket-pass__aside-block">
                        <span>STATUS</span>
                        <strong>Ready</strong>
                    </div>

                    <div class="ticket-pass__actions">
                        <button class="button button--primary" type="button" onclick="window.print()">Print receipt</button>
                        <a class="button button--ghost" href="{{ route('appointments') }}">Back</a>
                    </div>
                </aside>
            </div>
        </div>
        @endif
    </section>
@endsection
