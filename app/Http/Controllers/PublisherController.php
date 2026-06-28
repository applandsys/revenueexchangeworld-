<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Models\PublisherSite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PublisherController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $publishers = Publisher::with('user')
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('company_name', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%")
                        ->orWhere('network_id', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($query) use ($search): void {
                            $query->where('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('publishers.index', compact('publishers', 'search'));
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

            $publisher = Publisher::create([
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

            $this->syncPublisherSites($publisher, $sites);
        });

        return redirect()
            ->route('manage.publishers')
            ->with('success', 'Publisher created successfully.');
    }

    public function update(Request $request, Publisher $publisher): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$publisher->user_id],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:8'],
            'gam_type' => ['required', 'in:mcm,oao'],
            'sites' => ['nullable', 'array'],
            'sites.*' => ['nullable', 'string', 'max:255'],
            'network_id' => ['nullable', 'string', 'max:255'],
            'revenue_share' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('manage.publishers')
                ->withErrors($validator, 'editPublisher'.$publisher->id)
                ->withInput()
                ->with('edit_publisher_id', $publisher->id);
        }

        $data = $validator->validated();
        $sites = collect($data['sites'] ?? [])
            ->filter()
            ->values()
            ->all();

        DB::transaction(function () use ($publisher, $data, $sites): void {
            $userData = [
                'name' => $data['company_name'],
                'email' => $data['email'],
            ];

            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }

            $publisher->user->update($userData);

            $publisher->update([
                'company_name' => $data['company_name'],
                'phone_number' => $data['phone_number'] ?? null,
                'gam_type' => $data['gam_type'],
                'sites' => $sites,
                'network_id' => $data['network_id'] ?? null,
                'revenue_share' => $data['revenue_share'],
            ]);

            $this->syncPublisherSites($publisher, $sites);
        });

        return redirect()
            ->route('manage.publishers')
            ->with('success', 'Publisher updated successfully.');
    }

    private function syncPublisherSites(Publisher $publisher, array $sites): void
    {
        $siteUrls = collect($sites)
            ->map(fn (string $site): string => trim($site))
            ->filter()
            ->unique()
            ->values();

        if ($siteUrls->isEmpty()) {
            $publisher->siteRecords()->delete();

            return;
        }

        $publisher->siteRecords()
            ->whereNotIn('site_url', $siteUrls)
            ->delete();

        $siteUrls->each(function (string $siteUrl) use ($publisher): void {
            PublisherSite::firstOrCreate([
                'publisher_id' => $publisher->id,
                'site_url' => $siteUrl,
            ]);
        });
    }
}
