<?php

namespace App\Events;

use App\Models\Opinion;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

class ArticleRejected
{
    use Dispatchable;

    public function __construct(
        public Opinion $opinion,
        public User $editor,
        public string $reason,
    ) {}
}
