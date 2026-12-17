<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_resource_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_resource_id')->constrained()->onDelete('cascade');
            $table->foreignId('skill_id')->constrained()->onDelete('cascade');
            $table->float('weight')->default(1.0); // How much this resource contributes to the skill
            $table->timestamps();

            $table->unique(['learning_resource_id', 'skill_id'], 'resource_skill_unique');
            $table->index('skill_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_resource_skills');
    }
};
