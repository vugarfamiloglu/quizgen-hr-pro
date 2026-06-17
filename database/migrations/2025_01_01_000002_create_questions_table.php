<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->index();
            $table->string('type')->default('multiple'); // multiple | text
            $table->text('prompt');
            $table->json('options')->nullable();          // ["A","B",...] for multiple
            $table->unsignedInteger('correct_index')->default(0); // for multiple
            $table->string('correct_text')->default('');  // keyword for text answers
            $table->unsignedInteger('points')->default(1);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
