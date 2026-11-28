<?php

use App\Http\Controllers\Api\V1\Notification\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/notifications', [NotificationController::class, 'index']);
Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
