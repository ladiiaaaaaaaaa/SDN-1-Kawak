<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nis')->unique(); // Nomor Induk Siswa
            $table->string('grade'); // Kelas
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date');
            $table->text('address')->nullable();
            $table->string('phone_parent')->nullable();
            $table->string('parent_name');
            $table->string('parent_email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->date('enrollment_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
