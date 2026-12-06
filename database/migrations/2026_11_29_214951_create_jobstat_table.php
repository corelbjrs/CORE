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
        Schema::create('jobstat', function (Blueprint $table) {
            $table->id();
            $table->string('idno')->unique();
            $table->string('employer_idno')->nullable();
            $table->foreign('employer_idno')->references('idno')->on('employers')->onDelete('set null');
            $table->string('employment_status')->nullable();
            $table->string('feedback')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobstat');
    }
};
