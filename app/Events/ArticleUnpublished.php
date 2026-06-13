<?php

namespace App\Events;

use App\Models\Opinion;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

class ArticleUnpublished
{
    use Dispatchable;

    public function __construct(
        public Opinion $opinion,
        public User $editor,
    ) {}
}
