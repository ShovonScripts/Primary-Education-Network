<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserRejected
{
    use Dispatchable, SerializesModels;

    public User $user;

    public User $rejectedBy;

    public ?string $reason;

    public function __construct(User $user, User $rejectedBy, ?string $reason = null)
    {
        $this->user = $user;
        $this->rejectedBy = $rejectedBy;
        $this->reason = $reason;
    }
}
