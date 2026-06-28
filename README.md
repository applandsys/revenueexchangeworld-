# Company website

Developing by Cursor AI


## Claude guide for google adsense api

Good question to think about now, because it shapes a couple of decisions. First, an important clarification that will save you real effort:

Which Google API do you actually need?
Your dashboard models managed inventory / MCM — network IDs, MCM vs OAO, child publishers, GAM reports (eCPM, fill rate, viewability), "send a Google Ad Manager invitation." That's Google Ad Manager API territory, not AdSense.

AdSense Management API	Google Ad Manager API
Use it for	Pulling one AdSense account's own earnings/reports	Managing child publishers (MCM), network IDs, GAM reports across your network
Access	Read-only	Read + write (create companies, run reports, MCM invites)
Matches your app?	Only the per-publisher earnings number	✅ Almost everything you built
Auth	Per-publisher OAuth consent	Service account added to your GAM network
PHP library	google/apiclient	googleads/googleads-php-lib (SOAP)
My recommendation: use the Ad Manager API for the core (network IDs, MCM, reports/earnings). Only add the AdSense API later if a publisher specifically wants their raw AdSense earnings pulled in.

How to integrate (Ad Manager API — the main path)
1. Google Cloud + GAM setup (one-time, you do this in the console — I can't do it for you):

Create a Google Cloud project → enable the Google Ad Manager API.
Create a Service Account → download its JSON key.
In Ad Manager: Admin → Global settings → API access (enable), then add the service account email as an API user with a role that can read reports / manage companies.
2. Add the library:

composer require googleads/googleads-php-lib
3. Store credentials safely (never commit them):

# .env
GAM_NETWORK_CODE=123456789
GOOGLE_APPLICATION_CREDENTIALS=storage/app/google/gam-service-account.json
Put the JSON key in storage/app/google/ and gitignore it.

4. Where it slots into your existing code — the stubs I left map 1:1 to API calls:

ReportController → replace the zeroed $metrics/$rows with a GAM ReportService run report job (request impressions, clicks, revenue, eCPM by dimension). Run it in a queued job + cache the result (reports are slow/async).
"Fetch Missing Network IDs" button → a real action that calls CompanyService to look up each MCM child publisher's network code and backfill publishers.network_id.
Earnings generation (EarningController@generate) → instead of the crc32 estimate, pull real revenue per child from the report and write publisher_earnings.
Signup → "Google Ad Manager invitation" → call the MCM child-publisher invite flow.
5. Architecture tips:

Wrap all API calls in a single App\Services\AdManagerService class (one place for auth + the SOAP client), inject it into controllers.
Do every sync via queued jobs (php artisan queue:work) on a schedule (app/Console), not inside web requests — GAM reports can take 30s–minutes.
Cache results; respect rate limits; log failures.
If you do want AdSense too (per-publisher earnings)
composer require google/apiclient
AdSense requires the human account owner's consent (service accounts don't work). So you'd add an OAuth2 "Connect AdSense" button per publisher, store their refresh token (encrypted) on the publisher record, and call accounts.reports.generate with scope https://www.googleapis.com/auth/adsense.readonly.
Bottom line
Your data model is already shaped correctly for this — network_id, gam_type, publisher_earnings, the report dimensions all line up with the Ad Manager API.
The main new work is: a service-account auth layer, an AdManagerService, and turning the stubbed report/earnings/network-ID actions into queued API calls.
When you're ready, I can scaffold the AdManagerService class, a SyncGamReports queued job, and wire ReportController/EarningController to it — just say go, and tell me whether you want Ad Manager only or Ad Manager + AdSense. One thing I'd need from you at that point: confirmation that the GAM network + service account exist (I can write all the code, but the Google Cloud/GAM console steps and the JSON key have to come from you).
