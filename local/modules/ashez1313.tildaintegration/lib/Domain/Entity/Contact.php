<?php

namespace Ashez1313\TildaIntegration\Domain\Entity;

use Ashez1313\TildaIntegration\Domain\ValueObject\Tilda\FormData;
use Ashez1313\TildaIntegration\Domain\Entity\Deal;

final class Contact
{
    private function __construct(
        private string $name,
        private ?string $phone,
        private ?string $email,
        private int $assignedUserId,
        private string $sourceId,
        private int $entityTypeId,
        private int $entityId
    ) {}

    public static function fromCreatedDeal(Deal $deal, int $dealId): self
    {
        return new self(
            name: $deal->getName(),
            phone: $deal->getPhone(),
            email: $deal->getEmail(),
            assignedUserId: $deal->getAssignedUserId(),
            sourceId: $deal->getSourceId(),
            entityTypeId: 2,
            entityId: $dealId
        );
    }

    public function toBitrixFields(): array
    {
        $fields = [
            'NAME' => $this->name,
            'OPENED' => 'Y',
            'SOURCE_ID' => $this->sourceId,
            'ASSIGNED_BY_ID' => $this->assignedUserId,
        ];

        if ($this->phone) {
            $fields['FM']['PHONE'] = [
                'n0' => [
                    'VALUE' => $this->phone,
                    'VALUE_TYPE' => 'WORK',
                ],
            ];
        }

        if ($this->email) {
            $fields['FM']['EMAIL'] = [
                'n0' => [
                    'VALUE' => $this->email,
                    'VALUE_TYPE' => 'WORK',
                ],
            ];
        }

        return $fields;
    }

    public function getAssignedUserId(): int
    {
        return $this->assignedUserId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }
}
