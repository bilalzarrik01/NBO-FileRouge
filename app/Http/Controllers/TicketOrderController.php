<?php

namespace App\Http\Controllers;

use App\Models\TicketOrder;
use App\Models\TransportLine;
use App\Services\StripeCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TicketOrderController extends Controller
{
    public function create(): View
    {
        $ticketTypes = $this->ticketTypes();

        $lines = TransportLine::query()
            ->with(['stops.stop'])
            ->where('active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $lineOptions = $lines->map(function (TransportLine $line) {
            return [
                'id' => $line->id,
                'label' => "{$line->code} - {$line->name}",
                'fares' => [
                    'single' => (float) $line->fare_single,
                    'day_pass' => (float) $line->fare_day_pass,
                    'student' => (float) $line->fare_student,
                ],
                'stops' => $line->stops
                    ->sortBy('position')
                    ->map(fn ($lineStop) => [
                        'id' => $lineStop->transport_stop_id,
                        'name' => $lineStop->stop->name,
                        'position' => $lineStop->position,
                    ])
                    ->values()
                    ->all(),
            ];
        })->values();

        return view('portal.subscriptions', [
            'portal' => config('vectalia'),
            'ticketTypes' => $ticketTypes,
            'lineOptions' => $lineOptions,
        ]);
    }

    public function store(Request $request, StripeCheckoutService $stripe): RedirectResponse
    {
        $validated = $request->validate([
            'passenger_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'line_id' => ['required', 'integer', 'exists:transport_lines,id'],
            'boarding_stop_id' => ['required', 'integer', 'exists:transport_stops,id'],
            'destination_stop_id' => ['required', 'integer', 'exists:transport_stops,id'],
            'ticket_type' => ['required', 'in:single,day_pass,student'],
            'journey_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', 'in:card'],
        ]);

        $ticketTypes = collect($this->ticketTypes());
        $selectedType = $ticketTypes->firstWhere('value', $validated['ticket_type']);

        if (!$selectedType) {
            throw ValidationException::withMessages([
                'ticket_type' => 'Please choose a valid ticket type.',
            ]);
        }

        $line = TransportLine::query()
            ->with(['stops.stop'])
            ->findOrFail($validated['line_id']);

        $boarding = $line->stops->firstWhere('transport_stop_id', (int) $validated['boarding_stop_id']);
        $destination = $line->stops->firstWhere('transport_stop_id', (int) $validated['destination_stop_id']);

        if (!$boarding || !$destination) {
            throw ValidationException::withMessages([
                'line_id' => 'The boarding and destination stops must belong to the selected line.',
            ]);
        }

        if ($boarding->position >= $destination->position) {
            throw ValidationException::withMessages([
                'destination_stop_id' => 'Choose a destination stop that comes after the boarding stop.',
            ]);
        }

        $reference = $this->makeReference();
        $amount = $this->calculateAmount($line, $selectedType['value']);

        $order = DB::transaction(function () use ($validated, $selectedType, $line, $boarding, $destination, $reference, $amount) {
            return TicketOrder::create([
                'user_id' => auth()->id(),
                'reference' => $reference,
                'ticket_type' => $selectedType['value'],
                'journey_date' => $validated['journey_date'],
                'amount' => $amount,
                'status' => 'pending',
                'qr_token' => null,
                'purchased_at' => null,
                'metadata' => [
                    'passenger_name' => $validated['passenger_name'],
                    'email' => $validated['email'],
                    'line_id' => $line->id,
                    'line_code' => $line->code,
                    'line_name' => $line->name,
                    'boarding_stop_id' => $boarding->transport_stop_id,
                    'boarding_stop_name' => $boarding->stop->name,
                    'boarding_position' => $boarding->position,
                    'destination_stop_id' => $destination->transport_stop_id,
                    'destination_stop_name' => $destination->stop->name,
                    'destination_position' => $destination->position,
                    'payment_method' => $validated['payment_method'],
                    'ticket_label' => $selectedType['label'],
                    'fare_amount' => $amount,
                ],
            ]);
        });

        $payment = $stripe->createPayment(
            $order,
            "Bus ticket {$order->reference}",
            "{$line->code} {$line->name}: {$boarding->stop->name} to {$destination->stop->name}",
            $validated['email'],
        );

        return redirect()->route('payments.checkout', $payment);
    }

    public function show(string $reference): View
    {
        $order = TicketOrder::query()
            ->with('payment')
            ->where('reference', $reference)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('portal.ticket', [
            'portal' => config('vectalia'),
            'order' => $order,
        ]);
    }

    public function confirm(string $reference, StripeCheckoutService $stripe): RedirectResponse
    {
        $order = TicketOrder::query()
            ->with('payment')
            ->where('reference', $reference)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($order->status === 'validated') {
            return redirect()
                ->route('subscriptions.show', $order->reference)
                ->with('ticket_confirmed', true);
        }

        $payment = $order->payment ?: $stripe->createPayment(
            $order,
            "Bus ticket {$order->reference}",
            'Digital ticket payment',
            $order->metadata['email'] ?? auth()->user()->email,
        );

        return redirect()->route('payments.checkout', $payment);
    }

    private function ticketTypes(): array
    {
        return [
            [
                'value' => 'single',
                'label' => 'Single trip',
                'description' => 'One ride with a QR ticket.',
            ],
            [
                'value' => 'day_pass',
                'label' => 'Day pass',
                'description' => 'Unlimited rides for the day.',
            ],
            [
                'value' => 'student',
                'label' => 'Student abonnement',
                'description' => 'Reduced subscription price for students.',
            ],
        ];
    }

    private function calculateAmount(TransportLine $line, string $ticketType): float
    {
        return match ($ticketType) {
            'day_pass' => (float) $line->fare_day_pass,
            'student' => (float) $line->fare_student,
            default => (float) $line->fare_single,
        };
    }

    private function makeReference(): string
    {
        return 'TKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
