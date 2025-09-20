<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() ||
               $order->user_id === $user->id ||
               ($user->isVendor() && $order->items()->whereHas('product', function ($query) use ($user) {
                   $query->where('vendor_id', $user->vendor->id);
               })->exists());
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        return $user->isAdmin() ||
               ($user->isVendor() && $order->items()->whereHas('product', function ($query) use ($user) {
                   $query->where('vendor_id', $user->vendor->id);
               })->exists());
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }
}
