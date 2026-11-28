<?php

namespace App\Contracts\Repositories;

use App\Domain\Notifications\NotificationMessage;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface NotificationRepositoryInterface
{
    public function create(User $recipient, NotificationMessage $msg, string $channel = 'in_app'): Notification;

    public function forRecipient(User $recipient, int $perPage = 15): LengthAwarePaginator;

    public function markAsRead(Notification $notification): Notification;

    public function markAllAsRead(User $recipient): int;
}
