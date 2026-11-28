<?php

namespace App\Repositories;

use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Domain\Notifications\NotificationMessage;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function create(User $recipient, NotificationMessage $msg, string $channel = 'in_app'): Notification
    {
        return Notification::create([
            'user_id'  => $recipient->id,
            'actor_id' => $msg->getActor()->id,
            'type'     => $msg->getType()->value,
            'channel'  => $channel,
            'title'    => $msg->getTitle(),
            'body'     => $msg->getBody(),
            'data'     => $msg->getData(),
        ]);
    }

    public function forRecipient(User $recipient, int $perPage = 15): LengthAwarePaginator
    {
        return Notification::where('user_id', $recipient->id)
            ->latest('created_at')
            ->paginate($perPage);
    }

    public function markAsRead(Notification $notification): Notification
    {
        $notification->update(['read_at' => now()]);

        return $notification->refresh();
    }

    public function markAllAsRead(User $recipient): int
    {
        return Notification::where('user_id', $recipient->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
