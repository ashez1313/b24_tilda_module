<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Logger\DTO;

final class LogRecord
{
    public function __construct(
        public readonly string $level,
        public readonly string|\Stringable $message,
        public readonly array $context,
        public readonly \DateTimeImmutable $createdAt,
    ) {}

    public function isImportant(): bool
    {
        return in_array($this->level, ['error', 'critical', 'emergency'], true);
    }
}
