<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserApproved
{
    use Dispatchable, SerializesModels;

    public User $user;

    public User $approvedBy;

    public function __construct(User $user, User $approvedBy)
    {
        $this->user = $user;
        $this->approvedBy = $approvedBy;
    }
}
