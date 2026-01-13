<?php

namespace Modules\Authors\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuthorRequest extends FormRequest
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
        $authorId = $this->route('author') ? $this->route('author')->id : $this->route('id');
        
        return [
            'name' => 'required|string|max:255',
            'tag' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:20',
            'email' => 'required|email|max:255|unique:authors,email,' . $authorId,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'linkedin_profile' => 'nullable|url|max:500',
            'website' => 'nullable|url|max:500',
            'books_published' => 'nullable|string',
            'achievements_recognition' => 'nullable|string',
            'published_works' => 'nullable|string',
            'bio' => 'nullable|string',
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
            'name.required' => 'The author name is required.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'photo.image' => 'The file must be an image.',
            'photo.max' => 'The photo size must not exceed 2MB.',
            'linkedin_profile.url' => 'Please enter a valid LinkedIn URL.',
            'website.url' => 'Please enter a valid website URL.',
        ];
    }
}
