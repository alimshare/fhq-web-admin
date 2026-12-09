<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRaportTemplateToProgram extends Migration
{
    public function up()
    {
        Schema::table('program', function (Blueprint $table) {
            $table->string('raport_template')->nullable()->comment('Path template rapot khusus (relatif storage/app)');
        });
    }

    public function down()
    {
        Schema::table('program', function (Blueprint $table) {
            $table->dropColumn('raport_template');
        });
    }
}
