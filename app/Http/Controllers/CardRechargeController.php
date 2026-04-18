<?php

namespace App\Http\Controllers;

use App\Models\CardRecharge;
use App\Models\TransportCard;
use App\Services\StripeCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CardRechargeController extends Controller
{
    public function store(Request $request, StripeCheckoutService $stripe): RedirectResponse
    {
        $validated = $request->validate([
            'card_number' => ['required', 'string', 'max:40'],
            'holder_name' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:5', 'max:500'],
            'payment_method' => ['required', 'in:card'],
        ]);

        $recharge = DB::transaction(function () use ($validated) {
            $card = TransportCard::firstOrCreate(
                ['card_number' => $validated['card_number']],
                [
                    'user_id' => auth()->id(),
                    'holder_name' => $validated['holder_name'],
                    'card_type' => 'standard',
                    'status' => 'active',
                    'balance' => 0,
                    'issued_at' => now(),
                ],
            );

            $balanceBefore = (float) $card->balance;
            $amount = (float) $validated['amount'];
            $balanceAfter = $balanceBefore + $amount;

            $card->update([
                'holder_name' => $validated['holder_name'],
            ]);

            return CardRecharge::create([
                'user_id' => auth()->id(),
                'transport_card_id' => $card->id,
                'reference' => $this->makeReference(),
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'payment_method' => $validated['payment_method'],
                'status' => 'pending',
                'recharged_at' => null,
                'metadata' => [
                    'card_number' => $card->card_number,
                    'holder_name' => $card->holder_name,
                ],
            ]);
        });

        $payment = $stripe->createPayment(
            $recharge,
            "Card recharge {$recharge->reference}",
            "Recharge transport card {$validated['card_number']}",
            auth()->user()->email,
        );

        return redirect()->route('payments.checkout', $payment);
    }

    public function show(string $reference): View
    {
        $recharge = CardRecharge::query()
            ->with(['card', 'payment'])
            ->where('reference', $reference)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('portal.recharge-ticket', [
            'portal' => config('vectalia'),
            'recharge' => $recharge,
        ]);
    }

    private function makeReference(): string
    {
        do {
            $reference = 'RCH-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (CardRecharge::where('reference', $reference)->exists());

        return $reference;
    }
}
