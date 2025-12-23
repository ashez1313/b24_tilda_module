<?php

namespace Ashez1313\TildaIntegration\Application\Settings;

use Ashez1313\TildaIntegration\Domain\ValueObject\Crm\CrmEntityType;

interface TildaCrmSettingsInterface
{
    public function isModuleActive(): bool;
    public function entityType(): CrmEntityType;
    public function sourceId(): string;
    public function dealCategoryId(): int;
    public function defaultAssignedUserId(): int;
    public function isYandexIntegrationEnabled(): bool;
    public function yandexOAuthToken(): string;
    public function needsCreateContact(): bool;
}
