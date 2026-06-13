<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $publishers = Publisher::orderBy('company_name')->get();
        $selectedPublisher = $request->string('publisher')->toString();
        $date = $request->string('date', now()->toDateString())->toString();
        $dimension = $request->string('dimension', 'overview')->toString();

        $metrics = [
            'revenue' => 0,
            'impressions' => 0,
            'clicks' => 0,
            'ecpm' => 0,
        ];

        $rows = [
            [
                'account' => 'Total',
                'revenue' => 0,
                'impressions' => 0,
                'ad_requests' => 0,
                'fill_rate' => '0.00%',
                'ecpm' => 0,
                'clicks' => 0,
                'ctr' => '0.00%',
                'viewability' => '0.00%',
            ],
        ];

        return view('reports.index', compact('publishers', 'selectedPublisher', 'date', 'dimension', 'metrics', 'rows'));
    }

    public function export(Request $request): StreamedResponse
    {
        $filename = 'reports-'.$request->string('date', now()->toDateString())->toString().'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Account', 'Revenue', 'Impressions', 'Ad Requests', 'Fill Rate', 'eCPM', 'Clicks', 'CTR', 'Viewability']);
            fputcsv($handle, ['Total', '0.00', '0', '0', '0.00%', '0.00', '0', '0.00%', '0.00%']);
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
