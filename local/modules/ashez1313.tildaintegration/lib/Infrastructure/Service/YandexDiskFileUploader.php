<?php

namespace Ashez1313\TildaIntegration\Infrastructure\Service;

use Ashez1313\TildaIntegration\Application\Exception\YandexTokenNotSetException;
use Ashez1313\TildaIntegration\Infrastructure\Http\Exception\YandexDiskLinkNotFoundException;
use Ashez1313\TildaIntegration\Application\Service\FileUploaderInterface;
use Ashez1313\TildaIntegration\Domain\ValueObject\Tilda\FormFileAttachment;
use Ashez1313\TildaIntegration\Infrastructure\Helper\OptionHelper;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Application;

final class YandexDiskFileUploader implements FileUploaderInterface
{
    private const DISK_API_URL = 'https://cloud-api.yandex.net/v1/disk/resources/download';
    private const DISK_FOLDER  = 'Tilda Publishing and Disk';

    public function uploadFromTildaUrl(string $url): FormFileAttachment
    {
        $token = OptionHelper::get('yandex_oauth_token');
        if (!$token) {
            throw new YandexTokenNotSetException();
        }

        $fileName = $this->extractFileName($url);
        $downloadUrl = $this->getDownloadHref($fileName, $token);
        $localPath = $this->downloadFile($downloadUrl, $fileName);

        return new FormFileAttachment(
            originalUrl: $url,
            fileName: $fileName,
            localPath: $localPath,
        );
    }

    private function extractFileName(string $url): string
    {
        return basename(parse_url($url, PHP_URL_PATH));
    }

    private function getDownloadHref(string $fileName, string $token): string
    {
        $client = new HttpClient();
        $client->setHeader('Authorization', 'OAuth ' . $token);

        $response = $client->get(self::DISK_API_URL . '?' . http_build_query([
            'path' => self::DISK_FOLDER . '/' . $fileName,
        ]));

        $data = json_decode($response, true);

        if (!isset($data['href'])) {
            throw new YandexDiskLinkNotFoundException('Yandex Disk download href not found');
        }

        return $data['href'];
    }

    private function downloadFile(string $href, string $fileName): string
    {
        $uploadDir = Application::getDocumentRoot() . '/upload/tilda_integration';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $targetPath = $uploadDir . '/' . $fileName;

        $client = new HttpClient();
        $fileContent = $client->get($href);

        file_put_contents($targetPath, $fileContent);

        return '/upload/tilda_integration/' . $fileName;
    }
}
