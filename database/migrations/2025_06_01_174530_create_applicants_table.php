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
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name')->nullable();
            $table->string('suffix')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_number');
            $table->date('date_of_birth');
            $table->string('sex');
            $table->string('marital_status');
            $table->string('citizenship');
            $table->string('educational_attainment');
            $table->string('programme')->nullable();
            $table->string('school')->nullable();
            $table->string('region');
            $table->string('province')->nullable();
            $table->string('city');
            $table->string('barangay');
            $table->string('street_address');
            $table->string('zip_code');
            // resume
            $table->string('resume')->nullable();
            $table->string('employment_status')->nullable();
            $table->string('password');
            $table->boolean('active_status')->default(true);
            $table->string('deleted_status')->default(false);
            $table->longText('access')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
