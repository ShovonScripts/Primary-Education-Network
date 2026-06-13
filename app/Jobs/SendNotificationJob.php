<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected User $user,
        protected string $type,
        protected array $data,
    ) {}

    public function handle(NotificationService $service): void
    {
        $service->send($this->user, $this->type, $this->data);
    }

    public function tags(): array
    {
        return ['notification', 'user:' . $this->user->id, 'type:' . $this->type];
    }
}
