<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->foreignId('referral_code_id')
                ->nullable()
                ->after('referral_code')
                ->constrained('referral_codes')
                ->nullOnDelete();
            $table->string('referral_status', 20)->nullable()->after('referral_code_id')->index();
            $table->decimal('sale_amount', 10, 2)->nullable()->after('referral_status');
            $table->decimal('commission_amount', 10, 2)->nullable()->after('sale_amount');
            $table->string('discount_snapshot', 120)->nullable()->after('commission_amount');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('referral_code_id');
            $table->dropColumn([
                'referral_status',
                'sale_amount',
                'commission_amount',
                'discount_snapshot',
            ]);
        });
    }
};
