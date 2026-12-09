<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LineWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        // Log the incoming request
        Log::info('Webhook received', ['request' => $request->all()]);

        // Check if the event type is 'follow'
        $eventType = $request->input('events.0.type');
        if ($eventType === 'follow') {
            // Extract userId from the 'follow' event
            $userId = $request->input('events.0.source.userId');
            Log::info('User ID extracted from follow event', ['userId' => $userId]);

            // Respond with a 200 OK status
            return response()->json(['message' => 'Follow event received', 'userId' => $userId], 200);
        }

        // Respond with a 400 Bad Request for unsupported events
        return response()->json(['message' => 'Unsupported event type'], 400);
    }
}
