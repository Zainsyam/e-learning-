<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('submission_student', function (Blueprint $table) {
            $table->id();
            // Pastikan nama tabel di constrained() sudah benar
            $table->foreignId('student_assignment_id')->constrained('student_assignments')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('submission_student');
    }
};