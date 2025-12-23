<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Repository;

use Ashez1313\TildaIntegration\Application\Repository\LeadRepositoryInterface;
use Ashez1313\TildaIntegration\Domain\Entity\Lead;
use Ashez1313\TildaIntegration\Infrastructure\Http\Exception\TildaFileNotAttachedException;
use Ashez1313\TildaIntegration\Infrastructure\Http\Exception\FailedToCreateCrmEntityException;
use Ashez1313\TildaIntegration\Infrastructure\Http\Exception\LocalFileNotFoundException;
use Bitrix\Main\Application;

final class BitrixLeadRepository implements LeadRepositoryInterface
{
    private const FILE_FIELD = 'UF_CRM_LEAD_TILDA_FILE_ATTACHMENT';

    public function save(Lead $lead): int
    {
        $leadEntity = new \CCrmLead(false);

        $fields = $lead->toBitrixFields();

        $leadId = $leadEntity->Add(
            $fields,
            $bUpdateSearch = true,
        );

        if ($leadId) {
            return $leadId;
        } else {
            throw new FailedToCreateCrmEntityException("Failed to create lead: " . $leadEntity->LAST_ERROR);
        }
    }

    public function attachTildaFormFile(int $leadId, string $localFilePath): bool
    {
        $absolutePath = Application::getDocumentRoot() . $localFilePath;

        if (!file_exists($absolutePath)) {
            throw new LocalFileNotFoundException('File not found: ' . $absolutePath);
        }

        $fileArray = \CFile::MakeFileArray($absolutePath);

        $leadEntity = new \CCrmLead(false);

        $fields = [
            self::FILE_FIELD => $fileArray
        ];

        $result = $leadEntity->Update(
            $leadId,
            $fields,
            false,
            ['ENABLE_USER_FIELD_CHECK' => true]
        );

        if (!$result) {
            throw new TildaFileNotAttachedException(
                "Failed to attach file to lead {$leadId}: " . $leadEntity->LAST_ERROR
            );
        }

        return true;
    }
}
