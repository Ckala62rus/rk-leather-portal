<?php

namespace App\DTOs;

use App\Models\User;
use Illuminate\Http\UploadedFile;

/**
 * DTO загрузки медиафайла.
 *
 * Используется при загрузке изображений/файлов через MediaUploadController.
 */
class MediaUploadDTO
{
    public function __construct(
        public readonly UploadedFile $file,
        public readonly ?User $user = null,
    ) {}

    public static function fromUpload(UploadedFile $file, ?User $user = null): self
    {
        return new self(file: $file, user: $user);
    }
}
