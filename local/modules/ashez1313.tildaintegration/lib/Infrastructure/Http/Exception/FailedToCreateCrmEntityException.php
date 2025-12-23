<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Http\Exception;

final class FailedToCreateCrmEntityException extends HttpException
{
    public function getStatusCode(): int
    {
        return 500;
    }
}
