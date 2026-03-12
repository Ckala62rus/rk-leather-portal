<?php

namespace App\Contracts;

use App\DTOs\MediaUploadDTO;

/**
 * Сервис загрузки медиа: сохранение файла, запись в БД, URL.
 */
interface MediaUploadServiceInterface
{
    /** Загрузить файл и вернуть массив [url, id, path]. */
    public function upload(MediaUploadDTO $dto): array;
}
