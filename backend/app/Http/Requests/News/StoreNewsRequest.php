<?php

namespace App\Http\Requests\News;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request класс для валидации данных при создании новости
 * 
 * Содержит правила валидации для всех полей формы создания новости
 */
class StoreNewsRequest extends FormRequest
{
    /**
     * Определить, может ли пользователь выполнить этот запрос
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        // TODO: Добавить проверку прав доступа
        return true;
    }

    /**
     * Получить правила валидации для запроса
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'min:3'],
            'content' => ['required', 'string', 'min:10'],
            'preview_text' => ['nullable', 'string', 'max:250'],
            'category_id' => ['nullable', 'integer', 'exists:news_categories,id'],
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:news,slug'],
            'tags' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'is_important' => ['nullable', 'boolean'],
            'is_pinned' => ['nullable', 'boolean'],
            'allow_comments' => ['nullable', 'boolean'],
            'preview' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5120'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:10240'], // 10MB max
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:51200'], // 50MB max
            'videos' => ['nullable', 'array'],
            'videos.*' => ['file', 'mimes:mp4,webm,ogg,avi,mov', 'max:512000'], // 500MB
        ];
    }

    /**
     * Получить кастомные сообщения об ошибках валидации
     * 
     * @return array
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Заголовок новости обязателен для заполнения',
            'title.min' => 'Заголовок должен содержать минимум 3 символа',
            'title.max' => 'Заголовок не может быть длиннее 255 символов',
            'content.required' => 'Содержание новости обязательно для заполнения',
            'content.min' => 'Содержание должно содержать минимум 10 символов',
            'category_id.exists' => 'Выбранная категория не существует',
            'author_id.exists' => 'Выбранный автор не существует',
            'images.*.image' => 'Файл должен быть изображением',
            'images.*.max' => 'Размер изображения не должен превышать 5MB',
            'attachments.*.max' => 'Размер файла не должен превышать 10MB',
        ];
    }
}
