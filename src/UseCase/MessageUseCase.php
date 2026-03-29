<?php
namespace NotificationPublisher\UseCase;

use NotificationPublisher\Entity\Message;
use NotificationPublisher\Repository\RabbitMQRepository;

class MessageUseCase
{
    private RabbitMQRepository $repository;

    public function __construct(RabbitMQRepository $repository)
    {
        $this->repository = $repository;
    }

    public function publishMessage(string $routingKey, Message $message): void
    {
        $this->repository->publishMessage($routingKey, $message);
    }
}