<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Settings;

use Ashez1313\TildaIntegration\Application\Settings\TildaCrmSettingsInterface;
use Ashez1313\TildaIntegration\Infrastructure\Helper\OptionHelper;
use ashez1313\TildaIntegration\Domain\ValueObject\Crm\CrmEntityType;

final class BitrixTildaCrmSettings implements TildaCrmSettingsInterface
{
    public function isModuleActive(): bool
    {
        return OptionHelper::get('module_enabled') == 'Y';
    }
    public function entityType(): CrmEntityType
    {
        return CrmEntityType::from(
            OptionHelper::get('crm_entity_type')
        );
    }

    public function sourceId(): string
    {
        return OptionHelper::get('crm_source_id');
    }

    public function dealCategoryId(): int
    {
        return (int) OptionHelper::get('crm_deal_category_id');
    }

    public function defaultAssignedUserId(): int
    {
        return (int) OptionHelper::get('crm_default_assigned_by_id');
    }

    public function isYandexIntegrationEnabled(): bool
    {
        return OptionHelper::get('yandex_integration_enabled') == 'Y';
    }

    public function yandexOAuthToken(): string
    {
        return OptionHelper::get('yandex_oauth_token');
    }

    public function needsCreateContact(): bool
    {
        return OptionHelper::get('crm_needs_create_contact') == 'Y';
    }
}
