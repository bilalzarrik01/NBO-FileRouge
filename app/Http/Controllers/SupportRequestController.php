<?php

namespace App\Http\Controllers;

use App\Models\SupportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupportRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'category' => ['required', 'in:complaint,question,suggestion,claim'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $supportRequest = SupportRequest::create([
            'user_id' => auth()->id(),
            'reference' => $this->makeReference(),
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'open',
            'response' => null,
        ]);

        return redirect()
            ->route('contact')
            ->with('support_created', [
                'reference' => $supportRequest->reference,
                'subject' => $supportRequest->subject,
            ]);
    }

    private function makeReference(): string
    {
        do {
            $reference = 'SUP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (SupportRequest::where('reference', $reference)->exists());

        return $reference;
    }
}
