<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Helper;

use Bitrix\Main\Config\Option;

/**
 * Helper class for working with Bitrix options
 *
 * @package Ashez1313\TildaIntegration\Infrastructure\Helper
 */
class OptionHelper
{
    /**
     * @var string $moduleId
     */
    protected static string $moduleId = 'ashez1313.tildaintegration';

    /**
     * Возвращает значение опции модуля
     *
     * @param string $optionName Название опции
     * @param bool $multiple Если нужно получить множественное значение. выставляем true
     * @return string|string[]
     */
    public static function get(string $optionName, bool $multiple = false): string|array
    {
        $optionPrefix = str_replace('.', '_', static::$moduleId);
        $option = Option::get(static::$moduleId, "{$optionPrefix}_option_{$optionName}");
        return $multiple ? explode(',', $option) : $option;
    }

    /**
     * Задает значение опции модуля
     *
     * @param string $optionName
     * @param string|array $optionValue
     * @param bool $multiple true if multiple value is expected
     * @return void
     */
    public static function set(string $optionName, string|array $optionValue, bool $multiple = false): void
    {
        $value = $multiple === false ? $optionValue : implode(',', $optionValue);
        Option::set(static::$moduleId, $optionName, $value);
    }

    /**
     * Returns array of all options for the module
     *
     * @return array
     */
    public static function getModuleOptions(): array
    {
        return Option::getForModule(static::$moduleId) ?? [];
    }

    /**
     * ID модуля
     *
     * @return string
     */
    public static function getModuleId(): string
    {
        return static::$moduleId;
    }

    /**
     * Is module enabled in admin settings
     *
     * @return bool
     */
    public static function isModuleEnabled(): bool
    {
        return static::get('module_enabled') === 'Y';
    }
}
