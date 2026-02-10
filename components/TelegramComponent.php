<?php

namespace app\components;

use Yii;
use yii\base\Component;

class TelegramComponent extends Component
{
    public function sendMessage($text)
    {
        // Используем $_ENV вместо getenv()
        $token = $_ENV['TELEGRAM_BOT_TOKEN'] ?? null;
        $chatId = $_ENV['TELEGRAM_CHAT_ID'] ?? null;
        
        Yii::info("Telegram: Используем \$_ENV", 'telegram');
        Yii::info("Токен: " . ($token ? substr($token, 0, 10) . '...' : 'нет'), 'telegram');
        Yii::info("Chat ID: " . ($chatId ?: 'нет'), 'telegram');
        
        if (empty($token)) {
            Yii::error('Токен Telegram не найден в $_ENV', 'telegram');
            return false;
        }
        
        if (empty($chatId)) {
            Yii::error('Chat ID Telegram не найден в $_ENV', 'telegram');
            return false;
        }
        
        $url = "https://api.telegram.org/bot{$token}/sendMessage";
        
        $data = [
            'chat_id' => $chatId,
            'text' => "📨 Сообщение из CLC Tech Task:\n\n" . $text,
            'parse_mode' => 'HTML',
        ];
        
        $options = [
            'http' => [
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data),
                'timeout' => 10,
            ],
        ];
        
        $context = stream_context_create($options);
        
        try {
            $result = file_get_contents($url, false, $context);
            
            if ($result === false) {
                $error = error_get_last();
                Yii::error('Ошибка HTTP запроса к Telegram: ' . ($error['message'] ?? 'unknown'), 'telegram');
                return false;
            }
            
            $response = json_decode($result, true);
            
            if ($response && $response['ok']) {
                Yii::info('✅ Сообщение отправлено в Telegram!', 'telegram');
                return true;
            } else {
                $error = $response['description'] ?? 'Unknown error';
                Yii::error("❌ Telegram API error: {$error}", 'telegram');
                return false;
            }
        } catch (\Exception $e) {
            Yii::error('❌ Exception при отправке в Telegram: ' . $e->getMessage(), 'telegram');
            return false;
        }
    }
}