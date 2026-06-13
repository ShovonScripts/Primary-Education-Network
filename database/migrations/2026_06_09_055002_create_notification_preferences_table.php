<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('opinion_approved')->default(true);
            $table->boolean('opinion_rejected')->default(true);
            $table->boolean('opinion_published')->default(true);
            $table->boolean('event_registration')->default(true);
            $table->boolean('event_reminder')->default(true);
            $table->boolean('resource_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
