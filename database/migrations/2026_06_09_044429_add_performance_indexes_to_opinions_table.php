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
        Schema::table('opinions', function (Blueprint $table) {
            $table->index(['category_id', 'status', 'published_at'], 'idx_opinions_cat_status_pub');
            $table->index(['user_id', 'status', 'published_at'], 'idx_opinions_user_status_pub');
            $table->index(['view_count', 'status'], 'idx_opinions_views_status');
            $table->index(['is_featured', 'status', 'published_at'], 'idx_opinions_featured_status_pub');
        });
    }

    public function down(): void
    {
        Schema::table('opinions', function (Blueprint $table) {
            $table->dropIndex('idx_opinions_cat_status_pub');
            $table->dropIndex('idx_opinions_user_status_pub');
            $table->dropIndex('idx_opinions_views_status');
            $table->dropIndex('idx_opinions_featured_status_pub');
        });
    }
};
