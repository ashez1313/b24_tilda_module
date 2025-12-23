<?php

namespace Ashez1313\TildaIntegration\Application\Repository;

use Ashez1313\TildaIntegration\Domain\Entity\Lead;

interface LeadRepositoryInterface
{
    public function save(Lead $lead): int;

    public function attachTildaFormFile(int $leadId, string $localFilePath): bool;
}

