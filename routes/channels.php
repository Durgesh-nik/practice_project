<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

// Public channel for testing
Broadcast::channel('test-channel', function ($user) {
    return true;
});

// Private channel for authenticated users
Broadcast::channel('private-user-channel', function ($user) {
    Log::info('PRIVATE CHANNEL AUTH', [
        'user' => $user ? $user->toArray() : null,
        'authenticated' => $user ? 'yes' : 'no'
    ]);
    return $user !== null;
});

// User-specific channel with better debugging
Broadcast::channel('App.Models.User.{userId}', function ($user, $id) {
    Log::info('BROADCAST AUTH ATTEMPT', [
        'auth_user' => optional($user)->toArray(),
        'expected_id' => $id,
        'user_exists' => $user ? 'yes' : 'no',
        'user_id' => $user ? $user->id : 'null',
        'request_headers' => request()->headers->all(),
        'auth_header' => request()->header('Authorization'),
        'channel_name' => request()->input('channel_name'),
        'socket_id' => request()->input('socket_id'),
    ]);

    if (!$user) {
        Log::error('BROADCAST AUTH FAILED: No authenticated user');
        return false;
    }

    // Convert both to integers for comparison
    $userId = (int) $user->id;
    $expectedId = (int) $id;
    
    $result = $userId === $expectedId;
    
    Log::info('BROADCAST AUTH RESULT', [
        'user_id' => $userId,
        'expected_id' => $expectedId,
        'authorized' => $result ? 'yes' : 'no'
    ]);

    return $result;
});

// Allow all authenticated users for testing
Broadcast::channel('private-*', function ($user) {
    Log::info('PRIVATE WILDCARD CHANNEL', [
        'user' => $user ? $user->toArray() : null,
        'channel' => request()->input('channel_name')
    ]);
    return $user !== null;
});
