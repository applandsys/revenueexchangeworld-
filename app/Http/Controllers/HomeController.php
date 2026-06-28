<?php

namespace App\Http\Controllers;

use App\Models\PublisherEarning;
use Carbon\Carbon;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard with a financial summary for the current month.
     */
    public function index(): View
    {
        $month = Carbon::now()->startOfMonth();

        $earnings = PublisherEarning::with('publisher')
            ->whereDate('month', $month)
            ->get();

        $gross = $earnings->sum(fn (PublisherEarning $earning): float => (float) $earning->total_earned);

        $publisherShare = $earnings->sum(function (PublisherEarning $earning): float {
            $share = (float) ($earning->publisher->revenue_share ?? 0);

            return (float) $earning->total_earned * ($share / 100);
        });

        $summary = [
            'gross' => $gross,
            'parent_share' => $gross - $publisherShare,
            'publisher_share' => $publisherShare,
        ];

        return view('home', compact('summary', 'month'));
    }
}
