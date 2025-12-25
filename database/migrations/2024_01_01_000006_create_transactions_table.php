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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('bank_id')->constrained()->cascadeOnDelete();
            $table->foreignId('webhook_id')->constrained()->cascadeOnDelete();
            $table->string('reference');
            $table->string('internal_reference')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->nullable();
            $table->string('transaction_date');
            $table->bigInteger('amount_in_minors');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['bank_id', 'reference']);
            $table->index('internal_reference');
            $table->index('reference');
            $table->index('transaction_date');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
