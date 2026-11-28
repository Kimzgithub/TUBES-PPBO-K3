<?php

namespace App\Services\Reaction;

use App\Contracts\Repositories\ReactionRepositoryInterface;
use App\Domain\Notifications\NotificationMessage;
use App\Enums\NotificationType;
use App\Enums\ReactionType;
use App\Models\User;
use App\Services\Notification\NotificationService;
use Illuminate\Database\Eloquent\Model;

class ReactionService
{
    public function __construct(
        private readonly ReactionRepositoryInterface $repo,
        private readonly ?NotificationService $notifier = null,
    ) {}

    /**
     * Toggle reaksi: tambah (added), ganti tipe (changed), atau hapus jika sama (removed).
     *
     * @return array{action: string, reaction: mixed, total: int, summary: array<string, int>}
     */
    public function react(Model $target, User $user, ReactionType $type): array
    {
        $existing = $target->reactions()->where('user_id', $user->id)->first();

        if ($existing && $existing->type === $type) {
            $this->repo->remove($target, $user);
            $summary = $this->repo->summaryFor($target);

            return [
                'action' => 'removed',
                'reaction' => null,
                'total' => array_sum($summary),
                'summary' => $summary,
            ];
        }

        $action = $existing ? 'changed' : 'added';
        $reaction = $this->repo->upsert($target, $user, $type);

        $owner = $target->author ?? null;
        if ($owner instanceof User && $this->notifier && class_exists(NotificationMessage::class)) {
            $this->notifier->notify($owner, new NotificationMessage(
                actor: $user,
                type: NotificationType::Reaction,
                title: 'Reaksi Baru',
                body: "{$user->username} memberikan reaksi {$type->value}.",
                data: [
                    'reactable_type' => class_basename($target),
                    'reactable_id' => $target->getKey(),
                    'reaction' => $type->value,
                ],
            ));
        }

        $summary = $this->repo->summaryFor($target);

        return [
            'action' => $action,
            'reaction' => $reaction->load('user'),
            'total' => array_sum($summary),
            'summary' => $summary,
        ];
    }

    public function unreact(Model $target, User $user): bool
    {
        return $this->repo->remove($target, $user);
    }
}
