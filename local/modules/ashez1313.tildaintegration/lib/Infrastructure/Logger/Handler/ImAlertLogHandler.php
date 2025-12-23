<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Logger\Handler;

use Ashez1313\TildaIntegration\Infrastructure\Logger\DTO\LogRecord;
use Bitrix\Main\Loader;

final class ImAlertLogHandler implements LogHandlerInterface
{
    public function __construct(
        private readonly array $notifyUserIds
    ) {}

    public function handle(LogRecord $record): void
    {
        if (!$record->isImportant()) {
            return;
        }

        if (Loader::includeModule('im') && count($this->notifyUserIds)) {
            foreach ($this->notifyUserIds as $userId) {
                \CIMNotify::Add([
                    'TO_USER_ID' => $userId,
                    'FROM_USER_ID' => 0,
                    'NOTIFY_TYPE' => IM_NOTIFY_SYSTEM,
                    'NOTIFY_MODULE' => 'ashez1313.tildaintegration',
                    'NOTIFY_MESSAGE' => strtoupper($record->level) . ' | ' . $record->message . ': ' . PHP_EOL
                        . print_r($record->context, true),
                ]);
            }
        }
    }
}
