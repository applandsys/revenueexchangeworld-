<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Models\PublisherEarning;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EarningController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->monthFromRequest($request);
        $search = $request->string('search')->trim()->toString();

        $earnings = PublisherEarning::with(['publisher.user', 'publisher.manager'])
            ->whereDate('month', $month)
            ->when($search, function ($query) use ($search): void {
                $query->whereHas('publisher', function ($query) use ($search): void {
                    $query->where('company_name', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->get();

        $summary = [
            'publishers' => Publisher::count(),
            'total_earned' => $earnings->sum(fn (PublisherEarning $earning): float => (float) $earning->total_earned),
            'total_paid' => $earnings->sum(fn (PublisherEarning $earning): float => (float) $earning->total_paid),
            'outstanding' => $earnings->sum(fn (PublisherEarning $earning): float => $earning->balance),
        ];

        return view('earnings.index', compact('earnings', 'summary', 'month', 'search'));
    }

    public function generate(Request $request): RedirectResponse
    {
        $month = $this->monthFromRequest($request);

        Publisher::with('siteRecords')->get()->each(function (Publisher $publisher) use ($month): void {
            PublisherEarning::firstOrCreate(
                [
                    'publisher_id' => $publisher->id,
                    'month' => $month,
                ],
                [
                    'total_earned' => $this->estimateEarning($publisher, $month),
                    'total_paid' => 0,
                    'adjustments' => 0,
                ]
            );
        });

        return redirect()
            ->route('earnings.index', ['month' => $month->format('Y-m')])
            ->with('success', 'Earnings generated successfully.');
    }

    private function monthFromRequest(Request $request): Carbon
    {
        return Carbon::parse($request->string('month', now()->format('Y-m'))->toString().'-01')->startOfMonth();
    }

    private function estimateEarning(Publisher $publisher, Carbon $month): float
    {
        $seed = crc32($publisher->id.$publisher->company_name.$month->format('Ym'));
        $siteMultiplier = max(1, $publisher->siteRecords->count());

        return round((($seed % 350000) / 100) * $siteMultiplier, 2);
    }
}
