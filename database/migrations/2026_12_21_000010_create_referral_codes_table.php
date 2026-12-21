<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_codes', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('api_token', 80)->unique();
            $table->string('owner_name', 150);
            $table->string('owner_company', 150)->nullable();
            $table->string('owner_email', 150)->nullable();
            $table->string('owner_phone', 40)->nullable();
            $table->string('scope', 20)->default('all')->index();
            $table->string('discount_type', 20)->default('percent');
            $table->decimal('discount_value', 10, 2)->default(10);
            $table->string('commission_type', 20)->default('percent');
            $table->decimal('commission_value', 10, 2)->default(10);
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('uses_count')->default(0);
            $table->unsignedInteger('clicks_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->text('whatsapp_template')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_codes');
    }
};
