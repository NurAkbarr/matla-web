<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qris_test_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 40)->unique();
            $table->string('payer_name', 120);
            $table->string('payer_note', 200)->nullable();
            $table->unsignedInteger('base_amount')->default(1000);
            $table->unsignedInteger('admin_fee')->default(250);
            $table->unsignedSmallInteger('unique_code');
            $table->unsignedInteger('total_amount');
            $table->text('qris_payload');
            $table->string('proof_image', 255)->nullable();
            $table->string('status', 30)->default('pending'); // pending, uploaded, verified, rejected
            $table->string('verified_by', 120)->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'total_amount']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qris_test_transactions');
    }
};
