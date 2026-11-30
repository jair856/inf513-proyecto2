<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class PushSubscriptionPolicy
{
    public function viewConfig(User $user): Response
    {
        return Response::allow();
    }

    public function manage(User $user): Response
    {
        return Response::allow();
    }
}
