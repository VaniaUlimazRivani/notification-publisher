<?php
namespace NotificationPublisher\Repository;

use NotificationPublisher\Entity\Message;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class RabbitMQRepository
{
    private AMQPStreamConnection $connection;
    private string $exchangeName;

    public function __construct(AMQPStreamConnection $connection, string $exchangeName)
    {
        $this->connection = $connection;
        $this->exchangeName = $exchangeName;
    }

    public function publishMessage(string $routingKey, Message $message): void
    {
        $channel = $this->connection->channel();

        $channel->exchange_declare($this->exchangeName, 'fanout', false, true, false);

        $body = json_encode($message->toArray(), JSON_UNESCAPED_UNICODE);
        $msg = new AMQPMessage($body, ['content_type' => 'application/json']);

        $channel->basic_publish($msg, $this->exchangeName, $routingKey);

        $channel->close();
    }
}