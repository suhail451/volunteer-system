<?php

namespace App\Policies;

use App\Models\Signup;
use App\Models\User;

class SignupPolicy
{
    public function cancel(User $user, Signup $signup): bool
    {
        return $signup->user_id === $user->id;
    }
}