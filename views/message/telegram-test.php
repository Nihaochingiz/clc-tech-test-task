<?php
use yii\helpers\Html;
?>
<h1>Тест интеграции Telegram</h1>

<div class="panel panel-default">
    <div class="panel-heading">
        <h3 class="panel-title">Результаты проверки</h3>
    </div>
    <div class="panel-body">
        <table class="table table-bordered">
            <tr>
                <th width="30%">Проверка</th>
                <th>Результат</th>
            </tr>
            <?php foreach ($result as $key => $value): ?>
            <tr>
                <th><?= ucfirst(str_replace('_', ' ', $key)) ?></th>
                <td>
                    <?php if (strpos($value, '✅') !== false || strpos($value, '❌') !== false || strpos($value, '⚠️') !== false): ?>
                        <?= $value ?>
                    <?php elseif (is_array($value)): ?>
                        <pre><?= print_r($value, true) ?></pre>
                    <?php else: ?>
                        <?= Html::encode($value) ?>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<div class="well">
    <h4>Инструкция по проверке:</h4>
    <ol>
        <li><strong>Проверьте токен:</strong> 
            <a href="https://api.telegram.org/bot<?= getenv('TELEGRAM_BOT_TOKEN') ?>/getMe" target="_blank">
                https://api.telegram.org/bot<?= substr(getenv('TELEGRAM_BOT_TOKEN'), 0, 10) ?>.../getMe
            </a>
        </li>
        <li><strong>Проверьте Chat ID:</strong>
            <a href="https://api.telegram.org/bot<?= getenv('TELEGRAM_BOT_TOKEN') ?>/getUpdates" target="_blank">
                https://api.telegram.org/bot<?= substr(getenv('TELEGRAM_BOT_TOKEN'), 0, 10) ?>.../getUpdates
            </a>
            - если результат пустой, напишите боту сообщение
        </li>
        <li><strong>Отправьте тест напрямую:</strong>
            <a href="https://api.telegram.org/bot<?= getenv('TELEGRAM_BOT_TOKEN') ?>/sendMessage?chat_id=<?= getenv('TELEGRAM_CHAT_ID') ?>&text=Тест+напрямую" target="_blank">
                Отправить тестовое сообщение
            </a>
        </li>
    </ol>
</div>

<p>
    <?= Html::a('Быстрый тест отправки', ['quick-test'], ['class' => 'btn btn-info', 'target' => '_blank']) ?>
    <?= Html::a('Создать сообщение', ['create'], ['class' => 'btn btn-success']) ?>
    <?= Html::a('Назад к списку', ['index'], ['class' => 'btn btn-default']) ?>
</p>