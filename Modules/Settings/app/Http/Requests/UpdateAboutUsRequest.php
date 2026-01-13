<?php

namespace Modules\Settings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutUsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'about_title' => 'nullable|string|max:255',
            'about_content' => 'nullable|string',
            'mission_statement' => 'nullable|string',
            'vision_statement' => 'nullable|string',

            'about_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            // SEO Meta Tags
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'contact_email.email' => 'Please enter a valid email address.',
            'support_email.email' => 'Please enter a valid support email address.',
            'about_image.image' => 'About image must be an image file.',
            'about_image.max' => 'About image must not exceed 2MB.',
        ];
    }
}
