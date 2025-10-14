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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->json('title');
            $table->enum('status',['pending','active']);
            $table->timestamps();
            $table->softDeletes();




            $table->foreignId('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreignId('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreignId('outher_id')->constrained('users')->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

// varchar => string
// text => text
// int => intege
// boolean => boolean
// enum
