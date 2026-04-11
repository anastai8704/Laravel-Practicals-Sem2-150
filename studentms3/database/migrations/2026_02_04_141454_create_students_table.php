<?php
// File: database/migrations/xxxx_xx_xx_create_students_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();               // Primary Key
            $table->string('name');    // Student Name
            $table->string('email')->unique(); // Email
            $table->integer('age');    // Age
            $table->timestamps();      // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
