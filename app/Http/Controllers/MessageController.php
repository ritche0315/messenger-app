<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Events\NewMessageNotification;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Function para mag-send ng message
    public function sendMessage(Request $request)
    {
        // 1. Validasyon (Optional pero recommended)
        $request->validate([
            'content' => 'required|string'
        ]);

        // 2. I-save ang message sa Database
        $message = Message::create([
            'content' => $request->input('content')
        ]);

        // 3. I-broadcast ang event (Ito ang magpapagana sa Swoole/Reverb)
        // Sinasabi nito: "Hoy system, may bagong message! Ikalat mo sa inbox channel."
        NewMessageNotification::dispatch($message);

        // 4. Magbalik ng response sa sender
        return response()->json([
            'status' => 'Message Sent Successfully!',
            'data' => $message
        ]);
    }
}