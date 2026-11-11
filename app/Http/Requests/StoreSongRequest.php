<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSongRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'min:5', 'max:255'],
            'audio' => ['required', 'file', 'mimes:mp3', 'max:8192'],
            'icon' => ['required', 'file', 'mimes:webp', 'max:1024'],
            'duration' => ['required', 'integer', 'min:5'],
            'lyrics' => ['nullable', 'array'],
            'lyrics.*.time' => ['required_with:lyrics', 'integer', 'min:0'],
            'lyrics.*.text' => ['required_with:lyrics', 'string', 'max:255'],
            'genres' => ['nullable', 'array'],
            'genres.*' => ['uuid'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The :attribute field is required.',
            'title.min' => ':Attribute must be longer than 5 characters.',
            'title.max' => ':Attribute must be shorter than 256 characters.',
            'audio.required' => 'The :attribute field is required.',
            'audio.file' => ':Attribute must be a valid file.',
            'audio.mimes' => ':Attribute must be an .mp3 file.',
            'audio.max' => ':Attribute must be shorter than 8MB',
            'icon.required' => 'The :attribute field is required.',
            'icon.file' => ':Attribute must be a valid file.',
            'icon.mimes' => ':Attribute must be a .webp file.',
            'icon.max' => ':Attribute must be shorter than 1MB.',
            'duration.required' => 'The :attribute field is required.',
            'duration.integer' => ':Attribute needs to be an integer.',
            'duration.min' => 'Song :attribute must be longer than 5 seconds.',
        ];
    }
}
