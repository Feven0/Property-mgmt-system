<?php

namespace App\Utils;

use Telegram\Bot\Api;
use Illuminate\Support\Facades\Log; // Import the Log facade

class TelegramNotification
{
    public static function notifyMaintainanceAssignation($chat_id)
    {
        try {
            $telegram = new Api(env('TELEGRAM_BOT_TOKEN')); // Use the token from the .env file
            
            // Prepare the message
            $message = <<<EOT
Dear Maintainer,

This is an automated notification from Building Managment system. There is a Maintainance Request Awaiting Your Response.

Regards,

EOT;

            // Send the message
            $telegram->sendMessage([
                'chat_id' => $chat_id,
                'text' => $message,
                'reply_markup' => json_encode([
                    'inline_keyboard' => [], // Adjust this if needed
                ]),
            ]);
        } catch (\Exception $e) {
            // Log the exception for debugging purposes
            Log::error('Telegram Notification Error: ' . $e->getMessage()); // Use Log facade
        }
    }

    public static function notifyTenantCompletion($chat_id)
    {
        try {
            $telegram = new Api(env('TELEGRAM_BOT_TOKEN')); // Use the token from the .env file
            
            // Prepare the message
            $message = <<<EOT
Dear Tenant,

your maintainance request is completed if the issue isn't still solved please contact the building adminstrator.

Regards,

EOT;

            // Send the message
            $telegram->sendMessage([
                'chat_id' => $chat_id,
                'text' => $message,
                'reply_markup' => json_encode([
                    'inline_keyboard' => [], // Adjust this if needed
                ]),
            ]);
        } catch (\Exception $e) {
            // Log the exception for debugging purposes
            Log::error('Telegram Notification Error: ' . $e->getMessage()); // Use Log facade
        }
    }
}