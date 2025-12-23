<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Logger\Handler;

use Ashez1313\TildaIntegration\Infrastructure\Logger\DTO\LogRecord;

final class JournalLogHandler implements LogHandlerInterface
{
    public function __construct(
        private readonly string $moduleId
    ) {}

    public function handle(LogRecord $record): void
    {
        if (!$record->isImportant()) {
            return;
        }

        $message = is_scalar($record->message)
            ? (string)$record->message
            : print_r($record->message, true);

        \CEventLog::Log(
            strtoupper($record->level),
            'TILDA_INTEGRATION_EVENT',
            $this->moduleId,
            0,
            strtoupper($record->context['event']) . "\n\n" . $message,
        );
    }
}
