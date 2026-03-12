<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

/**
 * DTO обновления настроек портала (лого, фон).
 *
 * Используется при загрузке логотипа и/или фона сайта.
 */
class PortalSettingsUpdateDTO
{
    public function __construct(
        public readonly ?UploadedFile $logo = null,
        public readonly ?UploadedFile $background = null,
    ) {}

    public static function fromFiles(?UploadedFile $logo, ?UploadedFile $background): self
    {
        return new self(logo: $logo, background: $background);
    }
}
