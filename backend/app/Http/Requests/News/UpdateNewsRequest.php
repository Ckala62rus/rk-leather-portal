<?php

namespace App\Http\Requests\News;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $newsId = $this->route('news');

        return [
            'title' => ['required', 'string', 'max:255', 'min:3'],
            'content' => ['required', 'string', 'min:10'],
            'preview_text' => ['nullable', 'string', 'max:250'],
            'category_id' => ['nullable', 'integer', 'exists:news_categories,id'],
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('news', 'slug')->ignore($newsId)],
            'tags' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'is_important' => ['nullable', 'boolean'],
            'is_pinned' => ['nullable', 'boolean'],
            'allow_comments' => ['nullable', 'boolean'],
            'preview' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5120'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:10240'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:51200'],
            'videos' => ['nullable', 'array'],
            'videos.*' => ['file', 'mimes:mp4,webm,ogg,avi,mov', 'max:512000'],
            'existing_videos' => ['nullable', 'array'],
            'existing_videos.*' => ['integer', 'exists:media,id'],
            'video_order' => ['nullable', 'array'],
            'video_order.*' => ['integer', 'exists:media,id'],
        ];
    }
}
