<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // UserInteraction::updateUserSkillLevel() has always set this
            // (and it's already in User's $fillable/casts as an 'array'),
            // but the column never existed - every completed interaction
            // with engagement_score > 0.5 threw a fatal QueryException on
            // save.
            $table->json('skill_levels')->nullable()->after('skills');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('skill_levels');
        });
    }
};
