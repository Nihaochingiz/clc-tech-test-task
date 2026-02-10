<?php

namespace app\controllers;

use Yii;
use app\models\Message;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;

/**
 * MessageController implements the CRUD actions for Message model.
 */
class MessageController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Message models.
     * @return mixed
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Message::find(),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Message model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Message model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Message();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Отправка в Telegram
            $telegramResult = $this->sendToTelegram($model->text);
            
            if ($telegramResult === true) {
                Yii::$app->session->setFlash('success', '✅ Сообщение успешно создано и отправлено в Telegram!');
            } elseif ($telegramResult === false) {
                Yii::$app->session->setFlash('warning', '✅ Сообщение создано, но не удалось отправить в Telegram');
            } else {
                Yii::$app->session->setFlash('info', '✅ Сообщение создано (Telegram не настроен)');
            }
            
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }
    
    /**
     * Тестовая страница для проверки Telegram
     */
public function actionTestTelegram()
{
    $result = [];
    
    // Проверка конфигурации через $_ENV
    $result['env_token'] = $_ENV['TELEGRAM_BOT_TOKEN'] ? substr($_ENV['TELEGRAM_BOT_TOKEN'], 0, 15) . '...' : '❌ Не настроен';
    $result['env_chat_id'] = $_ENV['TELEGRAM_CHAT_ID'] ?? '❌ Не настроен';
    
    // Проверка существования компонента
    $result['component_exists'] = Yii::$app->has('telegram') ? '✅ Да' : '❌ Нет';
    
    // Прямая проверка через API
    $token = $_ENV['TELEGRAM_BOT_TOKEN'] ?? null;
    if ($token) {
        $url = "https://api.telegram.org/bot{$token}/getMe";
        try {
            $response = @file_get_contents($url);
            if ($response) {
                $data = json_decode($response, true);
                if ($data['ok']) {
                    $result['direct_api'] = '✅ API доступен, бот: @' . $data['result']['username'];
                } else {
                    $result['direct_api'] = '❌ API ошибка: ' . ($data['description'] ?? 'Unknown');
                }
            } else {
                $result['direct_api'] = '❌ Не удалось подключиться к API';
            }
        } catch (\Exception $e) {
            $result['direct_api'] = '❌ Ошибка: ' . $e->getMessage();
        }
    }
    
    // Тест отправки через компонент
    if (Yii::$app->has('telegram')) {
        $testMessage = 'Тестовое сообщение от CLC Tech Task ' . date('Y-m-d H:i:s');
        $sendResult = Yii::$app->telegram->sendMessage($testMessage);
        $result['component_test'] = $sendResult ? '✅ Сообщение отправлено' : '❌ Ошибка отправки';
        $result['test_message'] = $testMessage;
    }
    
    return $this->render('telegram-test', ['result' => $result]);
}
    
    /**
     * Быстрый тест отправки
     */
    public function actionQuickTest()
    {
        $message = 'Быстрый тест ' . date('H:i:s');
        $result = $this->sendToTelegram($message);
        
        if ($result === true) {
            echo "✅ Сообщение отправлено: '{$message}'";
        } elseif ($result === false) {
            echo "❌ Ошибка отправки";
        } else {
            echo "⚠️ Компонент Telegram не доступен";
        }
    }

    /**
     * Отправка сообщения в Telegram
     * @param string $messageText
     * @return bool|null true=успех, false=ошибка, null=не настроен
     */
    private function sendToTelegram($messageText)
    {
        // Логируем попытку отправки
        Yii::info("Попытка отправки в Telegram: " . substr($messageText, 0, 100), 'telegram');
        
        if (!Yii::$app->has('telegram')) {
            Yii::warning('Компонент Telegram не настроен', 'telegram');
            return null;
        }
        
        try {
            $result = Yii::$app->telegram->sendMessage($messageText);
            Yii::info('Результат отправки: ' . ($result ? 'успех' : 'ошибка'), 'telegram');
            return $result;
        } catch (\Exception $e) {
            Yii::error('Ошибка отправки в Telegram: ' . $e->getMessage(), 'telegram');
            return false;
        }
    }

    /**
     * Finds the Message model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Message the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Message::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрошенное сообщение не найдено.');
    }
    /**
 * Проверка переменных окружения
 */
public function actionCheckEnv()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
    Yii::$app->response->headers->add('Content-Type', 'text/plain');
    
    echo "=== ПРОВЕРКА ПЕРЕМЕННЫХ ОКРУЖЕНИЯ ===\n\n";
    
    echo "1. Через \$_ENV:\n";
    echo "   TELEGRAM_BOT_TOKEN: " . ($_ENV['TELEGRAM_BOT_TOKEN'] ? substr($_ENV['TELEGRAM_BOT_TOKEN'], 0, 15) . '...' : 'НЕТ') . "\n";
    echo "   TELEGRAM_CHAT_ID: " . ($_ENV['TELEGRAM_CHAT_ID'] ?? 'НЕТ') . "\n\n";
    
    echo "2. Через getenv():\n";
    echo "   TELEGRAM_BOT_TOKEN: " . (getenv('TELEGRAM_BOT_TOKEN') ? 'ЕСТЬ' : 'НЕТ') . "\n";
    echo "   TELEGRAM_CHAT_ID: " . (getenv('TELEGRAM_CHAT_ID') ? 'ЕСТЬ' : 'НЕТ') . "\n\n";
    
    echo "3. Проверка компонента Telegram:\n";
    if (Yii::$app->has('telegram')) {
        echo "   Компонент существует\n";
        
        // Тест отправки
        echo "   Тест отправки...\n";
        $result = Yii::$app->telegram->sendMessage('Тест из check-env ' . date('H:i:s'));
        echo "   Результат: " . ($result ? '✅ УСПЕХ' : '❌ ОШИБКА') . "\n";
    } else {
        echo "   ❌ Компонент не существует\n";
    }
    
    return '';
}
}

