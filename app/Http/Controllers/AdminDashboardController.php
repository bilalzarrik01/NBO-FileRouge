<?php

namespace App\Http\Controllers;

use App\Models\CardRecharge;
use App\Models\Payment;
use App\Models\Promotion;
use App\Models\ServiceAppointment;
use App\Models\SupportRequest;
use App\Models\TicketOrder;
use App\Models\TransportCard;
use App\Models\TransportLine;
use App\Models\TransportStop;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = today();

        $passengerCount = User::query()->where('role', User::ROLE_PASSENGER)->count();
        $adminCount = User::query()->where('role', User::ROLE_ADMIN)->count();

        $ticketRevenue = $this->paidVolumeFor(TicketOrder::class);
        $rechargeRevenue = $this->paidVolumeFor(CardRecharge::class);
        $totalPaidVolume = $ticketRevenue + $rechargeRevenue;

        $openSupportCount = SupportRequest::query()->whereIn('status', ['open', 'in_progress'])->count();
        $requestedAppointmentCount = ServiceAppointment::query()->where('status', 'requested')->count();
        $activeLineCount = TransportLine::query()->where('active', true)->count();
        $activeStopCount = TransportStop::query()->where('active', true)->count();
        $activeCardCount = TransportCard::query()->where('status', 'active')->count();
        $activePromotionCount = Promotion::query()
            ->where('active', true)
            ->where(function (Builder $query) use ($today): void {
                $query
                    ->whereNull('starts_at')
                    ->orWhereDate('starts_at', '<=', $today);
            })
            ->where(function (Builder $query) use ($today): void {
                $query
                    ->whereNull('ends_at')
                    ->orWhereDate('ends_at', '>=', $today);
            })
            ->count();

        $summaryCards = [
            [
                'label' => 'Passenger accounts',
                'value' => number_format($passengerCount),
                'caption' => number_format($adminCount).' admin users currently monitor the platform.',
                'tone' => 'blue',
            ],
            [
                'label' => 'Paid volume',
                'value' => $this->money($totalPaidVolume),
                'caption' => 'Tickets '.$this->money($ticketRevenue).' and recharges '.$this->money($rechargeRevenue).'.',
                'tone' => 'green',
            ],
            [
                'label' => 'Open service queue',
                'value' => number_format($openSupportCount + $requestedAppointmentCount),
                'caption' => number_format($openSupportCount).' support cases and '.number_format($requestedAppointmentCount).' appointment requests still need attention.',
                'tone' => 'orange',
            ],
            [
                'label' => 'Network coverage',
                'value' => number_format($activeLineCount).' lines',
                'caption' => number_format($activeStopCount).' active stops and '.number_format($activeCardCount).' active cards in circulation.',
                'tone' => 'purple',
            ],
        ];

        $heroMetrics = [
            ['label' => 'Paid operations', 'value' => $this->money($totalPaidVolume)],
            ['label' => 'Active promotions', 'value' => number_format($activePromotionCount)],
            ['label' => 'Service queue', 'value' => number_format($openSupportCount + $requestedAppointmentCount)],
        ];

        $statusPanels = [
            [
                'title' => 'Ticket orders',
                'caption' => 'Checkout and validation status across digital ticket sales.',
                'items' => $this->statusBreakdown(TicketOrder::query(), [
                    'pending' => 'Pending payment',
                    'paid' => 'Paid',
                    'validated' => 'Validated',
                    'cancelled' => 'Cancelled',
                ]),
            ],
            [
                'title' => 'Card recharges',
                'caption' => 'Recharge requests from payment start to completion.',
                'items' => $this->statusBreakdown(CardRecharge::query(), [
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'completed' => 'Completed',
                    'failed' => 'Failed',
                ]),
            ],
            [
                'title' => 'Support cases',
                'caption' => 'Customer support workload and resolution progress.',
                'items' => $this->statusBreakdown(SupportRequest::query(), [
                    'open' => 'Open',
                    'in_progress' => 'In progress',
                    'resolved' => 'Resolved',
                    'closed' => 'Closed',
                ]),
            ],
            [
                'title' => 'Appointments',
                'caption' => 'Operational requests that require agent follow-up.',
                'items' => $this->statusBreakdown(ServiceAppointment::query(), [
                    'requested' => 'Requested',
                    'approved' => 'Approved',
                    'completed' => 'Completed',
                    'rejected' => 'Rejected',
                ]),
            ],
        ];

        $recentTickets = TicketOrder::query()
            ->with('user:id,name')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (TicketOrder $order) => [
                'title' => $order->reference,
                'subtitle' => ($order->user?->name ?? 'Unassigned rider').' - '.$this->money((float) $order->amount),
                'status' => $this->humanizeStatus($order->status),
                'meta' => 'Journey '.($order->journey_date?->format('d M Y') ?? 'Not scheduled'),
                'date' => $order->created_at?->format('d M Y - H:i') ?? 'No timestamp',
            ])
            ->all();

        $recentRecharges = CardRecharge::query()
            ->with(['user:id,name', 'card:id,card_number'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (CardRecharge $recharge) => [
                'title' => $recharge->reference,
                'subtitle' => ($recharge->user?->name ?? 'Unknown rider').' - '.$this->money((float) $recharge->amount),
                'status' => $this->humanizeStatus($recharge->status),
                'meta' => 'Card '.($recharge->card?->card_number ?? 'Not linked'),
                'date' => $recharge->created_at?->format('d M Y - H:i') ?? 'No timestamp',
            ])
            ->all();

        $recentSupportRequests = SupportRequest::query()
            ->with('user:id,name')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (SupportRequest $request) => [
                'title' => $request->reference,
                'subtitle' => $request->subject,
                'status' => $this->humanizeStatus($request->status),
                'meta' => ($request->user?->name ?? 'Anonymous').' - '.$this->humanizeStatus($request->category),
                'date' => $request->created_at?->format('d M Y - H:i') ?? 'No timestamp',
            ])
            ->all();

        $networkLines = TransportLine::query()
            ->where('active', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get()
            ->map(fn (TransportLine $line) => [
                'code' => $line->code,
                'name' => $line->name,
                'route' => $line->origin.' to '.$line->destination,
                'fare' => $this->money((float) $line->fare_single),
            ])
            ->all();

        $promotionHighlights = Promotion::query()
            ->where(function (Builder $query) use ($today): void {
                $query
                    ->where('active', true)
                    ->orWhereDate('starts_at', '>=', $today);
            })
            ->orderByRaw('case when active = 1 then 0 else 1 end')
            ->orderBy('starts_at')
            ->take(4)
            ->get()
            ->map(fn (Promotion $promotion) => [
                'title' => $promotion->title,
                'summary' => $promotion->summary,
                'status' => $promotion->active ? 'Active' : 'Scheduled',
                'window' => $this->promotionWindow($promotion),
            ])
            ->all();

        return view('admin.dashboard', [
            'summaryCards' => $summaryCards,
            'heroMetrics' => $heroMetrics,
            'statusPanels' => $statusPanels,
            'recentTickets' => $recentTickets,
            'recentRecharges' => $recentRecharges,
            'recentSupportRequests' => $recentSupportRequests,
            'networkLines' => $networkLines,
            'promotionHighlights' => $promotionHighlights,
            'updatedAt' => now()->format('d M Y - H:i'),
        ]);
    }

    private function paidVolumeFor(string $payableType): float
    {
        return (float) Payment::query()
            ->where('payable_type', $payableType)
            ->where('status', 'paid')
            ->sum('amount');
    }

    /**
     * @param  array<string, string>  $labels
     * @return array<int, array<string, string|int>>
     */
    private function statusBreakdown(Builder $query, array $labels): array
    {
        $items = [];

        foreach ($labels as $status => $label) {
            $items[] = [
                'label' => $label,
                'count' => (clone $query)->where('status', $status)->count(),
                'status' => $this->humanizeStatus($status),
            ];
        }

        return $items;
    }

    private function humanizeStatus(string $value): string
    {
        return ucwords(str_replace('_', ' ', $value));
    }

    private function money(float $amount): string
    {
        return 'MAD '.number_format($amount, 2);
    }

    private function promotionWindow(Promotion $promotion): string
    {
        $startsAt = $promotion->starts_at?->format('d M Y');
        $endsAt = $promotion->ends_at?->format('d M Y');

        if ($startsAt && $endsAt) {
            return $startsAt.' to '.$endsAt;
        }

        return $startsAt ?? $endsAt ?? 'No campaign window yet';
    }
}
