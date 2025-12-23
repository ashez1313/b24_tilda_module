<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Http\Exception;

final class LocalFileNotFoundException extends HttpException
{
    public function getStatusCode(): int
    {
        return 404;
    }
}
