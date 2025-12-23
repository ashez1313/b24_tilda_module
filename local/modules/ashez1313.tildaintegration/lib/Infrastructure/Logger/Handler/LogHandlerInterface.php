<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Logger\Handler;

use Ashez1313\TildaIntegration\Infrastructure\Logger\DTO\LogRecord;

interface LogHandlerInterface
{
    public function handle(LogRecord $record): void;
}
