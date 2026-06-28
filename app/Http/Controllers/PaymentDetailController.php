<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentDetailController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $publishers = Publisher::with('user')
            ->whereNotNull('payment_method')
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('company_name', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($query) use ($search): void {
                            $query->where('email', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('company_name')
            ->get();

        return view('payments.index', compact('publishers', 'search'));
    }
}
