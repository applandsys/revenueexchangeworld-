<?php

namespace Database\Seeders;

use App\Models\Publisher;
use App\Models\PublisherEarning;
use App\Models\PublisherSite;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PublisherSeeder extends Seeder
{
    /**
     * Seed the admin/partner account plus demo publishers, sites, earnings and payment details.
     */
    public function run(): void
    {
        $manager = User::updateOrCreate(
            ['email' => 'imtiazhossainnihal03@gmail.com'],
            [
                'name' => 'Imtiaz Hossain Nihal',
                'password' => 'Nihal@Partner2026',
                'role' => 'partner',
                'phone' => '+8801700000000',
            ]
        );

        foreach ($this->publishers() as $index => $row) {
            $user = User::updateOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['company'],
                    'password' => 'Publisher@2026',
                    'role' => 'publisher',
                    'phone' => $row['phone'],
                ]
            );

            $hasPayment = $row['payment'] ?? false;

            $publisher = Publisher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'manager_id' => $manager->id,
                    'company_name' => $row['company'],
                    'phone_number' => $row['phone'],
                    'gam_type' => $row['gam_type'],
                    'sites' => $row['sites'],
                    'network_id' => $row['network_id'],
                    'revenue_share' => $row['revenue_share'],
                    'status' => 'active',
                    'payment_method' => $hasPayment ? 'Cryptocurrency (TRC20)' : null,
                    'payment_wallet' => $hasPayment ? $row['wallet'] : null,
                    'payment_added_at' => $hasPayment ? Carbon::parse($row['payment_date']) : null,
                ]
            );

            $this->syncSites($publisher, $row, $index);
            $this->syncEarnings($publisher, $row, $index);
        }
    }

    /**
     * Create one publisher_sites row per domain with deterministic GAM/ads.txt status.
     */
    private function syncSites(Publisher $publisher, array $row, int $index): void
    {
        foreach ($row['sites'] as $position => $siteUrl) {
            $seed = crc32($siteUrl);

            PublisherSite::updateOrCreate(
                ['publisher_id' => $publisher->id, 'site_url' => $siteUrl],
                [
                    'seller_id' => $row['network_id'] ? $row['network_id'].'-'.($position + 1) : null,
                    'gam_status' => ($seed % 3 === 0) ? 'pending' : 'approved',
                    'ads_txt_status' => ($seed % 4 === 0) ? 'not_checked' : 'verified',
                    'last_checked_at' => Carbon::create(2026, 6, 1)->addDays($seed % 25)->addHours($seed % 12),
                ]
            );
        }
    }

    /**
     * Create realistic earnings ledger rows for the current and previous month.
     */
    private function syncEarnings(Publisher $publisher, array $row, int $index): void
    {
        $months = [
            Carbon::create(2026, 6, 1),
            Carbon::create(2026, 5, 1),
        ];

        foreach ($months as $month) {
            $seed = crc32($publisher->id.$month->format('Ym'));
            $earned = round(800 + ($seed % 740000) / 100, 2);
            $paid = round($earned * (($seed % 80) / 100), 2);

            PublisherEarning::updateOrCreate(
                ['publisher_id' => $publisher->id, 'month' => $month->toDateString()],
                [
                    'total_earned' => $earned,
                    'total_paid' => $paid,
                    'adjustments' => round((($seed % 200) - 100), 2),
                ]
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function publishers(): array
    {
        $raw = [
            ['Plant Beacon', 'plantbeacon.com', 'mcm', 90, true],
            ['Infools Media', 'infools.com', 'mcm', 85, true],
            ['Captions Master', 'captionsmaster.com', 'oao', 80, true],
            ['Finans Portal', 'finansportal.net', 'mcm', 88, true],
            ['Mish Jobs', 'mishjobs.com', 'mcm', 90, false],
            ['Big Word Network', 'bigword.io', 'oao', 75, false],
            ['Media Crispo', 'mediacrispo.com', 'mcm', 85, false],
            ['Info ZB', 'infozb.net', 'mcm', 82, false],
            ['Tray Hosting', 'trayhosting.com', 'oao', 78, false],
            ['BD TV Online', 'bdtvonline.com', 'mcm', 90, false],
            ['Gulkool Souls', 'gulkoolsouls.com', 'mcm', 86, false],
            ['Net Worth Daily', 'networthdaily.com', 'oao', 70, false],
            ['Sports Buzz Hub', 'sportsbuzzhub.com', 'mcm', 88, false],
            ['Recipe Garden', 'recipegarden.net', 'mcm', 84, false],
            ['Tech Pulse 360', 'techpulse360.com', 'oao', 76, false],
            ['Daily Finance Tips', 'dailyfinancetips.com', 'mcm', 90, false],
        ];

        return collect($raw)->map(function (array $item, int $index): array {
            [$company, $domain, $gamType, $share, $payment] = $item;
            $networkSeed = 21000000 + ($index * 137);

            return [
                'company' => $company,
                'email' => $domain,
                'phone' => '+8801'.str_pad((string) (700000000 + $index * 11111), 9, '0', STR_PAD_LEFT),
                'gam_type' => $gamType,
                // Leave 3 publishers without a network ID to demo "Fetch Missing Network IDs".
                'network_id' => in_array($index, [4, 8, 11], true) ? null : (string) $networkSeed,
                'revenue_share' => $share,
                'sites' => $index % 3 === 0
                    ? [$domain, 'blog.'.$domain]
                    : [$domain],
                'payment' => $payment,
                'wallet' => 'T'.strtoupper(substr(md5($domain), 0, 33)),
                'payment_date' => Carbon::create(2026, 5, 8)->addDays($index)->toDateString(),
            ];
        })->all();
    }
}
