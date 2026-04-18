<?php

namespace App\Services;

use App\Models\CardRecharge;
use App\Models\Payment;
use App\Models\TicketOrder;
use App\Models\TransportCard;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Stripe\Checkout\Session;
use Stripe\StripeClient;

class StripeCheckoutService
{
    public function isConfigured(): bool
    {
        return filled(config('services.stripe.secret'));
    }

    public function createPayment(Model $payable, string $label, string $description, ?string $customerEmail = null): Payment
    {
        return Payment::create([
            'user_id' => auth()->id(),
            'payable_type' => $payable::class,
            'payable_id' => $payable->getKey(),
            'provider' => 'stripe',
            'amount' => $payable->amount,
            'currency' => strtolower((string) config('services.stripe.currency', 'mad')),
            'status' => 'pending',
            'metadata' => [
                'label' => $label,
                'description' => $description,
                'customer_email' => $customerEmail,
            ],
        ]);
    }

    public function createCheckoutSession(Payment $payment): Session
    {
        $this->ensureConfigured();

        if ($payment->status === 'paid') {
            throw new RuntimeException('This payment is already paid.');
        }

        if (in_array($payment->status, ['failed', 'canceled'], true)) {
            $payment->forceFill([
                'status' => 'pending',
                'provider_reference' => null,
                'checkout_url' => null,
                'raw_payload' => null,
            ])->save();
        }

        if ($payment->checkout_url && $payment->provider_reference) {
            return $this->retrieveCheckoutSession($payment->provider_reference);
        }

        $metadata = $payment->metadata ?? [];
        $productData = [
            'name' => $metadata['label'] ?? 'Nador Bus Online payment',
        ];

        if (!empty($metadata['description'])) {
            $productData['description'] = $metadata['description'];
        }

        $sessionPayload = [
            'mode' => 'payment',
            'payment_method_types' => ['card'],
            'client_reference_id' => (string) $payment->id,
            'metadata' => [
                'payment_id' => (string) $payment->id,
                'payable_type' => $payment->payable_type,
                'payable_id' => (string) $payment->payable_id,
            ],
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => $payment->currency,
                    'unit_amount' => $this->toMinorAmount($payment->amount),
                    'product_data' => $productData,
                ],
            ]],
            'success_url' => route('payments.success', [], true) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('payments.cancel', ['payment' => $payment->id], true),
        ];

        if (!empty($metadata['customer_email'])) {
            $sessionPayload['customer_email'] = $metadata['customer_email'];
        }

        $session = $this->client()->checkout->sessions->create($sessionPayload);

        $payment->forceFill([
            'provider_reference' => $session->id,
            'checkout_url' => $session->url,
            'raw_payload' => $this->stripeObjectToArray($session),
        ])->save();

        return $session;
    }

    public function fulfillCheckoutSession(string $sessionId): Payment
    {
        $session = $this->retrieveCheckoutSession($sessionId);
        $payload = $this->stripeObjectToArray($session);

        if (($payload['payment_status'] ?? null) === 'unpaid') {
            throw new RuntimeException('Stripe has not marked this payment as paid yet.');
        }

        $payment = $this->findPaymentForSession($payload);

        if ((int) ($payload['amount_total'] ?? 0) !== $this->toMinorAmount($payment->amount)) {
            throw new RuntimeException('Stripe amount does not match the local payment amount.');
        }

        return DB::transaction(function () use ($payment, $payload): Payment {
            $lockedPayment = Payment::query()
                ->with('payable')
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($lockedPayment->status === 'paid') {
                return $lockedPayment;
            }

            $lockedPayment->forceFill([
                'status' => 'paid',
                'provider_reference' => $payload['id'] ?? $lockedPayment->provider_reference,
                'raw_payload' => $payload,
                'paid_at' => now(),
            ])->save();

            $this->fulfillPayable($lockedPayment);

            return $lockedPayment->refresh();
        });
    }

    public function cancelPayment(Payment $payment): Payment
    {
        return DB::transaction(function () use ($payment): Payment {
            $lockedPayment = Payment::query()
                ->with('payable')
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($lockedPayment->status === 'paid') {
                return $lockedPayment;
            }

            $lockedPayment->forceFill(['status' => 'canceled'])->save();

            if ($lockedPayment->payable instanceof TicketOrder) {
                $lockedPayment->payable->update(['status' => 'cancelled']);
            }

            if ($lockedPayment->payable instanceof CardRecharge) {
                $lockedPayment->payable->update(['status' => 'failed']);
            }

            return $lockedPayment->refresh();
        });
    }

    public function fulfillVirtualPayment(Payment $payment): Payment
    {
        return DB::transaction(function () use ($payment): Payment {
            $lockedPayment = Payment::query()
                ->with('payable')
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($lockedPayment->status === 'paid') {
                return $lockedPayment;
            }

            $lockedPayment->forceFill([
                'provider' => 'virtual',
                'provider_reference' => $lockedPayment->provider_reference ?: 'VRT-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6)),
                'status' => 'paid',
                'raw_payload' => [
                    'mode' => 'virtual',
                    'card' => '4242',
                    'paid_at' => now()->toISOString(),
                ],
                'paid_at' => now(),
            ])->save();

            $this->fulfillPayable($lockedPayment);

            return $lockedPayment->refresh();
        });
    }

    public function failVirtualPayment(Payment $payment): Payment
    {
        return DB::transaction(function () use ($payment): Payment {
            $lockedPayment = Payment::query()
                ->with('payable')
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($lockedPayment->status === 'paid') {
                return $lockedPayment;
            }

            $lockedPayment->forceFill([
                'provider' => 'virtual',
                'provider_reference' => $lockedPayment->provider_reference ?: 'VRT-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6)),
                'status' => 'failed',
                'raw_payload' => [
                    'mode' => 'virtual',
                    'failed_at' => now()->toISOString(),
                ],
            ])->save();

            if ($lockedPayment->payable instanceof TicketOrder) {
                $lockedPayment->payable->update(['status' => 'cancelled']);
            }

            if ($lockedPayment->payable instanceof CardRecharge) {
                $lockedPayment->payable->update(['status' => 'failed']);
            }

            return $lockedPayment->refresh();
        });
    }

    public function markFailedBySessionId(string $sessionId): ?Payment
    {
        $payment = Payment::query()
            ->where('provider', 'stripe')
            ->where('provider_reference', $sessionId)
            ->first();

        if (!$payment) {
            return null;
        }

        return DB::transaction(function () use ($payment): Payment {
            $lockedPayment = Payment::query()
                ->with('payable')
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($lockedPayment->status !== 'pending') {
                return $lockedPayment;
            }

            $lockedPayment->update(['status' => 'failed']);

            if ($lockedPayment->payable instanceof TicketOrder) {
                $lockedPayment->payable->update(['status' => 'cancelled']);
            }

            if ($lockedPayment->payable instanceof CardRecharge) {
                $lockedPayment->payable->update(['status' => 'failed']);
            }

            return $lockedPayment->refresh();
        });
    }

    private function fulfillPayable(Payment $payment): void
    {
        if ($payment->payable instanceof TicketOrder) {
            $this->fulfillTicket($payment->payable);
            return;
        }

        if ($payment->payable instanceof CardRecharge) {
            $this->fulfillRecharge($payment->payable);
            return;
        }

        throw new RuntimeException('Unsupported payment target.');
    }

    private function fulfillTicket(TicketOrder $order): void
    {
        if ($order->status === 'validated') {
            return;
        }

        $order->update([
            'status' => 'validated',
            'qr_token' => $order->qr_token ?? Str::upper(Str::random(32)),
            'purchased_at' => now(),
        ]);
    }

    private function fulfillRecharge(CardRecharge $recharge): void
    {
        if ($recharge->status === 'completed') {
            return;
        }

        $card = TransportCard::query()
            ->lockForUpdate()
            ->findOrFail($recharge->transport_card_id);

        $balanceBefore = (float) $card->balance;
        $balanceAfter = $balanceBefore + (float) $recharge->amount;

        $card->update([
            'balance' => $balanceAfter,
            'last_recharged_at' => now(),
        ]);

        $recharge->update([
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'status' => 'completed',
            'recharged_at' => now(),
        ]);
    }

    private function findPaymentForSession(array $payload): Payment
    {
        $paymentId = $payload['metadata']['payment_id'] ?? null;

        $query = Payment::query()->where('provider', 'stripe');

        if ($paymentId) {
            $query->whereKey($paymentId);
        } else {
            $query->where('provider_reference', $payload['id'] ?? '');
        }

        return $query->firstOrFail();
    }

    private function retrieveCheckoutSession(string $sessionId): Session
    {
        $this->ensureConfigured();

        return $this->client()->checkout->sessions->retrieve($sessionId, []);
    }

    private function client(): StripeClient
    {
        return new StripeClient((string) config('services.stripe.secret'));
    }

    private function ensureConfigured(): void
    {
        if (!config('services.stripe.secret')) {
            throw new RuntimeException('Stripe secret key is missing. Add STRIPE_SECRET to .env.');
        }
    }

    private function toMinorAmount(string|float $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }

    private function stripeObjectToArray(object $object): array
    {
        if (method_exists($object, 'toArray')) {
            return $object->toArray();
        }

        return json_decode(json_encode($object), true) ?: [];
    }
}
