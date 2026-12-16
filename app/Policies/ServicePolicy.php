<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->category_id !== null;
    }

    public function view(User $user, Service $service): bool
    {
        return $user->canAccessCategory($service->category_id);
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->category_id !== null;
    }

    public function update(User $user, Service $service): bool
    {
        return $user->canAccessCategory($service->category_id);
    }

    public function delete(User $user, Service $service): bool
    {
        return $user->canAccessCategory($service->category_id);
    }

    public function restore(User $user, Service $service): bool
    {
        return $user->canAccessCategory($service->category_id);
    }

    public function forceDelete(User $user, Service $service): bool
    {
        return false;
    }
}
