<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadVideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $isReel = $this->boolean('is_reel');
        $mediaType = $this->input('media_type', 'video');

        $rules = [
            'title' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:5000'],
            'visibility' => ['required', 'in:public,private,followers'],
            'sound_id' => ['nullable', 'exists:sounds,id'],
            'sound_title' => ['nullable', 'string', 'max:120'],
            'sound_stream_url' => ['nullable', 'string', 'max:2048'],
            'original_volume' => ['nullable', 'integer', 'min:0', 'max:200'],
            'sound_volume' => ['nullable', 'integer', 'min:0', 'max:200'],
            'monetization_enabled' => ['nullable', 'boolean'],
            'is_reel' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'string', 'max:500'],
        ];

        if ($isReel) {
            $rules['media_type'] = ['required', 'in:video,image,carousel'];

            if ($mediaType === 'video') {
                $rules['media'] = ['required', 'file', 'mimes:mp4,mov,webm', 'max:'.config('clipzy.upload.max_size_kb')];
            } else {
                $rules['media_items'] = ['required', 'array'];
                $rules['media_items.*'] = ['required', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'];

                if ($mediaType === 'carousel') {
                    $rules['media_items'] = ['required', 'array', 'min:2'];
                } else {
                    $rules['media_items'] = ['required', 'array', 'min:1', 'max:1'];
                }
            }
        } else {
            $rules['video'] = ['required', 'file', 'mimes:mp4,mov,webm', 'max:'.config('clipzy.upload.max_size_kb')];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'media_items.min' => 'Carica almeno :min foto per il carosello.',
            'media_items.max' => 'Per una singola foto, carica un solo file.',
            'media_items.*.image' => 'Ogni file deve essere un\'immagine valida.',
        ];
    }
}
