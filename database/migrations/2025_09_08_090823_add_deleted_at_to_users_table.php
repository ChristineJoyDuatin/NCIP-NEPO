<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // This migration is no longer needed as the column already exists.
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('deleted_at');
    });
}

};
