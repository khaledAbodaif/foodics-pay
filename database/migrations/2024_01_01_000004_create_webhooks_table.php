<?php

use App\Enums\WebhookStatusEnum;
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
        Schema::create('webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('bank')->nullable();
            $table->string('method')->default('POST');
            $table->string('domain')->nullable();
            $table->string('schema')->nullable();
            $table->enum('status', WebhookStatusEnum::cases())->default(WebhookStatusEnum::Pending->value);
            $table->boolean('has_error')->default(false);
            $table->longText('payload')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('finalized_at')->nullable();
            $table->timestamps();

            $table->index('bank');
            $table->index('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhooks');
    }
};
