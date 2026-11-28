<?php

namespace App\Contracts\Notifications;

use App\Domain\Notifications\NotificationMessage;
use App\Models\User;

interface NotificationChannelInterface
{
    public function channelName(): string;

    public function supports(User $recipient): bool;

    public function send(User $recipient, NotificationMessage $msg): void;
}
