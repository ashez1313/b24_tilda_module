<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

class TildaFormHandlerComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        if (!\Bitrix\Main\Loader::includeModule('ashez1313.tildaintegration')) {
            http_response_code(500);
            return;
        }

        $locator = \Bitrix\Main\DI\ServiceLocator::getInstance();
        $logger  = $locator->get(Psr\Log\LoggerInterface::class);

        try {
            $request = \Bitrix\Main\Context::getCurrent()->getRequest();

            $controller = $locator->get(
                \Ashez1313\TildaIntegration\Infrastructure\Http\TildaWebhookController::class
            );

            $controller($request);

            http_response_code(200);
            echo 'OK';

        } catch (\Ashez1313\TildaIntegration\Infrastructure\Http\Exception\HttpException $e) {

            $logger->warning('HTTP_ERROR', [
                'status' => $e->getStatusCode(),
                'message' => $e->getMessage(),
            ]);

            http_response_code($e->getStatusCode());
            echo $e->getMessage();

        } catch (\Ashez1313\TildaIntegration\Application\Exception\ApplicationException $e) {

            $logger->error('APPLICATION_ERROR', [
                'message' => $e->getMessage(),
            ]);

            http_response_code($e->getStatusCode());
            echo $e->getMessage();

        } catch (\Throwable $e) {

            $logger->critical('UNEXPECTED_ERROR', [
                'exception' => $e,
            ]);

            http_response_code(500);
            echo 'Internal server error';
        } finally {
            die();
        }
    }
}
