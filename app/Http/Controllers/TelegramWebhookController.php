<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\WaliSantri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Exception;

class TelegramWebhookController extends Controller
{
    // Chat ID default untuk notifikasi jika wali belum terdaftar
    private const DEFAULT_CHAT_ID = '1425224927';

    // 2. DAFTARKAN WEBHOOK KE TELEGRAM BOT
    public function registerWebhook()
    {
        try {
            $botToken = config('services.telegram.bot_token');
            
            if (!$botToken) {
                return response()->json([
                    'error' => 'Bot token tidak ditemukan. Pastikan TELEGRAM_BOT_TOKEN sudah diset di .env'
                ], 500);
            }
            
            $webhookUrl = config('app.url') . '/api/telegram/webhook';
            
            $response = Http::post("https://api.telegram.org/bot{$botToken}/setWebhook", [
                'url' => $webhookUrl
            ]);
            
            return response()->json([
                'success' => $response->successful(),
                'webhook_url' => $webhookUrl,
                'response' => $response->json()
            ]);
        } catch (Exception $e) {
            Log::error('Error registering webhook', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Gagal registrasi webhook: ' . $e->getMessage()], 500);
        }
    }

    // 3. HANDLE WEBHOOK DARI TELEGRAM
    public function handleWebhook(Request $request)
    {
        try {
            Log::info('Telegram webhook received', ['payload' => $request->all()]);
            
            $update = $request->all();
            
            // Validasi apakah ada data update
            if (empty($update)) {
                Log::warning('Empty webhook payload received');
                return response()->json(['status' => 'ok']);
            }
            
            // Handle pesan masuk
            if (isset($update['message'])) {
                $message = $update['message'];
                $chatId = $message['chat']['id'] ?? null;
                $text = trim($message['text'] ?? '');
                $firstName = $message['from']['first_name'] ?? '';
                $username = $message['from']['username'] ?? '';
                
                // Validasi chat ID
                if (!$chatId) {
                    Log::error('Chat ID tidak ditemukan dalam message');
                    return response()->json(['status' => 'ok']);
                }
                
                Log::info('Processing message', [
                    'chat_id' => $chatId,
                    'text' => $text,
                    'from' => $firstName
                ]);
                
                // Handle command /start
                if (strpos($text, '/start') === 0) {
                    return $this->handleStartCommand($message, $text);
                }
                
                // Handle command /daftar
                if (strpos($text, '/daftar') === 0) {
                    return $this->handleDaftarCommand($message, $text);
                }
                
                // Handle command /help
                if ($text === '/help') {
                    return $this->sendHelpMessage($chatId);
                }
                
                // Handle registrasi berdasarkan nomor HP (format yang lebih fleksibel)
                if (preg_match('/^(08|62|8)\d{8,15}$/', $text)) {
                    return $this->handlePhoneRegistration($message, $text);
                }
            }
            
            return response()->json(['status' => 'ok']);
            
        } catch (Exception $e) {
            Log::error('Error handling webhook', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'payload' => $request->all()
            ]);
            
            // Tetap return status ok agar Telegram tidak mengirim ulang
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 200);
        }
    }

    // 4. HANDLE COMMAND /start
    private function handleStartCommand($message, $text)
    {
        try {
            $chatId = $message['chat']['id'];
            $firstName = $message['from']['first_name'] ?? 'User';
            
            Log::info('Processing /start command', ['chat_id' => $chatId, 'first_name' => $firstName]);
            
            // Cek apakah sudah terdaftar
            $wali = WaliSantri::where('telegram_chat_id', $chatId)->first();
            
            if ($wali) {
                $santriList = $wali->santris ?? collect();
                $namaSantri = $santriList->pluck('nama_santri')->implode(', ');
                
                return $this->sendMessage($chatId, 
                    "✅ Anda sudah terdaftar!\n\n" .
                    "Nama Wali: *{$wali->nama_wali}*\n" .
                    "Santri: *{$namaSantri}*\n\n" .
                    "Anda akan menerima notifikasi absensi di sini."
                );
            }
            
            // Pesan selamat datang untuk user baru
            return $this->sendMessage($chatId,
                "🙏 Assalamu'alaikum *{$firstName}*!\n\n" .
                "Selamat datang di Bot Notifikasi Absensi Santri.\n\n" .
                "*Cara Mendaftar:*\n" .
                "1️⃣ Ketik `/daftar` diikuti nomor HP Anda\n" .
                "   Contoh: `/daftar 08123456789`\n\n" .
                "2️⃣ Atau langsung ketik nomor HP Anda\n" .
                "   Contoh: `08123456789`\n\n" .
                "Nomor HP harus sama dengan yang terdaftar di sekolah.\n\n" .
                "Ketik `/help` untuk bantuan lebih lanjut."
            );
        } catch (Exception $e) {
            Log::error('Error in handleStartCommand', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'ok']);
        }
    }

    // 5. HANDLE COMMAND /daftar - DIPERBAIKI
    private function handleDaftarCommand($message, $text)
    {
        try {
            $chatId = $message['chat']['id'];
            
            Log::info('Processing /daftar command', ['chat_id' => $chatId, 'text' => $text]);
            
            // Extract nomor HP dari command dengan regex yang lebih fleksibel
            if (preg_match('/^\/daftar\s+(\+?62\d{8,15}|08\d{8,15}|8\d{8,15})$/i', $text, $matches)) {
                $phoneNumber = $matches[1];
                Log::info('Phone number extracted from /daftar', ['phone' => $phoneNumber]);
                return $this->processPhoneRegistration($message, $phoneNumber);
            }
            
            Log::warning('Invalid /daftar format', ['text' => $text]);
            return $this->sendMessage($chatId,
                "❌ Format salah!\n\n" .
                "*Gunakan format:*\n" .
                "• `/daftar 08123456789`\n" .
                "• `/daftar 8123456789`\n" .
                "• `/daftar 628123456789`\n" .
                "• `/daftar +628123456789`\n\n" .
                "Atau langsung ketik nomor HP tanpa command `/daftar`"
            );
        } catch (Exception $e) {
            Log::error('Error in handleDaftarCommand', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'ok']);
        }
    }

    // 6. HANDLE REGISTRASI NOMOR HP - DIPERBAIKI
    private function handlePhoneRegistration($message, $phoneNumber)
    {
        try {
            Log::info('Processing phone registration', ['phone' => $phoneNumber]);
            return $this->processPhoneRegistration($message, $phoneNumber);
        } catch (Exception $e) {
            Log::error('Error in handlePhoneRegistration', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'ok']);
        }
    }

    // 7. PROSES REGISTRASI BERDASARKAN NOMOR HP - DIPERBAIKI
    private function processPhoneRegistration($message, $phoneNumber)
    {
        try {
            $chatId = $message['chat']['id'];
            $firstName = $message['from']['first_name'] ?? '';
            $username = $message['from']['username'] ?? '';

            Log::info('Starting registration process', [
                'chat_id' => $chatId,
                'phone' => $phoneNumber,
                'first_name' => $firstName,
                'username' => $username
            ]);

            // Bersihkan nomor HP
            $cleanPhone = $this->cleanPhoneNumber($phoneNumber);
            
            Log::info('Phone number cleaned', ['original' => $phoneNumber, 'cleaned' => $cleanPhone]);
            
            // Cari wali berdasarkan nomor HP dengan berbagai format
            $wali = WaliSantri::where(function($query) use ($phoneNumber, $cleanPhone) {
                // Cari dengan format asli
                $query->where('no_hp', $phoneNumber)
                      // Cari dengan format yang sudah dibersihkan
                      ->orWhere('no_hp', $cleanPhone)
                      // Cari dengan format 0 + cleaned
                      ->orWhere('no_hp', '0' . $cleanPhone)
                      // Cari dengan format +62 + cleaned
                      ->orWhere('no_hp', '+62' . $cleanPhone)
                      // Cari dengan format 62 + cleaned
                      ->orWhere('no_hp', '62' . $cleanPhone)
                      // Cari dengan membersihkan data di database
                      ->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(no_hp, '+62', ''), '62', ''), '0', ''), ' ', '') = ?", [$cleanPhone]);
            })->first();

            Log::info('Database search result', ['wali_found' => $wali ? true : false]);
            
            if ($wali) {
                Log::info('Wali found', [
                    'wali_id' => $wali->id,
                    'nama_wali' => $wali->nama_wali,
                    'existing_chat_id' => $wali->telegram_chat_id
                ]);
            }

            if (!$wali) {
                Log::warning('Wali not found in database', ['phone' => $phoneNumber, 'cleaned' => $cleanPhone]);
                return $this->sendMessage($chatId, 
                    "❌ *Nomor HP tidak ditemukan!*\n\n" .
                    "Nomor HP `{$phoneNumber}` tidak ditemukan dalam database.\n\n" .
                    "Pastikan nomor HP yang Anda masukkan sama dengan yang terdaftar di sekolah.\n\n" .
                    "*Format yang bisa digunakan:*\n" .
                    "• `08123456789`\n" .
                    "• `8123456789`\n" .
                    "• `628123456789`\n" .
                    "• `+628123456789`\n\n" .
                    "Jika masih bermasalah, hubungi admin sekolah."
                );
            }

            // Cek apakah wali sudah terdaftar di Telegram lain
            if ($wali->telegram_chat_id && $wali->telegram_chat_id != $chatId) {
                Log::warning('Wali already registered with different chat_id', [
                    'existing_chat_id' => $wali->telegram_chat_id,
                    'new_chat_id' => $chatId
                ]);
                return $this->sendMessage($chatId,
                    "⚠️ *Nomor HP sudah terdaftar!*\n\n" .
                    "Nomor HP ini sudah terdaftar dengan akun Telegram lain.\n\n" .
                    "Jika ini adalah akun Anda yang baru, hubungi admin untuk memindahkan registrasi."
                );
            }

            // Update data wali dengan informasi Telegram
            $updateData = [
                'telegram_chat_id' => $chatId,
                'telegram_username' => $username,
                'telegram_first_name' => $firstName,
                'telegram_verified' => true,
                'telegram_registered_at' => now()
            ];
            
            Log::info('Updating wali data', ['update_data' => $updateData]);
            
            $updated = $wali->update($updateData);
            
            Log::info('Wali update result', ['success' => $updated]);

            // Verifikasi update berhasil
            $wali->refresh();
            Log::info('Wali data after update', [
                'chat_id' => $wali->telegram_chat_id,
                'verified' => $wali->telegram_verified
            ]);

            // Ambil data santri dengan pengecekan null
            $santriList = $wali->santris ?? collect();
            $namaSantri = $santriList->pluck('nama_santri')->implode(', ') ?: 'Tidak ada';

            // Log registrasi berhasil
            Log::info('Wali berhasil registrasi Telegram', [
                'wali_id' => $wali->id,
                'nama_wali' => $wali->nama_wali,
                'chat_id' => $chatId,
                'phone' => $phoneNumber,
                'username' => $username
            ]);

            // Kirim pesan konfirmasi
            return $this->sendMessage($chatId,
                "✅ *Registrasi Berhasil!*\n\n" .
                "Nama Wali: *{$wali->nama_wali}*\n" .
                "Santri: *{$namaSantri}*\n" .
                "Chat ID: `{$chatId}`\n\n" .
                "🔔 Anda akan menerima notifikasi absensi dan informasi penting lainnya di sini.\n\n" .
                "Terima kasih telah mendaftar! 🙏"
            );
        } catch (Exception $e) {
            Log::error('Error in processPhoneRegistration', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'chat_id' => $chatId ?? null,
                'phone' => $phoneNumber ?? null
            ]);
            
            // Kirim pesan error ke user
            if (isset($chatId)) {
                $this->sendMessage($chatId, 
                    "❌ *Terjadi kesalahan sistem*\n\n" .
                    "Mohon coba lagi dalam beberapa saat atau hubungi admin.\n\n" .
                    "Error: " . $e->getMessage()
                );
            }
            
            return response()->json(['status' => 'ok']);
        }
    }

    // 8. KIRIM PESAN BANTUAN
    private function sendHelpMessage($chatId)
    {
        try {
            return $this->sendMessage($chatId,
                "📋 *Bantuan Bot Absensi Santri*\n\n" .
                "*Command yang tersedia:*\n" .
                "• `/start` - Memulai bot\n" .
                "• `/daftar [nomor_hp]` - Daftar dengan nomor HP\n" .
                "• `/help` - Tampilkan bantuan ini\n\n" .
                "*Cara Mendaftar:*\n" .
                "1. Ketik `/daftar 08123456789`\n" .
                "2. Atau langsung ketik `08123456789`\n\n" .
                "*Format nomor HP yang didukung:*\n" .
                "• `08123456789`\n" .
                "• `8123456789`\n" .
                "• `628123456789`\n" .
                "• `+628123456789`\n\n" .
                "*Catatan:*\n" .
                "• Nomor HP harus sama dengan yang terdaftar di sekolah\n" .
                "• Setelah terdaftar, Anda akan menerima notifikasi absensi\n\n" .
                "Jika mengalami masalah, hubungi admin sekolah."
            );
        } catch (Exception $e) {
            Log::error('Error in sendHelpMessage', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'ok']);
        }
    }

    // 9. FUNGSI UTILITAS
    private function cleanPhoneNumber($phone)
    {
        try {
            // Hapus karakter non-digit dan spasi
            $cleaned = preg_replace('/\D/', '', $phone);
            
            Log::info('Cleaning phone number', ['original' => $phone, 'digits_only' => $cleaned]);
            
            // Jika dimulai dengan 62, hapus
            if (substr($cleaned, 0, 2) === '62') {
                $cleaned = substr($cleaned, 2);
                Log::info('Removed 62 prefix', ['result' => $cleaned]);
            }
            
            // Jika dimulai dengan 0, hapus
            if (substr($cleaned, 0, 1) === '0') {
                $cleaned = substr($cleaned, 1);
                Log::info('Removed 0 prefix', ['result' => $cleaned]);
            }
            
            Log::info('Final cleaned phone', ['result' => $cleaned]);
            return $cleaned;
        } catch (Exception $e) {
            Log::error('Error cleaning phone number', ['error' => $e->getMessage(), 'phone' => $phone]);
            return $phone;
        }
    }

    private function sendMessage($chatId, $text, $parseMode = 'Markdown')
    {
        try {
            $botToken = config('services.telegram.bot_token');
            
            if (!$botToken) {
                Log::error('Bot token tidak ditemukan');
                return response()->json(['status' => 'error', 'message' => 'Bot token tidak ditemukan'], 200);
            }
            
            $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
            
            Log::info('Sending Telegram message', [
                'chat_id' => $chatId,
                'message_length' => strlen($text)
            ]);
            
            $response = Http::timeout(30)->post($url, [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => $parseMode
            ]);
            
            Log::info('Telegram message sent', [
                'chat_id' => $chatId,
                'success' => $response->successful(),
                'status_code' => $response->status(),
                'response' => $response->json()
            ]);
            
            return response()->json(['status' => 'ok']);
        } catch (Exception $e) {
            Log::error('Error sending message', [
                'error' => $e->getMessage(),
                'chat_id' => $chatId
            ]);
            return response()->json(['status' => 'ok']);
        }
    }

    // ... (sisanya sama seperti kode asli)
    
    // 10. FUNGSI UNTUK MENDAPATKAN INFO CHAT ID (DEBUGGING)
    public function getChatId($phoneNumber)
    {
        $cleanPhone = $this->cleanPhoneNumber($phoneNumber);
        
        $wali = WaliSantri::where(function($query) use ($phoneNumber, $cleanPhone) {
            $query->where('no_hp', $phoneNumber)
                  ->orWhere('no_hp', $cleanPhone)
                  ->orWhere('no_hp', '0' . $cleanPhone)
                  ->orWhere('no_hp', '+62' . $cleanPhone);
        })->first();

        if ($wali && $wali->telegram_chat_id) {
            return response()->json([
                'success' => true,
                'data' => [
                    'nama_wali' => $wali->nama_wali,
                    'chat_id' => $wali->telegram_chat_id,
                    'username' => $wali->telegram_username,
                    'verified' => $wali->telegram_verified
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Wali tidak ditemukan atau belum registrasi Telegram'
        ]);
    }

    // 11. KIRIM NOTIFIKASI ABSENSI (FUNGSI BARU)
    public function sendAbsenceNotification($santriId, $absensiData)
    {
        // Cari data santri dan wali
        $santri = Santri::with('waliSantri')->find($santriId);
        
        if (!$santri) {
            Log::error('Santri tidak ditemukan', ['santri_id' => $santriId]);
            return false;
        }

        $wali = $santri->waliSantri;
        
        // Tentukan chat ID yang akan digunakan
        $chatId = $this->determineChatId($wali);
        
        // Buat pesan notifikasi
        $message = $this->formatAbsenceMessage($santri, $absensiData, $wali);
        
        // Kirim pesan
        $this->sendMessage($chatId, $message);
        
        Log::info('Notifikasi absensi dikirim', [
            'santri_id' => $santriId,
            'chat_id' => $chatId,
            'is_default_chat' => $chatId === self::DEFAULT_CHAT_ID
        ]);
        
        return true;
    }

    // 12. TENTUKAN CHAT ID YANG AKAN DIGUNAKAN
    private function determineChatId($wali)
    {
        // Jika wali sudah terdaftar dan memiliki chat_id, gunakan chat_id wali
        if ($wali && $wali->telegram_chat_id && $wali->telegram_verified) {
            return $wali->telegram_chat_id;
        }
        
        // Jika belum terdaftar, gunakan chat ID default
        return self::DEFAULT_CHAT_ID;
    }

    // 13. FORMAT PESAN ABSENSI
    private function formatAbsenceMessage($santri, $absensiData, $wali = null)
    {
        $tanggal = $absensiData['tanggal'] ?? date('Y-m-d');
        $status = $absensiData['status'] ?? 'Tidak Diketahui';
        $waktu = $absensiData['waktu'] ?? date('H:i:s');
        $keterangan = $absensiData['keterangan'] ?? '';

        $statusEmoji = $this->getStatusEmoji($status);
        
        // Jika menggunakan chat ID default (wali belum terdaftar)
        if (!$wali || !$wali->telegram_chat_id) {
            $message = "🔔 *NOTIFIKASI ABSENSI SANTRI*\n\n";
            $message .= "📋 *Data Santri:*\n";
            $message .= "Nama: *{$santri->nama_santri}*\n";
            $message .= "Kelas: *{$santri->kelas}*\n";
            
            if ($wali) {
                $message .= "Wali: *{$wali->nama_wali}*\n";
                $message .= "No HP: *{$wali->no_hp}*\n";
            }
            
            $message .= "\n📅 *Detail Absensi:*\n";
            $message .= "Tanggal: *{$tanggal}*\n";
            $message .= "Waktu: *{$waktu}*\n";
            $message .= "Status: {$statusEmoji} *{$status}*\n";
            
            if ($keterangan) {
                $message .= "Keterangan: *{$keterangan}*\n";
            }
            
            $message .= "\n⚠️ *Info:* Wali santri belum mendaftar ke bot Telegram.\n";
            $message .= "Silakan hubungi wali untuk mendaftar dengan mengirim nomor HP ke bot.";
        } else {
            // Jika menggunakan chat ID wali yang sudah terdaftar
            $message = "🔔 *NOTIFIKASI ABSENSI*\n\n";
            $message .= "Assalamu'alaikum, *{$wali->nama_wali}*\n\n";
            $message .= "📋 *Absensi Santri:*\n";
            $message .= "Nama: *{$santri->nama_santri}*\n";
            $message .= "Kelas: *{$santri->kelas}*\n";
            $message .= "Tanggal: *{$tanggal}*\n";
            $message .= "Waktu: *{$waktu}*\n";
            $message .= "Status: {$statusEmoji} *{$status}*\n";
            
            if ($keterangan) {
                $message .= "Keterangan: *{$keterangan}*\n";
            }
            
            $message .= "\nTerima kasih atas perhatiannya. 🙏";
        }
        
        return $message;
    }

    // 14. DAPATKAN EMOJI STATUS
    private function getStatusEmoji($status)
    {
        $emojiMap = [
            'Hadir' => '✅',
            'Tidak Hadir' => '❌',
            'Sakit' => '🤒',
            'Izin' => '📝',
            'Terlambat' => '⏰',
            'Alpha' => '🚫'
        ];
        
        return $emojiMap[$status] ?? '❓';
    }

    // 15. KIRIM NOTIFIKASI MASS/BROADCAST
    public function sendBroadcastMessage($message, $includeUnregistered = true)
    {
        $successCount = 0;
        $failCount = 0;
        
        // Kirim ke semua wali yang sudah terdaftar
        $registeredWalis = WaliSantri::whereNotNull('telegram_chat_id')
                                   ->where('telegram_verified', true)
                                   ->get();
        
        foreach ($registeredWalis as $wali) {
            try {
                $this->sendMessage($wali->telegram_chat_id, $message);
                $successCount++;
            } catch (\Exception $e) {
                $failCount++;
                Log::error('Gagal mengirim broadcast ke wali', [
                    'wali_id' => $wali->id,
                    'chat_id' => $wali->telegram_chat_id,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        // Jika diminta, juga kirim ke chat ID default untuk wali yang belum terdaftar
        if ($includeUnregistered) {
            $unregisteredCount = WaliSantri::whereNull('telegram_chat_id')
                                          ->orWhere('telegram_verified', false)
                                          ->count();
            
            if ($unregisteredCount > 0) {
                $defaultMessage = "📢 *BROADCAST MESSAGE*\n\n";
                $defaultMessage .= $message;
                $defaultMessage .= "\n\n⚠️ *Info:* Pesan ini juga ditujukan untuk {$unregisteredCount} wali santri yang belum mendaftar ke bot Telegram.";
                
                try {
                    $this->sendMessage(self::DEFAULT_CHAT_ID, $defaultMessage);
                    $successCount++;
                } catch (\Exception $e) {
                    $failCount++;
                    Log::error('Gagal mengirim broadcast ke default chat', [
                        'default_chat_id' => self::DEFAULT_CHAT_ID,
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }
        
        Log::info('Broadcast selesai', [
            'success_count' => $successCount,
            'fail_count' => $failCount,
            'registered_walis' => $registeredWalis->count(),
            'include_unregistered' => $includeUnregistered
        ]);
        
        return [
            'success_count' => $successCount,
            'fail_count' => $failCount,
            'total_registered' => $registeredWalis->count()
        ];
    }
}