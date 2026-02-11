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
        Schema::create('job_vacancy_tracker_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('status')->unique();
            $table->string('color')->unique();
            $table->string('description')->nullable();
            $table->boolean('active_status')->default(true);
            $table->boolean('deleted_status')->default(true);
            $table->unsignedBigInteger('encoded_by_id');
            $table->timestamps();

            $table->foreign('encoded_by_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_vacancy_tracker_statuses');
    }
};
