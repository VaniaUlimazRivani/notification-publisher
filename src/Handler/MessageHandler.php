<?php
namespace NotificationPublisher\Handler;

use NotificationPublisher\UseCase\MessageUseCase;
use NotificationPublisher\Entity\Message;
use NotificationPublisher\Entity\Response;
use Psr\Http\Message\ResponseInterface as ResponseObj;
use Psr\Http\Message\ServerRequestInterface as Request;

class MessageHandler
{
    private MessageUseCase $useCase;

    public function __construct(MessageUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function publishMessage(Request $request, ResponseObj $response): ResponseObj
    {
        $payload = json_decode((string)$request->getBody(), true);
        if (!is_array($payload)) {
            $result = new Response(400, 'Invalid request');
            $response->getBody()->write(json_encode($result->toArray()));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        try {
            $message = Message::fromArray($payload);
            $this->useCase->publishMessage('notifications', $message);
        } catch (\InvalidArgumentException $ex) {
            $result = new Response(400, 'Invalid request: ' . $ex->getMessage());
            $response->getBody()->write(json_encode($result->toArray()));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        } catch (\Throwable $ex) {
            $result = new Response(500, 'Failed to publish message');
            $response->getBody()->write(json_encode($result->toArray()));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500);
        }

        $result = new Response(200, 'Message published successfully');
        $response->getBody()->write(json_encode($result->toArray()));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }
}