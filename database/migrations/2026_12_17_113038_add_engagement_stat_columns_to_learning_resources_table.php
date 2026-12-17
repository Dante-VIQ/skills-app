<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_resources', function (Blueprint $table) {
            // UserInteraction::updateResourceStats() has always incremented/set
            // these on 'view', 'like', 'watch_complete' and 'rate' interactions,
            // but the columns never existed - every such interaction threw a
            // fatal QueryException the instant it was saved.
            $table->unsignedInteger('view_count')->default(0)->after('is_free');
            $table->unsignedInteger('likes_count')->default(0)->after('view_count');
            $table->unsignedInteger('completion_count')->default(0)->after('likes_count');
            $table->float('avg_rating')->default(0)->after('completion_count');
        });
    }

    public function down(): void
    {
        Schema::table('learning_resources', function (Blueprint $table) {
            $table->dropColumn(['view_count', 'likes_count', 'completion_count', 'avg_rating']);
        });
    }
};
