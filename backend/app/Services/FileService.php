<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Сервис для работы с файлами через Spatie Media Library
 * 
 * Обеспечивает загрузку, хранение и управление файлами документов
 */
class FileService
{
    /**
     * Загрузить файл для документа
     * 
     * @param Document $document Документ
     * @param UploadedFile $file Загружаемый файл
     * @param string $collection Название коллекции медиа
     * @return void
     */
    public function attachFileToDocument(Document $document, UploadedFile $file, string $collection = 'files'): void
    {
        try {
            $document->addMedia($file)
                ->usingName($file->getClientOriginalName())
                ->usingFileName(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension())
                ->toMediaCollection($collection);
            
            Log::info('Файл прикреплен к документу', [
                'document_id' => $document->id,
                'file_name' => $file->getClientOriginalName()
            ]);
        } catch (\Exception $e) {
            Log::error('Ошибка при загрузке файла', [
                'error' => $e->getMessage(),
                'document_id' => $document->id
            ]);
            throw $e;
        }
    }

    /**
     * Удалить файл из документа
     * 
     * @param Document $document Документ
     * @param int $mediaId ID медиа файла
     * @return void
     */
    public function detachFileFromDocument(Document $document, int $mediaId): void
    {
        try {
            $media = $document->getMedia()->where('id', $mediaId)->first();
            if ($media) {
                $media->delete();
            }
        } catch (\Exception $e) {
            Log::error('Ошибка при удалении файла', [
                'error' => $e->getMessage(),
                'document_id' => $document->id,
                'media_id' => $mediaId
            ]);
            throw $e;
        }
    }

    /**
     * Получить все файлы документа
     * 
     * @param Document $document Документ
     * @param string $collection Название коллекции
     * @return \Illuminate\Support\Collection
     */
    public function getDocumentFiles(Document $document, string $collection = 'files')
    {
        return $document->getMedia($collection);
    }
}
