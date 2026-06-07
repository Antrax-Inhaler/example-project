<?php

namespace App\Policies;

use Illuminate\Foundation\Auth\User;

class ModelPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }
    
    /**
     * Determine if the given model can be viewed by the user.
     */
    public function view(User $user, $model): bool
    {
        return true;
    }
    
    /**
     * Determine if the given model can be created by the user.
     */
    public function create(User $user): bool
    {
        return true;
    }
    
    /**
     * Determine if the given model can be updated by the user.
     */
    public function update(User $user, $model): bool
    {
        return true;
    }
    
    /**
     * Determine if the given model can be deleted by the user.
     */
    public function delete(User $user, $model): bool
    {
        return true;
    }
}