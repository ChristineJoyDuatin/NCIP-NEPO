<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ip_applicants', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('sex')->nullable();
            $table->string('ip_group')->nullable();
            $table->date('birth_date')->nullable();

            $table->string('origin_province')->nullable();
            $table->string('origin_municipality')->nullable();
            $table->string('origin_barangay')->nullable();

            $table->string('province')->nullable();
            $table->string('municipality')->nullable();
            $table->string('barangay')->nullable();

            $table->date('census_date')->nullable();

            $table->string('civil_status')->nullable();
            $table->string('religion')->nullable();
            $table->string('ncip_number')->nullable();
            $table->string('occupation')->nullable();
            $table->string('income')->nullable();
            $table->string('pwd')->nullable();
            $table->string('educational_level')->nullable();
            $table->string('degree')->nullable();
            $table->string('image')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ip_applicants');
    }
};
