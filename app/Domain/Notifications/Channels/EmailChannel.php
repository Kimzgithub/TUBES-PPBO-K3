<?php

namespace App\Domain\Notifications\Channels;

use App\Contracts\Notifications\NotificationChannelInterface;
use App\Domain\Notifications\NotificationMessage;
use App\Mail\NotificationMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class EmailChannel implements NotificationChannelInterface
{
    public function channelName(): string
    {
        return 'email';
    }

    public function supports(User $recipient): bool
    {
        return (bool) $recipient->notify_via_email;
    }

    public function send(User $recipient, NotificationMessage $msg): void
    {
        Mail::to($recipient->email)->send(new NotificationMail($recipient, $msg));
    }
}
