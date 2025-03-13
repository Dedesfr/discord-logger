<?php

use Dedesfr\DiscordLogger\Http\Controllers\DiscordController;
use Illuminate\Support\Facades\Route;

Route::get('/wb-discord-success', [DiscordController::class, 'success']);
Route::get('/wb-discord-failed', [DiscordController::class, 'failed']);
