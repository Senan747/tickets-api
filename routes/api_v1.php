<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\TicketController;
use App\Http\Controllers\Api\V1\UserTicketsController;


Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::apiResource("tickets", TicketController::class)->except(['update']);
    Route::put("tickets/{ticket}", [TicketController::class, 'replace']);
    Route::patch("tickets/{ticket}", [TicketController::class, 'update']);
    Route::apiResource("users", \App\Http\Controllers\Api\V1\UserController::class);
    Route::apiResource("users.tickets", UserTicketsController::class)->except(['update']);
    Route::put('users/{user}/tickets/{ticket}', [UserTicketsController::class, 'replace']);
    Route::patch("users/{user}/tickets/{ticket}", [UserTicketsController::class, 'update']);
});
