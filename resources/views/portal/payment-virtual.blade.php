@extends('layouts.portal')

@section('title', 'Virtual Stripe Checkout - Nador Bus Online')
@section('description', 'Virtual payment screen for local Stripe-style checkout testing.')

@section('content')
    @php
        $meta = $payment->metadata ?? [];
        $payable = $payment->payable;
        $isTicket = $payable instanceof \App\Models\TicketOrder;
        $isRecharge = $payable instanceof \App\Models\CardRecharge;
        $reference = $payable->reference ?? 'N/A';
        $returnRoute = $isTicket
            ? route('subscriptions.show', $reference)
            : ($isRecharge ? route('appointments.show', $reference) : route('services'));
    @endphp

    <section class="section ticket-page">
        <div class="section-heading section-heading--center">
            <p>Virtual checkout</p>
            <h2>Stripe test mode without API keys</h2>
            <span>This local screen simulates a successful Stripe payment for the project demo.</span>
        </div>

        @if ($errors->any())
            <div class="ticket-alert">
                <strong>Payment details need a small fix.</strong>
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        <div class="support-layout">
            <div class="support-panel purchase-summary">
                <div class="section-heading section-heading--left">
                    <p>Summary</p>
                    <h2>{{ $meta['label'] ?? 'Nador Bus Online payment' }}</h2>
                    <span>{{ $meta['description'] ?? 'Local virtual payment request.' }}</span>
                </div>

                <div class="ticket-summary">
                    <div class="ticket-summary__item">
                        <span>Reference</span>
                        <strong>{{ $reference }}</strong>
                    </div>
                    <div class="ticket-summary__item">
                        <span>Type</span>
                        <strong>{{ $isTicket ? 'Digital ticket' : ($isRecharge ? 'Card recharge' : 'Payment') }}</strong>
                    </div>
                    <div class="ticket-summary__item ticket-summary__item--price">
                        <span>Amount</span>
                        <strong>{{ strtoupper($payment->currency) }} {{ number_format((float) $payment->amount, 2) }}</strong>
                    </div>
                    <div class="ticket-summary__item">
                        <span>Status</span>
                        <strong>{{ ucfirst($payment->status) }}</strong>
                    </div>
                </div>
            </div>

            <aside class="support-panel support-panel--accent">
                <div class="section-heading section-heading--left">
                    <p>Test card</p>
                    <h2>Approve the virtual payment</h2>
                    <span>Use the pre-filled card to validate the payment and complete the operation.</span>
                </div>

                @if ($payment->status === 'paid')
                    <div class="form-actions">
                        <a class="button button--primary" href="{{ $returnRoute }}">Return to receipt</a>
                    </div>
                @else
                    <form class="support-form" method="POST" action="{{ route('payments.virtual.complete', $payment) }}">
                        @csrf
                        <input type="hidden" name="result" value="success">

                        <label class="field">
                            <span>Card number</span>
                            <input type="text" name="card_number" value="{{ old('card_number', '4242 4242 4242 4242') }}" required>
                        </label>

                        <div class="field-grid">
                            <label class="field">
                                <span>Expiry</span>
                                <input type="text" name="expiry" value="{{ old('expiry', '12/34') }}" required>
                            </label>

                            <label class="field">
                                <span>CVC</span>
                                <input type="text" name="cvc" value="{{ old('cvc', '123') }}" required>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button class="button button--primary" type="submit">Approve virtual payment</button>
                            <a class="button button--ghost" href="{{ $returnRoute }}">Back</a>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('payments.virtual.complete', $payment) }}">
                        @csrf
                        <input type="hidden" name="result" value="failed">
                        <div class="form-actions">
                            <button class="button button--ghost" type="submit">Simulate failed payment</button>
                        </div>
                    </form>
                @endif
            </aside>
        </div>
    </section>
@endsection
