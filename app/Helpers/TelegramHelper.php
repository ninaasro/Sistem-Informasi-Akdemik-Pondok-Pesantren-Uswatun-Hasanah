<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramHelper 
{
    /**
     * Send a message via Telegram
     *
     * @param string $message The message to send
     * @param string|null $chatId The specific chat ID to send to (optional)
     * @param string|null $parseMode The parsing mode (Markdown, HTML, etc.)
     * @return bool Whether the message was sent successfully
     */
    public static function sendMessage($message, $chatId = null, $parseMode = null)
    {
        $botToken = config('services.telegram.bot_token');
        
        // Use provided chat ID or fall back to default
        $chatId = $chatId ?: config('services.telegram.chat_id');
        
        if (empty($botToken) || empty($chatId)) {
            Log::error('Telegram configuration missing', [
                'bot_token_exists' => !empty($botToken),
                'chat_id_exists' => !empty($chatId)
            ]);
            return false;
        }
        
        $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
        
        $params = [
            'chat_id' => $chatId,
            'text' => $message,
        ];
        
        // Add parse mode if provided
        if (!empty($parseMode)) {
            $params['parse_mode'] = $parseMode;
        }
        
        try {
            Log::info('Sending Telegram message', [
                'chat_id' => $chatId,
                'message_length' => strlen($message),
                'parse_mode' => $parseMode
            ]);
            
            $response = Http::post($url, $params);
            
            Log::info('Telegram API response', [
                'status' => $response->successful() ? 'success' : 'failed',
                'body' => $response->json()
            ]);
            
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to send Telegram message', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
}