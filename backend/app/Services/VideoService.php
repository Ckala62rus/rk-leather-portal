<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Сервис для работы с видео через MinIO
 * 
 * Обеспечивает загрузку, конвертацию и хранение видео файлов
 */
class VideoService
{
    private string $bucket;

    public function __construct()
    {
        $this->bucket = env('MINIO_BUCKET', 'portal-files');
    }

    /**
     * Загрузить видео в MinIO
     * 
     * @param UploadedFile $file Видео файл
     * @param string $folder Папка для сохранения
     * @return array Информация о загруженном видео
     */
    public function uploadVideo(UploadedFile $file, string $folder = 'videos'): array
    {
        try {
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = "{$folder}/{$fileName}";
            
            // Загружаем оригинальный файл в MinIO
            Storage::disk('minio')->put($path, file_get_contents($file->getRealPath()));
            
            // TODO: Конвертация видео через FFmpeg в HLS формат для лучшей перемотки
            // $this->convertToHLS($path);
            
            $url = Storage::disk('minio')->url($path);
            
            Log::info('Видео загружено в MinIO', [
                'path' => $path,
                'url' => $url
            ]);
            
            return [
                'path' => $path,
                'url' => $url,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];
        } catch (\Exception $e) {
            Log::error('Ошибка при загрузке видео', [
                'error' => $e->getMessage(),
                'file_name' => $file->getClientOriginalName()
            ]);
            throw $e;
        }
    }

    /**
     * Конвертировать видео в HLS формат
     * 
     * @param string $videoPath Путь к видео в MinIO
     * @return void
     */
    private function convertToHLS(string $videoPath): void
    {
        // TODO: Реализовать конвертацию через FFmpeg
        // 1. Скачать видео из MinIO во временную папку
        // 2. Конвертировать через FFmpeg в HLS (m3u8 + ts сегменты)
        // 3. Загрузить конвертированные файлы обратно в MinIO
        // 4. Удалить временные файлы
    }

    /**
     * Получить список всех видео из архива
     * 
     * @param string $folder Папка для поиска
     * @return array Список видео
     */
    public function getVideoList(string $folder = 'videos'): array
    {
        try {
            $files = Storage::disk('minio')->files($folder);
            
            $videos = [];
            foreach ($files as $file) {
                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($extension, ['mp4', 'avi', 'mov', 'mkv', 'webm'])) {
                    $videos[] = [
                        'path' => $file,
                        'url' => Storage::disk('minio')->url($file),
                        'name' => basename($file),
                        'size' => Storage::disk('minio')->size($file),
                    ];
                }
            }
            
            return $videos;
        } catch (\Exception $e) {
            Log::error('Ошибка при получении списка видео', [
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Удалить видео из MinIO
     * 
     * @param string $path Путь к видео
     * @return bool Результат удаления
     */
    public function deleteVideo(string $path): bool
    {
        try {
            return Storage::disk('minio')->delete($path);
        } catch (\Exception $e) {
            Log::error('Ошибка при удалении видео', [
                'error' => $e->getMessage(),
                'path' => $path
            ]);
            return false;
        }
    }
}
