<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Http\Exception;
abstract class HttpException extends \RuntimeException
{
    abstract public function getStatusCode(): int;
}
