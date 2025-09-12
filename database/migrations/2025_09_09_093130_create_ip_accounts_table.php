<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ip_accounts')) {
            Schema::create('ip_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('first_name');
                $table->string('last_name');
                $table->string('address');
                $table->string('tribe');
                $table->string('phone')->unique();
                $table->string('leader'); // elder/chieftain/leader
                $table->string('email')->nullable()->unique();
                $table->string('password');
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ip_accounts');
    }
};
