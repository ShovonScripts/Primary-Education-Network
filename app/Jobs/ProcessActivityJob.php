<?php

namespace App\Jobs;

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessActivityJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected User $user,
        protected ActivityType $type,
        protected string $description,
        protected ?string $subjectType = null,
        protected ?int $subjectId = null,
        protected ?array $properties = null,
    ) {}

    public function handle(): void
    {
        Activity::create([
            'user_id' => $this->user->id,
            'type' => $this->type,
            'description' => $this->description,
            'subject_type' => $this->subjectType,
            'subject_id' => $this->subjectId,
            'properties' => $this->properties,
        ]);
    }

    public function tags(): array
    {
        return ['activity', 'type:' . $this->type->value];
    }
}
