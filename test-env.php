<?php
require __DIR__ . '/vendor/autoload.php';

// Проверка 1: Простое чтение .env
echo "=== Проверка .env файла ===\n";
echo "Файл .env существует: " . (file_exists('.env') ? 'ДА' : 'НЕТ') . "\n";

if (file_exists('.env')) {
    echo "Содержимое .env:\n";
    echo file_get_contents('.env') . "\n";
}

// Проверка 2: Через dotenv
echo "\n=== Проверка через dotenv ===\n";
try {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
    echo "✅ dotenv загружен\n";
} catch (Exception $e) {
    echo "❌ Ошибка dotenv: " . $e->getMessage() . "\n";
}

// Проверка 3: Получение переменных
echo "\n=== Значения переменных ===\n";
echo "TELEGRAM_BOT_TOKEN: " . (getenv('TELEGRAM_BOT_TOKEN') ? 'ЕСТЬ' : 'НЕТ') . "\n";
echo "TELEGRAM_CHAT_ID: " . (getenv('TELEGRAM_CHAT_ID') ? 'ЕСТЬ' : 'НЕТ') . "\n";

// Проверка 4: Через $_ENV
echo "\n=== Через \$_ENV ===\n";
echo "TELEGRAM_BOT_TOKEN: " . ($_ENV['TELEGRAM_BOT_TOKEN'] ?? 'НЕТ') . "\n";
echo "TELEGRAM_CHAT_ID: " . ($_ENV['TELEGRAM_CHAT_ID'] ?? 'НЕТ') . "\n";
