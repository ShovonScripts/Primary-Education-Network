<?php

namespace App\Events;

use App\Models\Opinion;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

class ArticleApproved
{
    use Dispatchable;

    public function __construct(
        public Opinion $opinion,
        public User $editor,
        public ?string $note = null,
    ) {}
}
