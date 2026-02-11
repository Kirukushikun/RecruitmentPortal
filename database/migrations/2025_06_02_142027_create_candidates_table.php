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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicant_data_id')->nullable();
            $table->string('last_name');
            $table->string('first_name');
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
            $table->string('employment_status')->nullable();
            $table->date('application_date')->nullable();
            $table->unsignedBigInteger('recruitment_stage_id')->nullable();
            $table->unsignedBigInteger('recruitment_status_id');
            $table->date('date_hired')->nullable();
            // resume
            $table->string('resume')->nullable();
            $table->longText('remarks')->nullable();
            $table->boolean('active_status')->default(true);
            $table->boolean('deleted_status')->default(false);
            $table->unsignedBigInteger('encoded_by_id')->nullable();
            $table->timestamps();

            $table->foreign('applicant_data_id')->references('id')->on('applicant_data')->onDelete('cascade');
            $table->foreign('recruitment_stage_id')->references('id')->on('recruitment_stages')->onDelete('cascade');
            $table->foreign('recruitment_status_id')->references('id')->on('recruitment_statuses')->onDelete('cascade');
            $table->foreign('encoded_by_id')->references('id')->on('users')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
