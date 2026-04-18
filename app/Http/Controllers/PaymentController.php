<?php

namespace App\Http\Controllers;

use App\Models\CardRecharge;
use App\Models\Payment;
use App\Models\TicketOrder;
use App\Services\StripeCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use RuntimeException;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use UnexpectedValueException;

class PaymentController extends Controller
{
    public function checkout(Payment $payment, StripeCheckoutService $stripe): RedirectResponse
    {
        abort_unless((int) $payment->user_id === auth()->id(), 403);

        if ($payment->status === 'paid') {
            return $this->redirectToPayable($payment, 'payment_success');
        }

        if (!$stripe->isConfigured()) {
            return redirect()->route('payments.virtual', $payment);
        }

        try {
            $session = $stripe->createCheckoutSession($payment);
        } catch (RuntimeException $exception) {
            return $this->redirectToPayable($payment, 'payment_error', $exception->getMessage());
        }

        if (!$session->url) {
            return $this->redirectToPayable($payment, 'payment_error', 'Stripe did not return a Checkout URL.');
        }

        return redirect()->away($session->url);
    }

    public function success(Request $request, StripeCheckoutService $stripe): RedirectResponse
    {
        $sessionId = (string) $request->query('session_id', '');

        abort_if($sessionId === '', 404);

        try {
            $payment = $stripe->fulfillCheckoutSession($sessionId);
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('subscriptions')
                ->with('payment_error', $exception->getMessage());
        }

        abort_unless((int) $payment->user_id === auth()->id(), 403);

        return $this->redirectToPayable($payment, 'payment_success');
    }

    public function cancel(Payment $payment, StripeCheckoutService $stripe): RedirectResponse
    {
        abort_unless((int) $payment->user_id === auth()->id(), 403);

        $payment = $stripe->cancelPayment($payment);

        return $this->redirectToPayable($payment, 'payment_cancelled');
    }

    public function virtual(Payment $payment): View
    {
        abort_unless((int) $payment->user_id === auth()->id(), 403);

        $payment->loadMissing('payable');

        return view('portal.payment-virtual', [
            'portal' => config('vectalia'),
            'payment' => $payment,
        ]);
    }

    public function virtualComplete(Request $request, Payment $payment, StripeCheckoutService $stripe): RedirectResponse
    {
        abort_unless((int) $payment->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'result' => ['required', 'in:success,failed'],
            'card_number' => ['required_if:result,success', 'nullable', 'string'],
            'expiry' => ['required_if:result,success', 'nullable', 'string'],
            'cvc' => ['required_if:result,success', 'nullable', 'string'],
        ]);

        if ($validated['result'] === 'failed') {
            $payment = $stripe->failVirtualPayment($payment);

            return $this->redirectToPayable($payment, 'payment_cancelled');
        }

        $cardNumber = preg_replace('/\D+/', '', $validated['card_number'] ?? '');

        if ($cardNumber !== '4242424242424242') {
            return back()
                ->withErrors(['card_number' => 'Use the virtual success card 4242 4242 4242 4242.'])
                ->withInput();
        }

        $payment = $stripe->fulfillVirtualPayment($payment);

        return $this->redirectToPayable($payment, 'payment_success');
    }

    public function webhook(Request $request, StripeCheckoutService $stripe): Response
    {
        $secret = config('services.stripe.webhook_secret');

        if (!$secret) {
            return response('Stripe webhook secret is not configured.', 400);
        }

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                (string) $request->header('Stripe-Signature'),
                (string) $secret,
            );
        } catch (UnexpectedValueException|SignatureVerificationException) {
            return response('Invalid Stripe webhook payload.', 400);
        }

        try {
            $sessionId = $event->data->object->id ?? null;

            if (in_array($event->type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true) && $sessionId) {
                $stripe->fulfillCheckoutSession($sessionId);
            }

            if ($event->type === 'checkout.session.async_payment_failed' && $sessionId) {
                $stripe->markFailedBySessionId($sessionId);
            }
        } catch (Throwable $exception) {
            Log::error('Stripe webhook handling failed.', [
                'event' => $event->type ?? null,
                'message' => $exception->getMessage(),
            ]);

            return response('Stripe webhook handling failed.', 500);
        }

        return response('', 200);
    }

    private function redirectToPayable(Payment $payment, string $flashKey, ?string $message = null): RedirectResponse
    {
        $payment->loadMissing('payable');
        $flashValue = $message ?: true;

        if ($payment->payable instanceof TicketOrder) {
            return redirect()
                ->route('subscriptions.show', $payment->payable->reference)
                ->with($flashKey, $flashValue);
        }

        if ($payment->payable instanceof CardRecharge) {
            return redirect()
                ->route('appointments.show', $payment->payable->reference)
                ->with($flashKey, $flashValue);
        }

        return redirect()
            ->route('services')
            ->with($flashKey, $flashValue);
    }
}
