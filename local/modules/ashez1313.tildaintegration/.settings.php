<?php

use Ashez1313\TildaIntegration\Infrastructure\Helper\OptionHelper;
use Ashez1313\TildaIntegration\Infrastructure\Helper\UserHelper;
use Ashez1313\TildaIntegration\Infrastructure\Helper\ContainerHelper;

return [
    'services' => [
        'value' => [

            \Psr\Log\LoggerInterface::class => [
                'constructor' => static function () {
                    $handlers = [];

                    if (OptionHelper::get('enable_file_logging') === 'Y') {

                        $logDir = \Bitrix\Main\Application::getDocumentRoot() . OptionHelper::get('log_dir');
                        if (!is_dir($logDir)) {
                            mkdir($logDir, 0755, true);
                        }

                        $handlers[] = new \Ashez1313\TildaIntegration\Infrastructure\Logger\Handler\FileLogHandler(
                            OptionHelper::get('log_dir')
                        );
                    }

                    if (OptionHelper::get('enable_journal_logging') === 'Y') {
                        $handlers[] = new \Ashez1313\TildaIntegration\Infrastructure\Logger\Handler\JournalLogHandler(
                            'ashez1313.tildaintegration'
                        );
                    }

                    if (OptionHelper::get('enable_error_alerts') === 'Y') {
                        $handlers[] = new \Ashez1313\TildaIntegration\Infrastructure\Logger\Handler\ImAlertLogHandler(
                            UserHelper::getAdminUserIds()
                        );
                    }

                    return new \Ashez1313\TildaIntegration\Infrastructure\Logger\Logger($handlers);
                },
            ],

            /*
             * Form data extractor
             */
            \Ashez1313\TildaIntegration\Application\Service\FormDataExtractorInterface::class => [
                'className' => \Ashez1313\TildaIntegration\Infrastructure\Form\TildaFormExtractor::class,
            ],

            /*
             * Lead repository
             */
            \Ashez1313\TildaIntegration\Application\Repository\LeadRepositoryInterface::class => [
                'className' => \Ashez1313\TildaIntegration\Infrastructure\Repository\BitrixLeadRepository::class,
            ],

            /**
             * Deal repository
             */
            \Ashez1313\TildaIntegration\Application\Repository\DealRepositoryInterface::class => [
                'className' => \Ashez1313\TildaIntegration\Infrastructure\Repository\BitrixDealRepository::class,
            ],

            /**
             * Contact repository
             */
            \Ashez1313\TildaIntegration\Application\Repository\ContactRepositoryInterface::class => [
                'className' => \Ashez1313\TildaIntegration\Infrastructure\Repository\BitrixContactRepository::class,
            ],

            /**
             * Settings from options
             */
            \Ashez1313\TildaIntegration\Application\Settings\TildaCrmSettingsInterface::class => [
                'className' => \Ashez1313\TildaIntegration\Infrastructure\Settings\BitrixTildaCrmSettings::class
            ],

            /**
             * File uploader
             */
            \Ashez1313\TildaIntegration\Application\Service\FileUploaderInterface::class => [
                'className' => \Ashez1313\TildaIntegration\Infrastructure\Service\YandexDiskFileUploader::class,
            ],

            /*
             * UseCase Tilda Form webhook handler
             */
            \Ashez1313\TildaIntegration\Application\UseCase\HandleTildaFormWebhook\Handler::class => [
                'constructor' => static function () {
                    return new \Ashez1313\TildaIntegration\Application\UseCase\HandleTildaFormWebhook\Handler(
                        ContainerHelper::get(
                            \Ashez1313\TildaIntegration\Application\Repository\LeadRepositoryInterface::class
                        ),
                        ContainerHelper::get(
                            \Ashez1313\TildaIntegration\Application\Repository\DealRepositoryInterface::class
                        ),
                        ContainerHelper::get(
                            \Ashez1313\TildaIntegration\Application\Repository\ContactRepositoryInterface::class
                        ),
                        ContainerHelper::get(
                            \Ashez1313\TildaIntegration\Application\Settings\TildaCrmSettingsInterface::class
                        ),
                        ContainerHelper::get(
                            \Ashez1313\TildaIntegration\Application\Service\FileUploaderInterface::class
                        ),
                        ContainerHelper::get(\Psr\Log\LoggerInterface::class),
                    );
                },
            ],

            /**
             * Form webhook controller
             */
            \Ashez1313\TildaIntegration\Infrastructure\Http\TildaWebhookController::class => [
                'constructor' => static function () {
                    return new \Ashez1313\TildaIntegration\Infrastructure\Http\TildaWebhookController(
                        ContainerHelper::get(
                            \Ashez1313\TildaIntegration\Application\Service\FormDataExtractorInterface::class
                        ),
                        ContainerHelper::get(
                            \Ashez1313\TildaIntegration\Application\UseCase\HandleTildaFormWebhook\Handler::class
                        ),
                        ContainerHelper::get(
                            \Psr\Log\LoggerInterface::class
                        ),
                    );
                },
            ],

        ],

        'readonly' => true,
    ],
];

