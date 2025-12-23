<?php

namespace Ashez1313\TildaIntegration\Application\Exception;

abstract class ApplicationException extends \RuntimeException
{
    abstract public function getStatusCode(): int;
}
