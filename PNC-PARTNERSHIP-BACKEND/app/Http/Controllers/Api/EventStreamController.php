<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventStreamController extends Controller
{
    /**
     * Stream real-time events via Server-Sent Events (SSE).
     * Authenticates via ?token= query param (since EventSource does not
     * support custom headers). Falls back to polling if SSE fails.
     */
    public function stream(Request $request): StreamedResponse
    {
        // Authenticate via token query parameter
        $token = $request->query('token');
        if ($token) {
            $accessToken = PersonalAccessToken::findToken($token);
            if ($accessToken) {
                Auth::login($accessToken->tokenable);
            }
        }

        $response = new StreamedResponse(function () use ($request) {
            // Disable output buffering
            if (ob_get_level()) {
                ob_end_clean();
            }

            // Ensure headers are sent
            header('Content-Type: text/event-stream');
            header('Cache-Control: no-cache');
            header('Connection: keep-alive');
            header('X-Accel-Buffering: no');

            $lastCheck = now()->subSeconds(10);
            $user = Auth::user();

            if (! $user) {
                echo "event: error\ndata: {\"message\":\"Unauthenticated\"}\n\n";
                ob_flush();
                flush();
                return;
            }

            // Send initial connection event
            echo "event: connected\ndata: {\"message\":\"Connected\"}\n\n";
            ob_flush();
            flush();

            $knownIds = [];

            // Keep connection alive — check for new notifications every 5 seconds
            while (! connection_aborted()) {
                try {
                    $notifications = Notification::forUser($user->id)
                        ->where('created_at', '>=', $lastCheck)
                        ->get();

                    foreach ($notifications as $notification) {
                        // Skip already-sent notifications
                        if (in_array($notification->id, $knownIds)) {
                            continue;
                        }
                        $knownIds[] = $notification->id;

                        $eventType = match ($notification->type) {
                            'partner_registered' => 'partner-created',
                            'agreement_expiring'  => 'agreement-expiring',
                            'agreement_expired'   => 'agreement-expired',
                            default               => 'notification',
                        };

                        $payload = json_encode([
                            'id'         => $notification->id,
                            'type'       => $notification->type,
                            'title'      => $notification->title,
                            'message'    => $notification->message,
                            'is_read'    => $notification->is_read,
                            'created_at' => $notification->created_at?->toISOString(),
                        ]);

                        echo "event: {$eventType}\ndata: {$payload}\n\n";
                        ob_flush();
                        flush();
                    }

                    // Send a keep-alive comment every cycle
                    echo ": keepalive\n\n";
                    ob_flush();
                    flush();

                    $lastCheck = now();
                } catch (\Throwable $e) {
                    // Silently continue on error
                }

                sleep(5);
            }
        });

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache');
        $response->headers->set('Connection', 'keep-alive');
        $response->headers->set('X-Accel-Buffering', 'no');

        return $response;
    }
}
