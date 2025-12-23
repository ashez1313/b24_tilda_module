<?php

namespace Ashez1313\TildaIntegration\Application\Service;

use Ashez1313\TildaIntegration\Domain\ValueObject\Tilda\FormFileAttachment;

interface FileUploaderInterface
{
    public function uploadFromTildaUrl(string $url): FormFileAttachment;
}
