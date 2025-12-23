<?php

namespace Ashez1313\TildaIntegration\Application\Exception;

final class YandexTokenNotSetException extends ApplicationException
{
    public function __construct()
    {
        parent::__construct('Yandex OAuth token not set!');
    }

    public function getStatusCode(): int
    {
        return 400;
    }
}
