<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublisherController extends Controller
{
    public function index(): View
    {
        $publishers = Publisher::with('user')
            ->latest()
            ->paginate(10);

        return view('publishers.index', compact('publishers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8'],
            'gam_type' => ['required', 'in:mcm,oao'],
            'sites' => ['nullable', 'array'],
            'sites.*' => ['nullable', 'string', 'max:255'],
            'network_id' => ['nullable', 'string', 'max:255'],
            'revenue_share' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $sites = collect($data['sites'] ?? [])
            ->filter()
            ->values()
            ->all();

        DB::transaction(function () use ($data, $sites): void {
            $user = User::create([
                'name' => $data['company_name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'publisher',
            ]);

            Publisher::create([
                'user_id' => $user->id,
                'manager_id' => Auth::id(),
                'company_name' => $data['company_name'],
                'phone_number' => $data['phone_number'] ?? null,
                'gam_type' => $data['gam_type'],
                'sites' => $sites,
                'network_id' => $data['network_id'] ?? null,
                'revenue_share' => $data['revenue_share'],
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('manage.publishers')
            ->with('success', 'Publisher created successfully.');
    }
}
