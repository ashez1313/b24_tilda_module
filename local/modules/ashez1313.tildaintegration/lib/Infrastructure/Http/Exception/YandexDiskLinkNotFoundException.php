<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Http\Exception;

final class YandexDiskLinkNotFoundException extends HttpException
{
    public function getStatusCode(): int
    {
        return 404;
    }
}
