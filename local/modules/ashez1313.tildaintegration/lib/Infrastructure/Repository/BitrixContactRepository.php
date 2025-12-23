<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Repository;

use Ashez1313\TildaIntegration\Application\Repository\ContactRepositoryInterface;
use Ashez1313\TildaIntegration\Domain\Entity\Contact;
use Bitrix\Crm\Binding\DealContactTable;
use Bitrix\Crm\Binding\EntityBinding;

\Bitrix\Main\Loader::requireModule('crm');

final class BitrixContactRepository implements ContactRepositoryInterface
{
    public function save(Contact $contact): int
    {
        $contactEntity = new \CCrmContact(false);

        $fields = $contact->toBitrixFields();

        $contactId = $contactEntity->Add(
            $fields,
            $bUpdateSearch = true,
        );

        if ($contactId) {
            return $contactId;
        } else {
            throw new \Exception("Failed to create contact: " . $contactEntity->LAST_ERROR);
        }
    }

    public function existing(Contact $contact): ?int
    {
        if ($contact->getPhone()) {
            $id = $this->existingByPhone($contact->getPhone());
            if ($id) {
                return $id;
            }
        }

        if ($contact->getEmail()) {
            return $this->existingByEmail($contact->getEmail());
        }

        return null;
    }

    public function linkToDeal(int $contactId, int $dealId): void
    {
        DealContactTable::add([
            'DEAL_ID' => $dealId,
            'CONTACT_ID' => $contactId,
            'ROLE_ID' => 0,
            'IS_PRIMARY' => 'Y',
        ]);
    }

    private function existingByPhone(string $phone): int|null
    {
        $dbResult = \CCrmFieldMulti::GetList(
            ['ID' => 'asc'],
            [
                'ENTITY_ID' => 'CONTACT',
                '%VALUE' => $phone,
                'TYPE_ID' => 'PHONE',
            ]
        );

        $row = $dbResult->Fetch();

        return $row ? (int) $row['ELEMENT_ID'] : null;
    }

    private function existingByEmail(string $email): int|null
    {
        $dbResult = \CCrmFieldMulti::GetList(
            ['ID' => 'asc'],
            [
                'ENTITY_ID' => 'CONTACT',
                '%VALUE' => $email,
                'TYPE_ID' => 'EMAIL',
            ]
        );

        $row = $dbResult->Fetch();

        return $row ? (int) $row['ELEMENT_ID'] : null;
    }
}
