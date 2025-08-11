<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SetupTelegramWebhook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:setup {--info : Get current webhook info}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup or check Telegram webhook';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $botToken = config('services.telegram.bot_token');
        
        if (empty($botToken)) {
            $this->error('Bot token not found in configuration.');
            $this->line('Please set TELEGRAM_BOT_TOKEN in your .env file.');
            return 1;
        }
        
        if ($this->option('info')) {
            return $this->getWebhookInfo($botToken);
        }
        
        return $this->setWebhook($botToken);
    }
    
    /**
     * Set the webhook URL for the Telegram bot
     */
    protected function setWebhook($botToken)
    {
        $baseUrl = config('app.url');
        $webhookUrl = $baseUrl . '/api/telegram/webhook';
        
        $this->info("Setting webhook to: {$webhookUrl}");
        
        $response = Http::get("https://api.telegram.org/bot{$botToken}/setWebhook", [
            'url' => $webhookUrl,
        ]);
        
        if ($response->successful() && $response->json('ok', false)) {
            $this->info('Webhook set successfully!');
            $this->line('');
            $this->line('Now students can register with your bot using:');
            $this->line('/register <student_number>');
            return 0;
        } else {
            $this->error('Failed to set webhook: ' . $response->body());
            Log::error('Failed to set Telegram webhook', [
                'response' => $response->json()
            ]);
            return 1;
        }
    }
    
    /**
     * Get information about the current webhook
     */
    protected function getWebhookInfo($botToken)
    {
        $this->info('Fetching current webhook information...');
        
        $response = Http::get("https://api.telegram.org/bot{$botToken}/getWebhookInfo");
        
        if ($response->successful() && $response->json('ok', false)) {
            $result = $response->json('result', []);
            
            $this->line('');
            $this->line('Current Webhook Settings:');
            $this->line('---------------------');
            
            if (!empty($result['url'])) {
                $this->info('URL: ' . $result['url']);
                $this->info('Has Custom Certificate: ' . ($result['has_custom_certificate'] ? 'Yes' : 'No'));
                $this->info('Pending Update Count: ' . $result['pending_update_count']);
                
                if (isset($result['last_error_date'])) {
                    $errorDate = date('Y-m-d H:i:s', $result['last_error_date']);
                    $this->error('Last Error Date: ' . $errorDate);
                    $this->error('Last Error Message: ' . ($result['last_error_message'] ?? 'Unknown'));
                } else {
                    $this->info('No errors reported.');
                }
            } else {
                $this->warn('No webhook currently set!');
                $this->line('Run: php artisan telegram:setup to set the webhook.');
            }
            
            return 0;
        } else {
            $this->error('Failed to get webhook info: ' . $response->body());
            return 1;
        }
    }
}