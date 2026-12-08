<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:5000'],
            'visibility' => ['required', 'in:public,private,followers'],
            'sound_id' => ['nullable', 'exists:sounds,id'],
            'sound_title' => ['nullable', 'string', 'max:120'],
            'monetization_enabled' => ['nullable', 'boolean'],
        ];
    }
}
