<?php

namespace Ashez1313\TildaIntegration\Application\Repository;

use Ashez1313\TildaIntegration\Domain\Entity\Contact;

interface ContactRepositoryInterface
{
    public function save(Contact $contact): int;
    public function existing(Contact $contact): int|null;
    public function linkToDeal(int $contactId, int $dealId): void;
}

