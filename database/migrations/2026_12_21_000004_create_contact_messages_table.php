<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 32)->default('contact');
            $table->string('status', 32)->default('new');
            $table->string('name');
            $table->string('email');
            $table->string('phone', 50)->nullable();
            $table->string('company_name')->nullable();
            $table->string('subject')->nullable();
            $table->string('package_name')->nullable();
            $table->string('profession')->nullable();
            $table->string('team_size', 100)->nullable();
            $table->boolean('has_existing_site')->nullable();
            $table->string('existing_site_url')->nullable();
            $table->string('preferred_contact', 50)->nullable();
            $table->string('timeline', 50)->nullable();
            $table->string('referral_code', 64)->nullable();
            $table->text('message');
            $table->boolean('kvkk_accepted')->default(true);
            $table->string('source_url', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
