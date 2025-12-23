<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;
use Bitrix\Main\EventManager;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\SystemException;

// lang files
Loc::loadMessages(__FILE__);

/**
 * Main module class
 */
class ashez1313_tildaintegration extends CModule
{
    /** @var EventManager */
    private EventManager $eventManager;

    /** @var string */
    private string $baseDir;

    public function __construct()
    {
        $arModuleVersion = [];
        include(dirname(__FILE__) . "/version.php");

        $this->MODULE_ID = self::getModuleId();
        $this->MODULE_VERSION = $arModuleVersion["VERSION"];
        $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        $this->MODULE_NAME = Loc::getMessage("ASHEZ1313_TILDA_INTEGRATION_MODULE_NAME");
        $this->MODULE_DESCRIPTION = Loc::getMessage("ASHEZ1313_TILDA_INTEGRATION_MODULE_DESCRIPTION");

        $this->PARTNER_NAME = Loc::getMessage("ASHEZ1313_TILDA_INTEGRATION_PARTNER_NAME");
        $this->PARTNER_URI = Loc::getMessage("ASHEZ1313_TILDA_INTEGRATION_PARTNER_URI");

        $this->baseDir = Application::getDocumentRoot() . '/local/modules/' . self::getModuleId();
        $this->eventManager = EventManager::getInstance();
    }

    /**
     * @return string
     */
    public static function getModuleId()
    {
        return basename(dirname(__DIR__));
    }

    /**
     * @return bool
     */
    public function doInstall()
    {
        try {
            if (!$this->isD7Supported()) {
                throw new SystemException(Loc::getMessage("ASHEZ1313_TILDA_INTEGRATION_ERROR_D7_NOT_SUPPORTED"));
            }

            if (!$this->checkModules()) {
                throw new \Exception(Loc::getMessage('ASHEZ1313_TILDA_INTEGRATION_ERROR_MODULES'));
            }

            ModuleManager::registerModule($this->MODULE_ID);

            $this->InstallOptions();

            $this->InstallEvents();

            $this->InstallFiles();

        } catch (SystemException $e) {
            global $APPLICATION;
            $APPLICATION->ThrowException($e->getMessage());

            return false;
        }

        return true;
    }

    /**
     * @return bool
     */
    public function doUninstall()
    {
        try {
            $this->UnInstallEvents();

            $this->UninstallOptions();

            ModuleManager::unRegisterModule($this->MODULE_ID);

        } catch (Exception $e) {
            global $APPLICATION;
            $APPLICATION->ThrowException($e->getMessage());

            return false;
        }

        return true;
    }

    /**
     * @return bool
     */
    public function InstallEvents(): bool
    {
        Loader::includeModule($this->MODULE_ID);

        $this->eventManager->getInstance()->registerEventHandler(
            'main',
            "OnEventLogGetAuditTypes",
            $this->getModuleId(),
            '\\Ashez1313\\TildaIntegration\\EventHandler\\Main',
            'OnEventLogGetAuditTypes'
        );

        return true;
    }

    /**
     * @return bool
     */
    public function InstallFiles(): bool
    {
        CopyDirFiles(
            __DIR__ . '/files', // from
            Application::getDocumentRoot() . '/local', // to
            true, // rewrite
            true  // recursive
        );

        return true;
    }

    /**
     * @return bool
     */
    public function UnInstallEvents(): bool
    {
        Loader::includeModule($this->MODULE_ID);

        $this->eventManager->getInstance()->unRegisterEventHandler(
            'main',
            "OnEventLogGetAuditTypes",
            $this->getModuleId(),
            '\\Ashez1313\\TildaIntegration\\EventHandler\\Main',
            'OnEventLogGetAuditTypes'
        );

        return true;
    }

    /**
     * Выставить настройки по умолчанию
     *
     * @return bool
     */
    public function InstallOptions(): bool
    {
        $moduleId = self::getModuleId();

        $arDefaultOptions = [];

        if (file_exists($this->baseDir . "/config/default_options.php"))
            include($this->baseDir . "/config/default_options.php");

        print_r($arDefaultOptions);

        if (is_array($arDefaultOptions) && count($arDefaultOptions) > 0) {
            foreach ($arDefaultOptions as $option => $value) {
                if (Option::get($moduleId, $option) == "") {
                    Option::set(
                        $moduleId,
                        $option,
                        is_array($value) ? implode(",", $value) : $value
                    );
                }
            }

            unset($arDefaultOptions);
            return true;
        }

        unset($arDefaultOptions);
        return false;
    }

    /**
     * @return void
     * @throws ArgumentNullException
     */
    public function UninstallOptions()
    {
        Option::delete($this->MODULE_ID);
    }

    /**
     * @return bool
     */
    public function isD7Supported(): bool
    {
        return version_compare(
            ModuleManager::getVersion("main"),
            "14.00.00"
        );
    }

    /**
     * @return bool
     */
    public function checkModules(): bool
    {
        $arRequiredModules = [];

        if (file_exists($this->baseDir . "/config/required_modules.php"))
            include($this->baseDir . "/config/required_modules.php");

        if (is_array($arRequiredModules) && count($arRequiredModules) > 0) {
            foreach ($arRequiredModules as $module) {
                if (!Loader::includeModule($module)) {
                    unset($arRequiredModules);
                    return false;
                }
            }
        }

        unset($arRequiredModules);
        return true;
    }
}
