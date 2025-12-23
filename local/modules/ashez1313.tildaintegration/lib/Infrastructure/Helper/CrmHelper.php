<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Helper;

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

final class CrmHelper
{
    public static function listSources(): array
    {
        $result = [];

        if (\Bitrix\Main\Loader::includeModule('crm')) {
            $arSourses = \Bitrix\Crm\StatusTable::getList([
                'filter' => [
                    '=ENTITY_ID' => 'SOURCE',
                ],
                'order' => [
                    'SORT' => 'ASC',
                ],
                'select' => [
                    'STATUS_ID',
                    'NAME',
                    'SORT',
                ],
            ])->fetchAll();

            foreach ($arSourses as $arSource) {
                $result[$arSource['STATUS_ID']] = $arSource['NAME'];
            }
        }

        return $result;
    }

    public static function listDealCategories(): array
    {
        if (\Bitrix\Main\Loader::includeModule('crm')) {
            return \Bitrix\Crm\Category\DealCategory::getSelectListItems();
        } else {
            return [];
        }
    }

    public static function listEntityTypes(): array
    {
        return [
            'LEAD' => Loc::getMessage('ASHEZ1313_TILDAINTEGRATION_CRM_ENTITY_LEAD_NAME'),
            'DEAL' => Loc::getMessage('ASHEZ1313_TILDAINTEGRATION_CRM_ENTITY_DEAL_NAME')
        ];
    }
}
