<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\MediaUploadServiceInterface;
use App\DTOs\MediaUploadDTO;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaUploadController extends Controller
{
    public function __construct(
        private readonly MediaUploadServiceInterface $mediaUploadService
    ) {}

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:51200'], // 50MB
        ]);

        $dto = MediaUploadDTO::fromUpload($request->file('file'), $request->user());
        $result = $this->mediaUploadService->upload($dto);

        return response()->json($result);
    }
}
