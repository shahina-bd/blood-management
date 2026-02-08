<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
    $table->id();

    $table->unsignedBigInteger('hospital_id');
    $table->unsignedBigInteger('blood_group_id');
    $table->unsignedBigInteger('accepted_by')->nullable();

    $table->unsignedInteger('quantity');
    $table->date('request_date')->useCurrent();
    $table->string('status', 20)->default('pending');

    $table->timestamps();

    $table->foreign('hospital_id')
          ->references('id')->on('hospitals')
          ->onUpdate('cascade')
          ->onDelete('restrict');

    $table->foreign('blood_group_id')
          ->references('id')->on('blood_groups')
          ->onUpdate('cascade')
          ->onDelete('restrict');

    $table->foreign('accepted_by')
          ->references('id')->on('users')
          ->nullOnDelete();

    $table->engine = 'InnoDB';
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
