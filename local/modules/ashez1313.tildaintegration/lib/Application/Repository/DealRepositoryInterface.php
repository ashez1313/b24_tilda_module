<?php

namespace Ashez1313\TildaIntegration\Application\Repository;

use Ashez1313\TildaIntegration\Domain\Entity\Deal;

interface DealRepositoryInterface
{
    public function save(Deal $lead): int;

    public function attachTildaFormFile(int $dealId, string $localFilePath): bool;
}

