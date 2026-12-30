<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('wargas', function (Blueprint $table) {
            $table->string('dusun')->nullable()->after('rt_rw');
            $table->string('desa')->nullable()->after('dusun');
        });
    }

    public function down()
    {
        Schema::table('wargas', function (Blueprint $table) {
            $table->dropColumn(['dusun', 'desa']);
        });
    }
};