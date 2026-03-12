<?php

namespace App\Contracts;

use App\DTOs\PortalSettingsUpdateDTO;

/**
 * Сервис настроек портала (лого, фон).
 *
 * Отдаёт URL для шапки и фона body. Обновление через загрузку файлов.
 */
interface PortalSettingServiceInterface
{
    public function getLogoUrl(): ?string;

    public function getBackgroundUrl(): ?string;

    /** Заменить лого и/или фон загруженными файлами. */
    public function updateSettings(PortalSettingsUpdateDTO $dto): void;

    /** Удалить логотип. После удаления отображается дефолтный /images/logo.svg */
    public function deleteLogo(): void;

    /** Удалить фон. После удаления отображается дефолтный /images/background.jpg */
    public function deleteBackground(): void;
}
