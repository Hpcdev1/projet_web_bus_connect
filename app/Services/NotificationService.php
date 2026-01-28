<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\NewUserRegistered;

class NotificationService
{
    /**
     * Notifie un ou plusieurs admins qu'un nouvel utilisateur s'est inscrit
     */
    public function notifyAdminsNewUser(User $user)
    {
        // Récupère tous les superadmins
        $admins = User::where('role', 'superadmin')->get();

        foreach ($admins as $admin) {
            $admin->notify(new NewUserRegistered($user));
        }
    }

    /**
     * Marque une notification comme lue
     */
    public function markAsRead($user, $notificationId)
    {
        $notification = $user->notifications()->where('id', $notificationId)->first();
        if ($notification) {
            $notification->markAsRead();
        }
    }
}
