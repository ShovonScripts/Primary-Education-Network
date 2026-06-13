<?php

namespace App\Exceptions;

use Exception;

class UserSuspendedException extends Exception
{
    public function __construct()
    {
        parent::__construct(__('Your account has been suspended. Contact an administrator for details.'));
    }

    public function render(): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('login')->withErrors([
            'email' => $this->getMessage(),
        ]);
    }
}
