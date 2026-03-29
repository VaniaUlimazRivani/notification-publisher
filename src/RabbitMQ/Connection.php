<?php
namespace NotificationPublisher\RabbitMQ;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Exception\AMQPIOException;
use Exception;

class Connection
{
    private AMQPStreamConnection $connection;

    public function __construct(string $url)
    {
        $parsed = parse_url($url);
        if ($parsed === false) {
            throw new \InvalidArgumentException('Invalid RabbitMQ URL');
        }

        $host = $parsed['host'] ?? 'localhost';
        $port = isset($parsed['port']) ? (int)$parsed['port'] : 5672;
        $user = $parsed['user'] ?? 'guest';
        $pass = $parsed['pass'] ?? 'guest';
        
        // PERBAIKAN: Memastikan vhost menjadi '/' jika path kosong
        $path = isset($parsed['path']) ? ltrim($parsed['path'], '/') : '';
        $vhost = $path === '' ? '/' : $path;

        try {
            $this->connection = new AMQPStreamConnection($host, $port, $user, $pass, $vhost);
        } catch (AMQPIOException $e) {
            throw new \RuntimeException('Failed to connect to RabbitMQ (IO Exception): ' . $e->getMessage(), 0, $e);
        } catch (Exception $e) {
            // Menangkap error koneksi lain seperti AMQPConnectionClosedException
            throw new \RuntimeException('RabbitMQ Connection Error: ' . $e->getMessage(), 0, $e);
        }
    }

    public function getConnection(): AMQPStreamConnection
    {
        return $this->connection;
    }

    public function close(): void
    {
        // Memastikan koneksi benar-benar ada dan terbuka sebelum ditutup
        if (isset($this->connection) && $this->connection->isConnected()) {
            $this->connection->close();
        }
    }
}