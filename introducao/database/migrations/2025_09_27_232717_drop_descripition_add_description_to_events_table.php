<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // remove a coluna errada (descripition) e cria a nova description
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'descripition')) {
                $table->dropColumn('descripition');
            }
        });

        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'description')) {
                $table->dropColumn('description');
            }
        });

        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'descripition')) {
                $table->text('descripition')->nullable();
            }
        });
    }
};
