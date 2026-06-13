<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_metadata', function (Blueprint $table) {
            $table->id();

            $table->string('page_key')->unique()->nullable()->comment('Static page identifier: home, about, contact, events, resources, etc.');
            $table->nullableMorphs('seoable');

            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            $table->string('canonical_url')->nullable();
            $table->string('robots')->default('index,follow');

            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('og_type')->default('website');

            $table->string('twitter_card')->default('summary_large_image');

            $table->text('json_ld')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('page_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_metadata');
    }
};
