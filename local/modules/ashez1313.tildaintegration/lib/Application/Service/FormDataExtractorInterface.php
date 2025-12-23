<?php

namespace Ashez1313\TildaIntegration\Application\Service;

use Ashez1313\TildaIntegration\Domain\ValueObject\Tilda\FormData;
use Ashez1313\TildaIntegration\Domain\ValueObject\Tilda\FormFileAttachment;

interface FormDataExtractorInterface
{
    public function extract(array $payload): FormData;
}
