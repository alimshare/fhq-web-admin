<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNotesJsonToPeserta extends Migration
{
    public function up()
    {
        Schema::table('peserta', function (Blueprint $table) {
            // Catatan terstruktur (JSON) — lihat App\Support\StructuredNotes
            $table->longText('notes_json')->nullable()->after('management_note');
        });
    }

    public function down()
    {
        Schema::table('peserta', function (Blueprint $table) {
            $table->dropColumn('notes_json');
        });
    }
}
