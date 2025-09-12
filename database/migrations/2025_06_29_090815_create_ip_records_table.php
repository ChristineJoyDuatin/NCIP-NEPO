<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ip_applicants', function (Blueprint $table) {
            $table->id();

            // ✅ Optional Archive or Status Column
            $table->boolean('is_archived')->default(false);

            // Personal Info
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('sex')->nullable();
            $table->string('ip_group')->nullable();
            $table->date('birth_date')->nullable();

            // Place of Origin
            $table->string('origin_province')->nullable();
            $table->string('origin_municipality')->nullable();
            $table->string('origin_barangay')->nullable();

            // Present Address
            $table->string('province')->nullable();
            $table->string('municipality')->nullable();
            $table->string('barangay')->nullable();

            // Census
            $table->date('census_date')->nullable();

            // Additional Info
            $table->string('civil_status')->nullable();
            $table->string('religion')->nullable();
            $table->string('ncip_number')->nullable();
            $table->string('occupation')->nullable();
            $table->string('income')->nullable();
            $table->string('pwd')->nullable();
            $table->string('educational_level')->nullable();
            $table->string('degree')->nullable();
            $table->string('image')->nullable();

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip_applicants');
    }
};
