<?php

namespace Ashez1313\TildaIntegration\Domain\ValueObject\Tilda;

final class FormFileAttachment
{
    public function __construct(
        public readonly string $originalUrl,
        public readonly string $fileName,
        public readonly string $localPath,
    ) {}
}
