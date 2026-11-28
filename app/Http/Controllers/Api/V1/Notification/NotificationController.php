<?php

namespace App\Http\Controllers\Api\V1\Notification;

use App\Http\Controllers\Controller;
use App\Http\Resources\Notification\NotificationResource;
use App\Models\Notification;
use App\Services\Notification\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $items = $this->notificationService->listForUser(
            $request->user(),
            $request->integer('per_page', 15)
        );

        return $this->success(
            NotificationResource::collection($items)->response()->getData(true),
            'Daftar notifikasi berhasil diambil.'
        );
    }

    public function markAsRead(Request $request, Notification $notification): JsonResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 404);

        $updated = $this->notificationService->markAsRead($notification);

        return $this->success(
            new NotificationResource($updated),
            'Notifikasi berhasil ditandai sebagai dibaca.'
        );
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        $count = $this->notificationService->markAllAsRead($request->user());

        return $this->success(
            ['updated_count' => $count],
            'Semua notifikasi berhasil ditandai sebagai dibaca.'
        );
    }
}
