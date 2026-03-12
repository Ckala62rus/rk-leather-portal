<?php

namespace App\Repositories;

use App\Contracts\MediaUploadRepositoryInterface;
use App\Models\MediaUpload;
use Illuminate\Database\Eloquent\Model;

class MediaUploadRepository extends BaseRepository implements MediaUploadRepositoryInterface
{
    public function __construct()
    {
        $this->model = new MediaUpload();
    }

    public function createUpload(array $data): Model
    {
        return $this->create($data);
    }
}
