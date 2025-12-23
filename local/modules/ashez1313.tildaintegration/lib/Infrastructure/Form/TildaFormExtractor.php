<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Form;

use Ashez1313\TildaIntegration\Domain\ValueObject\Tilda\FormData;
use Ashez1313\TildaIntegration\Domain\ValueObject\Tilda\FormFileAttachment;
use Ashez1313\TildaIntegration\Application\Service\FormDataExtractorInterface;

final class TildaFormExtractor implements FormDataExtractorInterface
{
    public function extract(array $payload): FormData
    {
        return new FormData(
            name: mb_substr(strip_tags($payload['name']), 0, 255),
            phone: preg_replace('/[^\d\+]/', '', $payload['phone']),
            email: filter_var($payload['email'], FILTER_VALIDATE_EMAIL),
            comments: mb_substr(strip_tags($payload['comments']), 0, 1000),
            formId: $payload['formId'],
            fileUrl: $payload['file'],
        );
    }
}
