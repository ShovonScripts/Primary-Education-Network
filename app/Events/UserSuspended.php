<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserSuspended
{
    use Dispatchable, SerializesModels;

    public User $user;

    public User $suspendedBy;

    public ?string $reason;

    public function __construct(User $user, User $suspendedBy, ?string $reason = null)
    {
        $this->user = $user;
        $this->suspendedBy = $suspendedBy;
        $this->reason = $reason;
    }
}
