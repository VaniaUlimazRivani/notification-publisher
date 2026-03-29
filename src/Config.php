<?php
namespace NotificationPublisher;

use Dotenv\Dotenv;

class Config
{
    public string $port;
    public string $rabbitmqUrl;
    public string $exchangeName;

    public static function load(string $basePath): Config
    {
        if (file_exists($basePath . '/.env')) {
            Dotenv::createImmutable($basePath)->load();
        }

        $config = new self();
        $config->port = getenv('PORT') ?: '8080';
        $config->rabbitmqUrl = getenv('RABBITMQ_URL') ?: 'amqp://guest:guest@localhost:5672/';
        $config->exchangeName = getenv('EXCHANGE_NAME') ?: 'notifications';
        return $config;
    }
}