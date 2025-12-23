<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Helper;

use Bitrix\Main\DI\ServiceLocator;

final class ContainerHelper
{
    public static function get(string $id): mixed
    {
        return ServiceLocator::getInstance()->get($id);
    }
}
