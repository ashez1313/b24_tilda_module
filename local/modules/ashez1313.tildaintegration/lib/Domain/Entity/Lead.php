<?php

namespace Ashez1313\TildaIntegration\Domain\Entity;

use Ashez1313\TildaIntegration\Domain\ValueObject\Tilda\FormData;

final class Lead
{
    private function __construct(
        private string $title,
        private string $name,
        private ?string $phone,
        private ?string $email,
        private ?string $comments,
        private string $formId,
        private int $assignedUserId,
        private string $sourceId,
        private string $sourceDescription
    ) {
    }

    public static function fromTildaForm(
        FormData $formData,
        int $assignedUserId,
        string $sourceId,
        string $defaultName,
        string $subtitle,
        string $sourceDescription
    ): self {
        $title = self::buildTitle($formData, $subtitle);

        return new self(
            title: $title,
            name: $formData->name ?: $defaultName,
            phone: $formData->phone,
            email: $formData->email,
            comments: $formData->comments,
            formId: $formData->formId,
            assignedUserId: $assignedUserId,
            sourceId: $sourceId,
            sourceDescription: $sourceDescription
        );
    }

    private static function buildTitle(FormData $data, string $subtitle): string
    {
        $title = $subtitle;

        if ($data->name) {
            $title .= ": {$data->name}";
        }

        if ($data->phone) {
            $title .= " / {$data->phone}";
        }

        if ($data->email) {
            $title .= " / {$data->email}";
        }

        return $title;
    }

    public function toBitrixFields(): array
    {
        $fields = [
            'TITLE' => $this->title,
            'NAME' => $this->name,
            'STATUS_ID' => 'NEW',
            'SOURCE_ID' => $this->sourceId,
            'COMMENTS' => $this->comments,
            'SOURCE_DESCRIPTION' => $this->sourceDescription . ' ' . $this->formId,
            'OPENED' => 'Y',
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

    public function getSourceId(): string
    {
        return $this->sourceId;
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
