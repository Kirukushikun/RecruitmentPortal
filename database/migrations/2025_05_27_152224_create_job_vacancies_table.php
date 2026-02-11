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
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_title_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('location_id');
            $table->unsignedBigInteger('hiring_manager_id');
            $table->date('date_opened');
            $table->date('target_fill_date')->nullable();
            $table->date('deadline')->nullable();
            $table->string('job_type')->nullable();
            $table->string('job_level')->nullable();
            $table->string('salary')->nullable();
            $table->string('date_closed')->nullable();
            $table->integer('days_open')->nullable();
            $table->unsignedBigInteger('tracker_status_id');
            $table->longText('remarks')->nullable();
            $table->boolean('urgent')->default(true);
            $table->boolean('hiring_multiple_candidates')->default(false);
            $table->boolean('active_status')->default(false);
            $table->boolean('deleted_status')->default(true);
            $table->unsignedBigInteger('encoded_by_id');
            $table->timestamps();

            $table->foreign('job_title_id')->references('id')->on('job_titles')->onDelete('cascade');
            $table->foreign('department_id')->references('id')->on('department_divisions')->onDelete('cascade');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade');
            $table->foreign('hiring_manager_id')->references('id')->on('hiring_managers')->onDelete('cascade');
            $table->foreign('tracker_status_id')->references('id')->on('job_vacancy_tracker_statuses')->onDelete('cascade');
            $table->foreign('encoded_by_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
