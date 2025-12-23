<?php

namespace Ashez1313\TildaIntegration\Application\UseCase\HandleTildaFormWebhook;

use Ashez1313\TildaIntegration\Domain\ValueObject\Tilda\FormData;

final class Command
{
    public function __construct(
        public readonly FormData $formData
    ) {}
}
