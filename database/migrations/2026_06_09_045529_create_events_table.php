<?php

use App\Enums\EventStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->string('banner')->nullable();
            $table->string('location');
            $table->string('event_type')->default('offline');
            $table->string('event_category')->nullable();

            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->dateTime('registration_deadline')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->unsignedInteger('current_participants')->default(0);

            $table->string('status')->default(EventStatus::Draft->value);
            $table->boolean('is_featured')->default(false);
            $table->json('meta')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'start_date']);
            $table->index(['is_featured', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
