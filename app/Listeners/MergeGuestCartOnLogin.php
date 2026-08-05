<?php

namespace App\Listeners;

use App\Services\CartService;
use Illuminate\Auth\Events\Login;

class MergeGuestCartOnLogin
{
    public function __construct(private CartService $cartService)
    {
        //
    }

    /**
     * Runs synchronously, before the session ID is regenerated post-login,
     * so the guest cart (keyed by the pre-login session ID) is still findable.
     */
    public function handle(Login $event): void
    {
        $this->cartService->mergeGuestCartIntoUser($event->user);
    }
}
