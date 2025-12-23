<?php

namespace Ashez1313\TildaIntegration\Application\UseCase\HandleTildaFormWebhook;

use Ashez1313\TildaIntegration\Application\Exception\ModuleDisabledException;
use Ashez1313\TildaIntegration\Application\Repository\LeadRepositoryInterface;
use Ashez1313\TildaIntegration\Application\Repository\DealRepositoryInterface;
use Ashez1313\TildaIntegration\Application\Repository\ContactRepositoryInterface;
use Ashez1313\TildaIntegration\Application\Service\FileUploaderInterface;
use Ashez1313\TildaIntegration\Application\Settings\TildaCrmSettingsInterface;
use Ashez1313\TildaIntegration\Domain\Entity\Lead;
use Ashez1313\TildaIntegration\Domain\Entity\Deal;
use Ashez1313\TildaIntegration\Domain\Entity\Contact;
use Ashez1313\TildaIntegration\Domain\ValueObject\Crm\CrmEntityType;
use Psr\Log\LoggerInterface;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

final class Handler
{
    public function __construct(
        private LeadRepositoryInterface $leadRepository,
        private DealRepositoryInterface $dealRepository,
        private ContactRepositoryInterface $contactRepository,
        private TildaCrmSettingsInterface $settings,
        private FileUploaderInterface $fileUploader,
        private LoggerInterface $logger,
    ) {
    }

    public function handle(Command $command): int
    {
        if (!$this->settings->isModuleActive()) {
            throw new ModuleDisabledException();
        }

        $entityId = match ($this->settings->entityType()) {
            CrmEntityType::LEAD => $this->handleLead($command),
            CrmEntityType::DEAL => $this->handleDeal($command),
        };

        return $entityId;
    }

    private function handleLead(Command $command): int
    {
        $lead = Lead::fromTildaForm(
            $command->formData,
            $this->settings->defaultAssignedUserId(),
            $this->settings->sourceId(),
            Loc::getMessage('ASHEZ1313_TILDAINTEGRATION_CRM_ENTITY_LEAD_DEFAULT_TITLE'),
            Loc::getMessage('ASHEZ1313_TILDAINTEGRATION_CRM_ENTITY_LEAD_SUBTITLE'),
            Loc::getMessage('ASHEZ1313_TILDAINTEGRATION_CRM_ENTITY_LEAD_SOURCE_DESCRIPTION')
        );

        $id = $this->leadRepository->save($lead);

        $this->logger->info('LEAD_CREATED', [
            'lead_id' => $id,
            'form_id' => $command->formData->formId,
        ]);

        if ($this->settings->isYandexIntegrationEnabled() && $command->formData->fileUrl) {
            $attachment = $this->fileUploader->uploadFromTildaUrl(
                $command->formData->fileUrl
            );

            $this->leadRepository->attachTildaFormFile(
                $id,
                $attachment->localPath
            );

            $this->logger->info('LEAD_FILE_ATTACHED', [
                'lead_id' => $id,
                'file' => $attachment->fileName,
            ]);
        }

        return $id;
    }

    private function handleDeal(Command $command): int
    {
        $deal = Deal::fromTildaForm(
            $command->formData,
            $this->settings->defaultAssignedUserId(),
            $this->settings->sourceId(),
            $this->settings->dealCategoryId(),
            Loc::getMessage('ASHEZ1313_TILDAINTEGRATION_CRM_ENTITY_DEAL_DEFAULT_TITLE'),
            Loc::getMessage('ASHEZ1313_TILDAINTEGRATION_CRM_ENTITY_DEAL_SUBTITLE'),
            Loc::getMessage('ASHEZ1313_TILDAINTEGRATION_CRM_ENTITY_DEAL_SOURCE_DESCRIPTION')
        );

        $id = $this->dealRepository->save($deal);

        $this->logger->info('DEAL_CREATED', [
            'deal_id' => $id,
            'form_id' => $command->formData->formId,
        ]);

        if ($this->settings->isYandexIntegrationEnabled() && $command->formData->fileUrl) {
            $attachment = $this->fileUploader->uploadFromTildaUrl(
                $command->formData->fileUrl
            );

            $this->dealRepository->attachTildaFormFile(
                $id,
                $attachment->localPath
            );

            $this->logger->info('LEAD_FILE_ATTACHED', [
                'lead_id' => $id,
                'file' => $attachment->fileName,
            ]);
        }

        if ($this->settings->needsCreateContact()) {
            $contact = Contact::fromCreatedDeal($deal, $id);

            $contactId = $this->contactRepository->existing($contact)
                ?? $this->contactRepository->save($contact);

            $this->contactRepository->linkToDeal($contactId, $id);

            $this->logger->info('CONTACT_LINKED_TO_DEAL', [
                'contact_id' => $contactId,
                'deal_id' => $id,
            ]);
        }

        return $id;
    }
}
