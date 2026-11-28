<?php

namespace App\Services\Notification;

use App\Contracts\Notifications\NotificationChannelInterface;
use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Domain\Notifications\NotificationMessage;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationService
{
    /**
     * @param  iterable<NotificationChannelInterface>  $channels
     */
    public function __construct(
        private readonly iterable $channels,
        private readonly NotificationRepositoryInterface $repository,
    ) {}

    public function notify(User $recipient, NotificationMessage $msg): void
    {
        if ($recipient->is($msg->getActor())) {
            return;
        }

        foreach ($this->channels as $channel) {
            if ($channel->supports($recipient)) {
                $channel->send($recipient, $msg);
            }
        }
    }

    public function listForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->forRecipient($user, $perPage);
    }

    public function markAsRead(Notification $notif): Notification
    {
        return $this->repository->markAsRead($notif);
    }

    public function markAllAsRead(User $user): int
    {
        return $this->repository->markAllAsRead($user);
    }
}
