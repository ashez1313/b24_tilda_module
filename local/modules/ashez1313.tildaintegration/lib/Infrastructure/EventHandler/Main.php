<?php

namespace Ashez1313\TildaIntegration\Infrastructure\EventHandler;

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

final class Main
{
    public static function OnEventLogGetAuditTypes (): array
    {
        return [
            'TILDA_INTEGRATION_EVENT' => '[TILDA_INTEGRATION_EVENT] '
                . Loc::getMessage('ASHEZ1313_TILDAINTEGRATION_EVENT'),
        ];
    }
}
