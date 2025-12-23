<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Repository;

use Ashez1313\TildaIntegration\Application\Repository\DealRepositoryInterface;
use Ashez1313\TildaIntegration\Domain\Entity\Deal;
use Ashez1313\TildaIntegration\Infrastructure\Http\Exception\TildaFileNotAttachedException;
use Ashez1313\TildaIntegration\Infrastructure\Http\Exception\FailedToCreateCrmEntityException;
use Ashez1313\TildaIntegration\Infrastructure\Http\Exception\LocalFileNotFoundException;
use Bitrix\Main\Application;

final class BitrixDealRepository implements DealRepositoryInterface
{
    private const FILE_FIELD = 'UF_CRM_DEAL_TILDA_FILE_ATTACHMENT';
    public function save(Deal $deal): int
    {
        $dealEntity = new \CCrmDeal(false);

        $fields = $deal->toBitrixFields();

        $dealId = $dealEntity->Add(
            $fields,
            $bUpdateSearch = true,
        );

        if ($dealId) {
            return $dealId;
        } else {
            throw new FailedToCreateCrmEntityException("Failed to create deal: " . $dealEntity->LAST_ERROR);
        }
    }

    public function attachTildaFormFile(int $dealId, string $localFilePath): bool
    {
        $absolutePath = Application::getDocumentRoot() . $localFilePath;

        if (!file_exists($absolutePath)) {
            throw new LocalFileNotFoundException('File not found: ' . $absolutePath);
        }

        $fileArray = \CFile::MakeFileArray($absolutePath);

        $dealEntity = new \CCrmDeal(false);

        $fields = [
            self::FILE_FIELD => $fileArray,
        ];

        $result = $dealEntity->Update($dealId, $fields);

        if (!$result) {
            throw new TildaFileNotAttachedException(
                "Failed to attach file to lead {$dealId}: " . $dealEntity->LAST_ERROR
            );
        }

        return true;
    }
}
