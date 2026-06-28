<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use App\Models\PublisherSite;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | Handles publisher applications. A new sign-up creates a pending publisher
    | (and its site) rather than logging the applicant straight in, mirroring
    | the managed-inventory onboarding flow.
    |
    */

    use RegistersUsers;

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Handle a publisher application.
     */
    public function register(Request $request): RedirectResponse
    {
        $this->validator($request->all())->validate();

        DB::transaction(function () use ($request): void {
            $user = User::create([
                'name' => $request->string('name')->toString(),
                'email' => $request->string('email')->toString(),
                'phone' => $request->string('phone')->toString(),
                'password' => Str::random(16),
                'role' => 'publisher',
            ]);

            $website = $this->normalizeWebsite($request->string('website')->toString());

            $publisher = Publisher::create([
                'user_id' => $user->id,
                'company_name' => $request->string('name')->toString(),
                'phone_number' => $request->string('phone')->toString(),
                'gam_type' => 'mcm',
                'sites' => [$website],
                'network_id' => $request->filled('network_id') ? $request->string('network_id')->toString() : null,
                'revenue_share' => 90,
                'status' => 'pending',
            ]);

            PublisherSite::firstOrCreate([
                'publisher_id' => $publisher->id,
                'site_url' => $website,
            ]);
        });

        return redirect()
            ->route('login')
            ->with('status', 'Application received — we will send your Google Ad Manager invitation shortly.');
    }

    /**
     * Get a validator for an incoming publisher application.
     *
     * @param  array<string, mixed>  $data
     */
    protected function validator(array $data): \Illuminate\Contracts\Validation\Validator
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'website' => ['required', 'string', 'max:255'],
            'network_id' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function normalizeWebsite(string $website): string
    {
        $website = trim($website);
        $website = preg_replace('#^https?://#i', '', $website) ?? $website;

        return rtrim($website, '/');
    }
}
