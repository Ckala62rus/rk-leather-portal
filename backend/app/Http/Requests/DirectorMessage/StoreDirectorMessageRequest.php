<?php

namespace App\Http\Requests\DirectorMessage;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request класс для валидации данных при отправке сообщения директору
 */
class StoreDirectorMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Анонимная отправка разрешена
    }

    public function rules(): array
    {
        return [
            'topic' => ['required', 'string', 'in:suggestion,complaint,question,thanks,other'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'topic.required' => 'Необходимо выбрать тему сообщения',
            'topic.in' => 'Выбрана недопустимая тема сообщения',
            'message.required' => 'Текст сообщения обязателен для заполнения',
            'message.min' => 'Текст сообщения должен содержать минимум 10 символов',
            'message.max' => 'Текст сообщения не может быть длиннее 2000 символов',
            'email.email' => 'Некорректный формат email адреса',
        ];
    }
}
