<?php

namespace Modules\Videos\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVideoRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'video_upload' => 'nullable|file|mimes:mp4,mov,avi,wmv,flv,mkv|max:51200', // 50MB max
            // SEO Fields
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The video title is required.',
            'video_url.url' => 'Please enter a valid video URL.',
            'video_upload.file' => 'The uploaded file must be a valid video.',
            'video_upload.mimes' => 'The video must be in one of the following formats: mp4, mov, avi, wmv, flv, mkv.',
            'video_upload.max' => 'The video size must not exceed 50MB.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->video_url && !$this->hasFile('video_upload')) {
                $validator->errors()->add('video', 'Please provide either a video URL or upload a video file.');
            }
        });
    }
}
