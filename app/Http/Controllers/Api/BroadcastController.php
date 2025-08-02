<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Token;
use App\Models\User;

class BroadcastController extends Controller
{
    public function authenticate(Request $request)
    {
        Log::info('BroadcastController auth request received.', [
        'headers' => $request->headers->all(),
    ]);

    // Try to authenticate the user using the API guard
    $user = Auth::guard('api')->user();

    if (!$user) {
        Log::warning('Broadcast auth failed: user not authenticated.');
        abort(403, 'Unauthorized');
    }

    Log::info('Broadcast user authenticated', ['user_id' => $user->id]);

    return Broadcast::auth($request);
    }
}
