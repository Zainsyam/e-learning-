<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description');
            $table->string('image_path');
            $table->string('criteria_type'); // level, points, assignment, etc
            $table->integer('criteria_value');
            $table->timestamps();
        });

        Schema::create('student_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('badge_id')->constrained()->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->timestamp('awarded_at')->useCurrent();
            
            $table->unique(['student_id', 'badge_id', 'class_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_badges');
        Schema::dropIfExists('badges');
    }
};