<?php

namespace App\Http\Controllers;

use App\Models\TransportLine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminLineController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:transport_lines,code'],
            'name' => ['required', 'string', 'max:255'],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'fare_single' => ['required', 'numeric', 'min:0'],
            'fare_day_pass' => ['required', 'numeric', 'min:0'],
            'fare_student' => ['required', 'numeric', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $line = TransportLine::create([
            'code' => trim($validated['code']),
            'name' => trim($validated['name']),
            'origin' => trim($validated['origin']),
            'destination' => trim($validated['destination']),
            'description' => $validated['description'] ? trim($validated['description']) : null,
            'fare_single' => $validated['fare_single'],
            'fare_day_pass' => $validated['fare_day_pass'],
            'fare_student' => $validated['fare_student'],
            'sort_order' => $validated['sort_order'] ?? ((int) TransportLine::query()->max('sort_order') + 1),
            'active' => $request->boolean('active', true),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('line_created', 'Line '.$line->code.' added successfully.');
    }
}
