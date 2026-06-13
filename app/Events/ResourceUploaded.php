<?php

namespace App\Events;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;

class ResourceUploaded
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public Resource $resource,
        public User $uploader,
    ) {}
}
