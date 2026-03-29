<?php
namespace NotificationPublisher\Entity;

class Message
{
    public string $order_id;
    public string $user_id;
    public string $content;
    public string $timestamp;

    public static function fromArray(array $data): self
    {
        $required = ['order_id', 'user_id', 'content', 'timestamp'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || !is_string($data[$field])) {
                throw new \InvalidArgumentException("Field {$field} is required and must be a string");
            }
        }

        $msg = new self();
        $msg->order_id = $data['order_id'];
        $msg->user_id = $data['user_id'];
        $msg->content = $data['content'];
        $msg->timestamp = $data['timestamp'];
        return $msg;
    }

    public function toArray(): array
    {
        return [
            'order_id' => $this->order_id,
            'user_id' => $this->user_id,
            'content' => $this->content,
            'timestamp' => $this->timestamp,
        ];
    }
}