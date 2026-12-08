<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'body' => ['nullable', 'string', 'max:1000'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
            'type' => ['nullable', 'in:text,gif,sticker'],
            'gif_url' => ['nullable', 'string', 'max:500'],
            'gif_width' => ['nullable', 'string', 'max:10'],
        ];
    }
}
