<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Http\Exception;

final class TildaFileNotAttachedException extends HttpException
{
    public function getStatusCode(): int
    {
        return 400;
    }
}
