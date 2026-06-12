<?php

namespace App\Http\Controllers;

use App\Models\PublisherSite;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManageSiteController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $sites = PublisherSite::with('publisher.user')
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('site_url', 'like', "%{$search}%")
                        ->orWhere('seller_id', 'like', "%{$search}%")
                        ->orWhereHas('publisher', function ($query) use ($search): void {
                            $query->where('company_name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('publisher.user', function ($query) use ($search): void {
                            $query->where('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sites.index', compact('sites', 'search'));
    }
}
