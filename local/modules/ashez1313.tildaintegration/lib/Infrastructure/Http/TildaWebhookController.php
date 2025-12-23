<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Http;

use Ashez1313\TildaIntegration\Application\UseCase\HandleTildaFormWebhook\Command;
use Ashez1313\TildaIntegration\Application\UseCase\HandleTildaFormWebhook\Handler;
use Ashez1313\TildaIntegration\Application\Service\FormDataExtractorInterface;
use Ashez1313\TildaIntegration\Infrastructure\Http\Exception\MethodNotAllowedException;
use Bitrix\Main\HttpRequest;
use Psr\Log\LoggerInterface;

final class TildaWebhookController
{
    public function __construct(
        private FormDataExtractorInterface $extractor,
        private Handler $handler,
        private LoggerInterface $logger
    ) {}

    public function __invoke(HttpRequest $request): void
    {
        if (!$request->isPost()) {
            throw new MethodNotAllowedException('Method not allowed!');
        }

        $payload = $request->getPostList()->getValues();

        $formData = $this->extractor->extract($payload);

        // echo json_encode($formData);

        $command = new Command($formData);

        $this->handler->handle($command);
    }
}
