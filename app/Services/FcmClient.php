<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\AndroidConfig;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class FcmClient
{
    protected $messaging;

    public function __construct()
    {
        $factory = (new Factory)->withServiceAccount(
    config('firebase.credentials.file')
);
        $this->messaging = $factory->createMessaging();
    }

    
    public function sendToToken(string $token, array $payload): array
    {
        try {
            $title = (string) ($payload['title'] ?? 'Flexi Desk');
            $body  = (string) ($payload['body'] ?? '');
            $data  = is_array($payload['data'] ?? null) ? $payload['data'] : [];

            // FCM data values must be strings. Omit null optional values.
            $rawData = array_merge([
                'title'          => $title,
                'body'           => $body,
                'profilePicture' => $data['profilePicture'] ?? 'http://testticket.myflexihr.com/public/images/dummy.png',
            ], $data);
            $payloadData = [];
            foreach ($rawData as $key => $value) {
                if ($value === null) {
                    continue;
                }
                if (is_bool($value)) {
                    $value = $value ? 'true' : 'false';
                } elseif (is_array($value) || is_object($value)) {
                    $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                } else {
                    $value = (string) $value;
                }
                $payloadData[(string) $key] = $value;
            }

            // Visible APNs alert. The previous payload was silent because it
            // only contained content-available.
            $apnsConfig = ApnsConfig::fromArray([
                'headers' => [
                    'apns-push-type' => 'alert',
                    'apns-priority'  => '10',
                ],
                'payload' => [
                    'aps' => [
                        'alert' => [
                            'title' => $title,
                            'body'  => $body,
                        ],
                        'sound' => 'default',
                    ],
                ],
            ]);

            // Android config
            $androidConfig = AndroidConfig::fromArray([
                'priority' => 'high',
            ]);

            $message = CloudMessage::withTarget('token', $token)
                ->withApnsConfig($apnsConfig)
                ->withAndroidConfig($androidConfig)
                ->withData($payloadData);

            $device = DB::table('user_device_tokens')
                ->where('fcm_token', $token)
                ->first(['user_id', 'platform', 'device_name']);

            Log::info('FCM outgoing payload', [
                'token_suffix' => substr($token, -8),
                'user_id'      => $device->user_id ?? null,
                'platform'     => $device->platform ?? 'unknown',
                'device_name'  => $device->device_name ?? null,
                'message'      => [
                    'apns' => [
                        'headers' => [
                            'apns-push-type' => 'alert',
                            'apns-priority'  => '10',
                        ],
                        'payload' => [
                            'aps' => [
                                'alert' => ['title' => $title, 'body' => $body],
                                'sound' => 'default',
                            ],
                        ],
                    ],
                    'android' => ['priority' => 'high'],
                    'data'    => $payloadData,
                ],
            ]);

            $response = $this->messaging->send($message);

            Log::info('✅ FCM sent', [
                'token_suffix' => substr($token, -8),
                'platform'     => $device->platform ?? 'unknown',
                'response'     => $response,
            ]);

            return [
                'success'  => true,
                'response' => $response,
            ];

        } catch (\Throwable $e) {
            $error = $e->getMessage();
            $normalizedError = strtolower(preg_replace('/[^a-z]/i', '', $error));

            // Firebase permanently invalidates tokens when an app is removed,
            // restored, or its local app data is cleared. Do not retry them.
            if (str_contains($normalizedError, 'notregistered') || str_contains($normalizedError, 'unregistered')) {
                DB::table('user_device_tokens')->where('fcm_token', $token)->delete();
                DB::table('notification_fcm_token')->where('fcm_token', $token)->delete();

                Log::warning('Removed invalid FCM token', [
                    'token_suffix' => substr($token, -8),
                ]);
            }

            Log::error('❌ FCM failed', [
                'error'        => $error,
                'token_suffix' => substr($token, -8),
            ]);

            return [
                'success' => false,
                'error'   => $error,
            ];
        }
    }
}
