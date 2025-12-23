<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Logger;

use Ashez1313\TildaIntegration\Infrastructure\Logger\DTO\LogRecord;
use Ashez1313\TildaIntegration\Infrastructure\Logger\Handler\LogHandlerInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;

/**
 * PSR-3 compatible composite logger
 */
final class Logger implements LoggerInterface
{
    /** @param LogHandlerInterface[] $handlers */
    public function __construct(
        private readonly array $handlers
    ) {}

    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $record = new LogRecord(
            level: (string)$level,
            message: $message,
            context: $context,
            createdAt: new \DateTimeImmutable()
        );

        foreach ($this->handlers as $handler) {
            $handler->handle($record);
        }
    }

    public function emergency(string|\Stringable $message, array $context = []): void
    {
        $this->log(LogLevel::EMERGENCY, $message, $context);
    }

    public function alert(string|\Stringable $message, array $context = []): void
    {
        $this->log(LogLevel::ALERT, $message, $context);
    }

    public function critical(string|\Stringable $message, array $context = []): void
    {
        $this->log(LogLevel::CRITICAL, $message, $context);
    }

    public function error(string|\Stringable $message, array $context = []): void
    {
        $this->log(LogLevel::ERROR, $message, $context);
    }

    public function warning(string|\Stringable $message, array $context = []): void
    {
        $this->log(LogLevel::WARNING, $message, $context);
    }

    public function notice(string|\Stringable $message, array $context = []): void
    {
        $this->log(LogLevel::NOTICE, $message, $context);
    }

    public function info(string|\Stringable $message, array $context = []): void
    {
        $this->log(LogLevel::INFO, $message, $context);
    }

    public function debug(string|\Stringable $message, array $context = []): void
    {
        $this->log(LogLevel::DEBUG, $message, $context);
    }
}
