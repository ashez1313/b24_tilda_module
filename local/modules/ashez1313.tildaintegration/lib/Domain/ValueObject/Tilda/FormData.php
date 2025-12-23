<?php

namespace Ashez1313\TildaIntegration\Domain\ValueObject\Tilda;

final class FormData
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $phone,
        public readonly ?string $email,
        public readonly ?string $comments,
        public readonly string $formId,
        public readonly string $fileUrl,
    ) {}
}
