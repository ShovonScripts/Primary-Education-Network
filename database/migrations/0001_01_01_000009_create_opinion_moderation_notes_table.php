<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opinion_moderation_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opinion_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('type')->default('note');
            $table->text('note');
            $table->json('meta')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['opinion_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opinion_moderation_notes');
    }
};
