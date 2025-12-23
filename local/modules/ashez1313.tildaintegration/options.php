<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\HttpApplication;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__FILE__);

$request = HttpApplication::getInstance()
    ->getContext()
    ->getRequest();

$module_id = htmlspecialcharsbx($request["mid"] != "" ? $request["mid"] : $request["id"]);

$POST_RIGHT = $APPLICATION->GetGroupRight($module_id);
if ($POST_RIGHT < "S") {
    $APPLICATION->AuthForm(Loc::getMessage("ACCESS_DENIED"));
}

\Bitrix\Main\Loader::includeModule($module_id);

$arActiveUsers = \Ashez1313\TildaIntegration\Infrastructure\Helper\UserHelper::listActiveUsers();
$arCRMEntityTypes = \Ashez1313\TildaIntegration\Infrastructure\Helper\CrmHelper::listEntityTypes();
$arCRMDealCategories = \Ashez1313\TildaIntegration\Infrastructure\Helper\CrmHelper::listDealCategories();
$arCRMSources = \Ashez1313\TildaIntegration\Infrastructure\Helper\CrmHelper::listSources();

$aTabs = [
    [
        "DIV" => "edit-1",
        "TAB" => Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_TAB_MAIN"),
        "TITLE" => Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_TAB_MAIN"),
        "OPTIONS" => [
            Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_SECTION_GENERAL"),
            [
                "ashez1313_tildaintegration_option_module_enabled",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_MODULE_ENABLED"),
                "N",
                ["checkbox"]
            ],
            Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_SECTION_CRM"),
            [
                "ashez1313_tildaintegration_option_crm_default_assigned_by_id",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_CRM_DEFAULT_ASSIGNED_BY_ID"),
                "",
                ["selectbox", $arActiveUsers ?? []]
            ],
            [
                "ashez1313_tildaintegration_option_crm_source_id",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_CRM_SOURCE_ID"),
                "",
                ["selectbox", $arCRMSources ?? []]
            ],
            [
                "ashez1313_tildaintegration_option_crm_entity_type",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_CRM_ENTITY_TYPE"),
                "",
                ["selectbox", $arCRMEntityTypes ?? []]
            ],
            [
                "ashez1313_tildaintegration_option_crm_deal_category_id",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_CRM_DEAL_CATEGORY_ID"),
                "",
                ["selectbox", $arCRMDealCategories ?? []]
            ],
            [
                "ashez1313_tildaintegration_option_crm_needs_create_contact",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_CRM_NEEDS_CREATE_CONTACT"),
                "",
                ["checkbox"]
            ],
            Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_SECTION_YANDEX_DISK"),
            [
                "ashez1313_tildaintegration_option_yandex_integration_enabled",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_YANDEX_INTEGRATION_ENABLED"),
                "",
                ["checkbox"]
            ],
            [
                "ashez1313_tildaintegration_option_yandex_oauth_token",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_YANDEX_OAUTH_TOKEN"),
                "",
                ["password", 40, 1]
            ],
            Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_SECTION_LOGGING"),
            [
                "ashez1313_tildaintegration_option_enable_file_logging",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_ENABLE_FILE_LOGGING"),
                "N",
                ["checkbox"]
            ],
            [
                "ashez1313_tildaintegration_option_log_dir",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_LOG_DIR"),
                "",
                ["text", 40, 1]
            ],
            [
                "ashez1313_tildaintegration_option_enable_database_logging",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_ENABLE_DATABASE_LOGGING"),
                "N",
                ["checkbox"]
            ],
            [
                "ashez1313_tildaintegration_option_enable_error_alerts",
                Loc::getMessage("ASHEZ1313_TILDAINTEGRATION_OPTION_ENABLE_ERROR_ALERTS"),
                "N",
                ["checkbox"]
            ],
        ]
    ],
    [
        "DIV" => "edit2",
        "TAB" => Loc::getMessage("MAIN_TAB_RIGHTS"),
        "TITLE" => Loc::getMessage("MAIN_TAB_TITLE_RIGHTS")
    ]
];

if ($request->isPost() && check_bitrix_sessid()) {
    foreach ($aTabs as $aTab) {
        foreach ($aTab["OPTIONS"] as $arOption) {
            if (!is_array($arOption)) {
                continue;
            }
            if ($request["Submit"]) {
                $optionValue = $request->getPost($arOption[0]);

                $type = $arOption[3][0] ?? "";

                if ($type == "" || $type == "statichtml") {
                    continue;
                }

                if ($type == "password") {
                    if ($optionValue == '') {
                        continue;
                    }
                }

                Option::set(
                    $module_id,
                    $arOption[0],
                    is_array($optionValue) ? implode(",", $optionValue) : $optionValue
                );
            }
            if ($request["default"]) {
                Option::set($module_id, $arOption[0], $arOption[2]);
            }
        }
    }
}

$tabControl = new CAdminTabControl(
    "tabControl",
    $aTabs
);

$tabControl->Begin();
?>
<form action="<? echo ($APPLICATION->GetCurPage()); ?>?mid=<? echo ($module_id); ?>&lang=<? echo (LANG); ?>" method="post">
    <? foreach ($aTabs as $aTab) {
        if ($aTab["OPTIONS"]) {
            $tabControl->BeginNextTab();
            __AdmSettingsDrawList($module_id, $aTab["OPTIONS"]);
        }
    }
    $tabControl->BeginNextTab();
    require_once $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/admin/group_rights.php";
    $tabControl->Buttons();
    echo (bitrix_sessid_post());
    ?>
    <input
      class="
        adm-btn-save
      "
     type="submit" name="Submit" value="Применить" />
    <input type="submit" name="default" value="По умолчанию" />
</form>
<?php

$tabControl->End();
