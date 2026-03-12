<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Model;

/**
 * Репозиторий загрузок медиа (редактор новостей, TinyMCE).
 */
interface MediaUploadRepositoryInterface extends BaseRepositoryInterface
{
    public function createUpload(array $data): Model;
}
