<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Http\Exception;

final class MethodNotAllowedException extends HttpException
{
    public function getStatusCode(): int
    {
        return 405;
    }
}
