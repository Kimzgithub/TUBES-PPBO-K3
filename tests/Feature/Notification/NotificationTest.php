<?php

namespace Tests\Feature\Notification;

use App\Domain\Notifications\NotificationMessage;
use App\Enums\NotificationType;
use App\Mail\NotificationMail;
use App\Models\User;
use App\Services\Notification\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notify_sends_in_app_and_email_when_enabled(): void
    {
        Mail::fake();

        $actor = User::factory()->create();
        $recipient = User::factory()->create(['notify_via_email' => true]);

        $service = app(NotificationService::class);
        $message = new NotificationMessage(
            actor: $actor,
            type: NotificationType::Follow,
            title: 'Pengikut Baru',
            body: "{$actor->username} mulai mengikuti kamu.",
            data: ['follower_username' => $actor->username],
        );

        $service->notify($recipient, $message);

        $this->assertDatabaseHas('notifications', [
            'user_id'  => $recipient->id,
            'actor_id' => $actor->id,
            'type'     => NotificationType::Follow->value,
            'channel'  => 'in_app',
            'title'    => 'Pengikut Baru',
        ]);

        Mail::assertSent(NotificationMail::class, function (NotificationMail $mail) use ($recipient): bool {
            return $mail->hasTo($recipient->email);
        });
    }

    public function test_notify_skips_when_actor_is_recipient(): void
    {
        Mail::fake();

        $user = User::factory()->create(['notify_via_email' => true]);
        $service = app(NotificationService::class);

        $service->notify($user, new NotificationMessage(
            actor: $user,
            type: NotificationType::Reaction,
            title: 'Reaksi Baru',
            body: 'Tidak boleh terkirim ke diri sendiri.',
        ));

        $this->assertDatabaseCount('notifications', 0);
        Mail::assertNothingSent();
    }
}
