<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Basic Details
            $table->date('dob')->nullable();
            $table->string('gender')->nullable();
            // Additional Details
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            // Occupational Details (Optional)
            $table->string('occupation')->nullable();
            $table->string('department')->nullable();
            // Salary Details
            $table->decimal('salary', 10, 2)->nullable();
            // Credentials (files) - storing path
            $table->string('resume_path')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};
