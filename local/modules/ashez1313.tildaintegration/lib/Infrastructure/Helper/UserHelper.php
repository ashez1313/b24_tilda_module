<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Helper;

final class UserHelper
{
    /**
     * @return array<int, string>
     */
    public static function listActiveUsers(): array
    {
        $dbUsers = \Bitrix\Main\UserTable::getList([
            'select' => ['ID', 'NAME', 'LAST_NAME', 'SECOND_NAME'],
            'filter' => ['ACTIVE' => 'Y'],
            'order' => ['ID' => 'ASC'],
        ]);

        $result = [];
        while ($arUser = $dbUsers->fetch()) {
            $result[$arUser['ID']] = '[' . $arUser['ID'] . '] ' . $arUser['NAME'] . ' ' . $arUser['LAST_NAME'] . ' ' . $arUser['SECOND_NAME'];
        }

        return $result;
    }

    /**
     * @return int[]
     */
    public static function getAdminUserIds(): array
    {
        $dbUserGroups = \Bitrix\Main\UserGroupTable::getList(array(
            'filter' => ['GROUP_ID' => 1, 'USER.ACTIVE' => 'Y'],
            'select' => ['USER_ID'],
        ));

        $result = [];
        while ($arGroup = $dbUserGroups->fetch()) {
            $result[] = (int) $arGroup['USER_ID'];
        }
        return $result;
    }
}
