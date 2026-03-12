<?php

namespace App\DTOs;

/**
 * Data Transfer Object для новостей
 * 
 * Используется для передачи данных между слоями приложения
 * Обеспечивает типобезопасность и валидацию данных
 */
class NewsDTO
{
    /**
     * @param string $title Заголовок новости
     * @param string $content Содержание новости
     * @param string|null $previewText Краткое описание (превью)
     * @param int|null $categoryId ID категории
     * @param int|null $authorId ID автора
     * @param string|null $slug ЧПУ URL
     * @param string|null $tags Метки
     * @param bool|null $isPublished Опубликована ли новость
     * @param string|null $publishedAt Дата публикации
     * @param bool|null $isImportant Показывать значок NEW
     * @param bool|null $isPinned Закрепить в начале списка
     * @param bool|null $allowComments Разрешить комментарии
     * @param array|null $images Массив изображений
     * @param array|null $attachments Массив вложений
     */
    public function __construct(
        public readonly string $title,
        public readonly string $content,
        public readonly ?string $previewText = null,
        public readonly ?int $categoryId = null,
        public readonly ?int $authorId = null,
        public readonly ?string $slug = null,
        public readonly ?string $tags = null,
        public readonly ?bool $isPublished = true,
        public readonly ?string $publishedAt = null,
        public readonly ?bool $isImportant = false,
        public readonly ?bool $isPinned = false,
        public readonly ?bool $allowComments = true,
        public readonly ?array $images = null,
        public readonly ?array $attachments = null,
    ) {}

    /**
     * Создать DTO из массива данных
     * 
     * @param array $data Данные для создания DTO
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'] ?? '',
            content: $data['content'] ?? '',
            previewText: $data['preview_text'] ?? null,
            categoryId: $data['category_id'] ?? null,
            authorId: $data['author_id'] ?? null,
            slug: $data['slug'] ?? null,
            tags: $data['tags'] ?? null,
            isPublished: $data['is_published'] ?? true,
            publishedAt: $data['published_at'] ?? null,
            isImportant: $data['is_important'] ?? false,
            isPinned: $data['is_pinned'] ?? false,
            allowComments: $data['allow_comments'] ?? true,
            images: $data['images'] ?? null,
            attachments: $data['attachments'] ?? null,
        );
    }

    /**
     * Преобразовать DTO в массив
     * 
     * @return array
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'content' => $this->content,
            'preview_text' => $this->previewText,
            'category_id' => $this->categoryId,
            'author_id' => $this->authorId,
            'slug' => $this->slug,
            'tags' => $this->tags,
            'is_published' => $this->isPublished,
            'published_at' => $this->publishedAt,
            'is_important' => $this->isImportant,
            'is_pinned' => $this->isPinned,
            'allow_comments' => $this->allowComments,
            'images' => $this->images,
            'attachments' => $this->attachments,
        ];
    }
}
