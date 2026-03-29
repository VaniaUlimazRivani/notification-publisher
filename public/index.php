<?php
require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;
use NotificationPublisher\Config;
use NotificationPublisher\RabbitMQ\Connection as RabbitMQConnection;
use NotificationPublisher\Repository\RabbitMQRepository;
use NotificationPublisher\UseCase\MessageUseCase;
use NotificationPublisher\Handler\MessageHandler;

$basePath = dirname(__DIR__);
$config = Config::load($basePath);

$app = AppFactory::create();
$app->addBodyParsingMiddleware();

$rabbitConn = new RabbitMQConnection($config->rabbitmqUrl);
$repo = new RabbitMQRepository($rabbitConn->getConnection(), $config->exchangeName);
$useCase = new MessageUseCase($repo);
$handler = new MessageHandler($useCase);

$app->post('/publish', function ($request, $response) use ($handler) {
    return $handler->publishMessage($request, $response);
});

$port = $config->port;
$app->run();