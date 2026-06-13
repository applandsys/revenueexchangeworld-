<?php

namespace App\Http\Controllers;

use App\Models\PublisherSite;
use Illuminate\View\View;

class AdTagController extends Controller
{
    public function index(): View
    {
        $sites = PublisherSite::with('publisher')
            ->orderBy('site_url')
            ->get();

        return view('ad-tags.index', compact('sites'));
    }
}
