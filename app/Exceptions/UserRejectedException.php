<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\RedirectResponse;

class UserRejectedException extends Exception
{
    public function __construct(?string $reason = null)
    {
        $message = $reason
            ? __('আপনার অ্যাকাউন্ট প্রত্যাখ্যান করা হয়েছে। কারণ: :reason', ['reason' => $reason])
            : __('Your account has been rejected. Contact an administrator for details.');
        parent::__construct($message);
    }

    public function render(): RedirectResponse
    {
        return redirect()->route('login')->withErrors([
            'email' => $this->getMessage(),
        ]);
    }
}
