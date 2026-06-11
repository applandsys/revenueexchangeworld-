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
        Schema::create('invoice_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('invoice_number');

            // From
            $table->string('from_name');
            $table->text('from_contact')->nullable();
            $table->text('from_number')->nullable();
            $table->text('from_address');

            // To
            $table->string('to_name');
            $table->text('to_address');
            $table->text('to_country');

            // Invoice data
            $table->string('currency', 10)->default('USD');
            $table->string('status')->default('unpaid');
            $table->date('invoice_date');
            $table->string('billing_period')->nullable();

            // Amount
            $table->text('description');
            $table->decimal('amount', 10, 2);
          //  $table->text('reference');

            // Amount
            $table->string('payment_method')->nullable();
            $table->text('payment_info')->nullable();

            // Logo
            $table->string('logo')->nullable();
            $table->string('reference')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_payments');
    }
};
