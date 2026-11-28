<?php

namespace App\Domain\Notifications\Channels;

use App\Contracts\Notifications\NotificationChannelInterface;
use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Domain\Notifications\NotificationMessage;
use App\Models\User;

class InAppChannel implements NotificationChannelInterface
{
    public function __construct(
        private readonly NotificationRepositoryInterface $repository,
    ) {}

    public function channelName(): string
    {
        return 'in_app';
    }

    public function supports(User $recipient): bool
    {
        return true;
    }

    public function send(User $recipient, NotificationMessage $msg): void
    {
        $this->repository->create($recipient, $msg, $this->channelName());
    }
}
