<?php

namespace App\Services;

use App\Contracts\MediaUploadRepositoryInterface;
use App\Contracts\MediaUploadServiceInterface;
use App\DTOs\MediaUploadDTO;

class MediaUploadService implements MediaUploadServiceInterface
{
    public function __construct(
        private readonly MediaUploadRepositoryInterface $mediaUploadRepository
    ) {}

    public function upload(MediaUploadDTO $dto): array
    {
        $upload = $this->mediaUploadRepository->createUpload([
            'user_id' => $dto->user?->id,
        ]);

        $media = $upload->addMedia($dto->file)->toMediaCollection('uploads');

        return [
            'url' => $media->getUrl(),
            'mime_type' => $media->mime_type,
            'extension' => $media->extension,
            'name' => $media->name,
            'id' => $media->id,
        ];
    }
}
