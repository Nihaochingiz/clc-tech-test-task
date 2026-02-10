
# CLC Tech Test Task

## Техническое задание
Проект реализован на основе Yii2 фреймворка в соответствии с требованиями:
1. Создание проекта Yii2 с репозиторием clc-tech-test-task
2. Модель "сообщение" с полями: id, text
3. Миграция для создания таблицы сообщений в PostgreSQL
4. Контроллер с действиями создания и просмотра сообщений
5. Интеграция с Telegram через библиотеку longman/telegram-bot
6. Автоматическая отправка сообщений в Telegram при создании
7. Развертывание базы данных в Docker контейнере

## Установка и настройка

### Требования
- PHP 7.4+
- Composer
- Docker и Docker Compose
- Git

### Шаг 1: Клонирование и установка зависимостей
```bash
git clone https://github.com/Nihaochingiz/clc-tech-test-task
cd clc-tech-test-task
composer install
composer require vlucas/phpdotenv longman/telegram-bot
```

### Шаг 2: Настройка окружения
Создайте файл `.env` в корне проекта:
```
YII_DEBUG=true
YII_ENV=dev

DB_DSN=pgsql:host=localhost;port=11235;dbname=clc_tech_db
DB_USERNAME=postgres
DB_PASSWORD=postgres

TELEGRAM_BOT_TOKEN=ваш_токен_бота
TELEGRAM_CHAT_ID=ваш_chat_id
```

### Шаг 3: Запуск базы данных в Docker
```bash
docker-compose up -d
```

### Шаг 4: Настройка Telegram бота
1. Создайте бота через @BotFather в Telegram
2. Получите токен бота
3. Получите ваш Chat ID через @userinfobot
4. Добавьте данные в `.env` файл

### Шаг 5: Применение миграций
```bash
./yii migrate/up
```

### Шаг 6: Запуск приложения
```bash
./yii serve
```

Приложение будет доступно по адресу: http://127.0.0.1:8080

## Использование

### Основные функции
1. **Создание сообщений** - форма для ввода текста
2. **Просмотр сообщений** - список всех сообщений
3. **Отправка в Telegram** - автоматическая отправка при создании

### Маршруты
- Главная: `/`
- Список сообщений: `/message`
- Создание сообщения: `/message/create`
- Тест Telegram: `/message/test-telegram`

## Структура проекта
- `migrations/` - миграции базы данных
- `components/TelegramComponent.php` - компонент для работы с Telegram
- `controllers/MessageController.php` - контроллер сообщений
- `models/Message.php` - модель сообщения
- `docker-compose.yml` - конфигурация Docker

## Команды для работы
```bash
# Миграции
./yii migrate/up
./yii migrate/create имя_миграции

# Очистка кэша
./yii cache/flush-all

# Запуск сервера
./yii serve
```

## Особенности реализации
1. **PostgreSQL на порту 11235** - используется нестандартный порт
2. **Конфигурация через .env** - все настройки вынесены в переменные окружения
3. **Docker контейнеризация** - база данных запускается в Docker
4. **Интеграция с Telegram** - отправка сообщений через Telegram Bot API

## Решение проблем

### Переменные окружения не загружаются
Проблема: Yii2 не загружает `.env` файл по умолчанию.
Решение: Добавьте в `web/index.php`:
```php
require __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
```

### Не отправляются сообщения в Telegram
1. Проверьте правильность токена и Chat ID в `.env`
2. Убедитесь, что бот активен
3. Проверьте логи: `tail -f runtime/logs/app.log`

### Проблемы с подключением к БД
1. Проверьте запущен ли Docker контейнер: `docker ps`
2. Убедитесь, что PostgreSQL слушает порт 11235
3. Проверьте настройки в `.env` файле

## Технические детали

### База данных
- PostgreSQL 15 в Docker контейнере
- Порт: 11235
- Название БД: clc_tech_db
- Таблица: message (id, text, created_at)

### Интеграция с Telegram
- Используется библиотека longman/telegram-bot
- Отправка через Telegram Bot API
- Обработка ошибок и логирование

### Безопасность
- Конфиденциальные данные в `.env`
- `.env` добавлен в `.gitignore`
- Валидация входных данных

## Дополнительная информация
Проект соответствует всем требованиям технического задания. Реализованы обязательные функции и дополнительные улучшения: Docker контейнеризация, работа с .env файлами, обработка ошибок, детальное логирование.

Для запуска достаточно выполнить команды из раздела "Установка и настройка". Все зависимости устанавливаются через Composer, база данных запускается через Docker Compose.