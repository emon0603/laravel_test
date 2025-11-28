<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('connections', function (Blueprint $table) {
            $table->enum('status', ['pending', 'accepted', 'rejected'])
                  ->default('pending')
                  ->after('connected_user_id');
        });
    }

    public function down()
    {
        Schema::table('connections', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
