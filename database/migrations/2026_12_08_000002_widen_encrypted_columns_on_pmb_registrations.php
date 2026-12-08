<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pmb_registrations')) {
            return;
        }

        // Laravel's `encrypted` cast produces base64 JSON payloads > 255 chars
        // for names/emails longer than ~28 characters, causing SQLSTATE[22001].
        Schema::table('pmb_registrations', function (Blueprint $table) {
            $table->text('full_name')->change();
            $table->text('whatsapp_number')->change();
            $table->text('email')->change();
        });
    }

    public function down(): void
    {
        // Intentionally kept as TEXT on rollback to avoid truncating encrypted data.
    }
};
