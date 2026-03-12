<?php

namespace App\DTOs;

/**
 * DTO для добавления видео в плейлист.
 */
class RkTubePlaylistVideoDTO
{
    public function __construct(
        public readonly int $playlistId,
        public readonly int $videoId,
        public readonly int $sortOrder = 0,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            playlistId: (int) ($data['playlist_id'] ?? 0),
            videoId: (int) ($data['video_id'] ?? 0),
            sortOrder: (int) ($data['sort_order'] ?? 0),
        );
    }
}
