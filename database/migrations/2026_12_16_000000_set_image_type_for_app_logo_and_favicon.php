<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class SetImageTypeForAppLogoAndFavicon extends Migration
{
    public function up()
    {
        DB::table('settings')
            ->whereIn('key', ['app_logo', 'app_favicon'])
            ->update(['type' => 'image', 'updated_at' => now()]);
    }

    public function down()
    {
        DB::table('settings')
            ->whereIn('key', ['app_logo', 'app_favicon'])
            ->update(['type' => 'string', 'updated_at' => now()]);
    }
}
