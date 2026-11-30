<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    /**
     * Register the Firebase browser token for the currently authenticated web
     * session. Mobile clients continue to use the Sanctum API endpoint.
     */
    public function registerWebToken(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:4096'],
            'platform' => ['nullable', 'string', 'max:50'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = $request->user();
        $deviceName = $data['device_name'] ?? 'web';
        $token = trim($data['token']);

        // Keep one current browser token per user/device. This also removes
        // expired tokens left behind by a previous browser permission grant.
        DB::table('user_device_tokens')
            ->where('user_id', $user->id)
            ->where('device_name', $deviceName)
            ->where('fcm_token', '!=', $token)
            ->delete();

        $existing = DB::table('user_device_tokens')
            ->where('user_id', $user->id)
            ->where('fcm_token', $token)
            ->first();

        if ($existing) {
            DB::table('user_device_tokens')
                ->where('id', $existing->id)
                ->update([
                    'device_name' => $deviceName,
                    'platform' => $data['platform'] ?? ($existing->platform ?? 'web'),
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('user_device_tokens')->insert([
                'user_id' => $user->id,
                'fcm_token' => $token,
                'platform' => $data['platform'] ?? 'web',
                'device_name' => $deviceName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Web notification token registered.']);
    }
}
