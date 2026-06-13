<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();

            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_background')->nullable();

            $table->boolean('show_hero')->default(true);
            $table->boolean('show_breadcrumb')->default(true);
            $table->string('layout')->default('default');
            $table->string('sidebar_position')->default('right');

            $table->text('custom_css')->nullable();
            $table->text('custom_js_head')->nullable();
            $table->text('custom_js_footer')->nullable();

            $table->json('sections')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_settings');
    }
};
