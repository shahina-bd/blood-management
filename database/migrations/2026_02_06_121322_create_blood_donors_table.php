<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blood_donors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email', 255)->unique();
            $table->string('phone', 20)->unique();
            $table->date('date_of_birth');
            $table->string('gender');
            $table->foreignId('blood_group_id')
                ->constrained('blood_groups')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('status')->default('active');
            $table->string('address')->nullable();
            $table->boolean('is_eligible')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_donors');
    }
};
