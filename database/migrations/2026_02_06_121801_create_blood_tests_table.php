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
        Schema::create('blood_tests', function (Blueprint $table) {
            $table->id();
            $table->integer('donor_id');
            $table->foreignId('blood_group_id')->constrained();
            $table->string('hiv')->nullable();
            $table->string('hepatitis_b')->nullable();
            $table->string('hepatitis_c')->nullable();
            $table->string('malaria')->nullable();
            $table->string('dengue')->nullable();
            $table->string('chikungunya')->nullable();
            $table->string('other')->nullable();
            $table->string('result')->nullable();
            $table->string('status')->default('pending');
            $table->foreignId('tested_by')->nullable()->constrained('users')->nullOnDelete();
    $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_tests');
    }
};
