<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        Setting::set_value(
            'pmb_wa_group_idad',
            'https://chat.whatsapp.com/HLs23aLXrXo5mBNSpvbovy?s=cl&p=a&iam=2',
            'string'
        );
    }

    public function down(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        Setting::set_value(
            'pmb_wa_group_idad',
            'https://chat.whatsapp.com/G0j3H3iRWs3IagpKtPPsTT?s=cl&p=a&iam=2',
            'string'
        );
    }
};
