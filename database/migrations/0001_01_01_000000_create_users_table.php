<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Student ID or Staff ID (single login field)
            $table->string('university_id')->unique();

            // Role-based access
            $table->enum('role', ['student', 'staff', 'admin', 'president']);

            // Admin office/department (needed later for Module 3 filtering)
            $table->string('department')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
