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
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('idno');
            $table->string('job_id', 50)->unique();
            $table->string('job_type', 1);
            $table->string('job_category', 3);
            $table->json('course');
            $table->json('skills_required');
            $table->string('job_title',100)->nullable();
            $table->text('job_summary')->nullable();
            $table->text('job_description')->nullable();
            $table->text('job_requirements')->nullable();
            $table->decimal('salary_range', 10, 2)->nullable();
            $table->string('province',50)->nullable();
            $table->string('town',50)->nullable();
            $table->string('barangay',50)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('sex_preference',1);
            $table->integer('num_positions');
            $table->boolean('is_active')->default(true);
            $table->string('rec_act', 3);
            $table->string('overseas_country', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
