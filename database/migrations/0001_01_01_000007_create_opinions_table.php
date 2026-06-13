<?php

use App\Enums\OpinionStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opinions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('opinion_categories')->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->text('summary')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('status')->default(OpinionStatus::Draft->value);
            $table->unsignedSmallInteger('reading_time')->nullable();
            $table->unsignedInteger('view_count')->default(0);

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_on_homepage')->default(false);

            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('published_at')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['is_featured', 'is_on_homepage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opinions');
    }
};
