<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Logger\Handler;

use Ashez1313\TildaIntegration\Infrastructure\Logger\DTO\LogRecord;
use Bitrix\Main\Diag\Debug;

final class FileLogHandler implements LogHandlerInterface
{
    public function __construct(
        private readonly string $basePath
    ) {}

    public function handle(LogRecord $record): void
    {
        $title = "[" . $record->createdAt->format("Y-m-d H:i:s") . "] "
            . strtoupper($record->level) . ' | '
            . $record->message;

        Debug::writeToFile(
            $record->context,
            $title,
            $this->basePath . '/' . $record->createdAt->format("Y-m-d")  . '.log',
        );
    }
}
