<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CreateAuditLogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected User $user,
        protected string $event,
        protected string $auditableType,
        protected int $auditableId,
        protected ?array $oldValues = null,
        protected ?array $newValues = null,
        protected ?string $url = null,
        protected ?string $ipAddress = null,
        protected ?string $userAgent = null,
    ) {}

    public function handle(): void
    {
        AuditLog::create([
            'user_id' => $this->user->id,
            'event' => $this->event,
            'auditable_type' => $this->auditableType,
            'auditable_id' => $this->auditableId,
            'old_values' => $this->oldValues,
            'new_values' => $this->newValues,
            'url' => $this->url,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
        ]);
    }

    public function tags(): array
    {
        return ['audit-log', 'event:' . $this->event];
    }
}
