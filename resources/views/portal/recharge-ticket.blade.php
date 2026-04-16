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
    @endphp

    <section class="section ticket-page">
        <div class="section-heading section-heading--center">
            <p>Recharge ticket</p>
            <h2>Your recharge receipt is ready</h2>
            <span>Keep this ticket as proof that the bus card balance was updated.</span>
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
    </section>
@endsection
