<?php

namespace App\Domain\Notifications;

use App\Enums\NotificationType;
use App\Models\User;

class NotificationMessage
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(
        private readonly User $actor,
        private readonly NotificationType $type,
        private readonly string $title,
        private readonly string $body,
        private readonly array $data = [],
    ) {}

    public function getActor(): User
    {
        return $this->actor;
    }

    public function getType(): NotificationType
    {
        return $this->type;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }
}
