<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('publishers', function (Blueprint $table): void {
            $table->string('payment_method')->nullable()->after('status');
            $table->string('payment_wallet')->nullable()->after('payment_method');
            $table->timestamp('payment_added_at')->nullable()->after('payment_wallet');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publishers', function (Blueprint $table): void {
            $table->dropColumn(['payment_method', 'payment_wallet', 'payment_added_at']);
        });
    }
};
