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
    Schema::create('requests', function (Blueprint $table) {
        $table->id();
        $table->string('request_number')->unique();
        $table->date('date');
        $table->string('equipment');
        $table->string('malfunction_type');
        $table->text('description');
        $table->string('client');
        $table->enum('status', ['в ожидании', 'в работе', 'выполнено'])->default('в ожидании');
        $table->unsignedBigInteger('assigned_to')->nullable(); // ответственный (user_id)
        $table->timestamps();

        $table->foreign('assigned_to')->references('id')->on('users')->nullOnDelete();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
