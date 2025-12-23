<?php

namespace Ashez1313\TildaIntegration\Application\Exception;

final class ModuleDisabledException extends ApplicationException
{
    public function __construct()
    {
        parent::__construct('Module is disabled');
    }

    public function getStatusCode(): int
    {
        return 409;
    }
}
