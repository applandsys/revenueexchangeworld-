<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('publisher_sites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publisher_id')->constrained()->cascadeOnDelete();
            $table->string('site_url');
            $table->string('seller_id')->nullable();
            $table->string('gam_status')->default('pending');
            $table->string('ads_txt_status')->default('not_checked');
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
        });

        DB::table('publishers')
            ->select(['id', 'sites', 'created_at', 'updated_at'])
            ->whereNotNull('sites')
            ->orderBy('id')
            ->each(function ($publisher): void {
                $sites = json_decode($publisher->sites, true);

                if (! is_array($sites)) {
                    return;
                }

                foreach (array_filter($sites) as $site) {
                    DB::table('publisher_sites')->insert([
                        'publisher_id' => $publisher->id,
                        'site_url' => $site,
                        'created_at' => $publisher->created_at,
                        'updated_at' => $publisher->updated_at,
                    ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publisher_sites');
    }
};
