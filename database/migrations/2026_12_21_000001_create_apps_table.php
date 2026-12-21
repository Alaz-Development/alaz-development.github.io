<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apps', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline', 500);
            $table->longText('description')->nullable();
            $table->string('logo')->nullable();
            $table->json('platforms')->nullable();
            $table->string('platform_label')->nullable();
            $table->string('stage', 32)->default('live');
            $table->unsignedTinyInteger('progress')->default(100);
            $table->string('version', 32)->nullable();
            $table->text('changelog')->nullable();
            $table->json('links')->nullable();
            $table->string('privacy_page_slug')->nullable();
            $table->string('terms_page_slug')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('show_in_orbit')->default(true);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apps');
    }
};
