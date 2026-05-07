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
        Schema::create('students', function (Blueprint $table) {
         $table->id();
        $table->string('name', 100);
        $table->string('email', 100)->unique();
        $table->string('phone', 20);
        $table->string('s_class', 50);
        $table->string('department', 100);
        $table->string('institute', 150);
        $table->text('address');
        $table->enum('gender', ['Male', 'Female', 'Other']);
        $table->string('parents', 100);
        $table->string('parents_phone', 20);
        $table->string('blood_group', 10);
        $table->string('photo')->nullable();
        $table->date('date_of_birth');
        $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
