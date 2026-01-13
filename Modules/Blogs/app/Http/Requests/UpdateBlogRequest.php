<?php

namespace Modules\Blogs\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBlogRequest extends FormRequest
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
            'blog_name' => 'required|string|max:255',
            'description' => 'required|string|min:5',
            'author_id' => 'required|exists:users,id',
            'writer_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'tag' => 'nullable|string|max:255',
            'published_date' => 'nullable|date',
            'content' => 'nullable|string',
            'status' => 'nullable|integer|in:0,1',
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
            'blog_name.required' => 'The blog title is required.',
            'description.required' => 'The blog description is required.',
            'description.min' => 'The blog description must be at least 5 characters.',
            'author_id.required' => 'Please select an author.',
            'author_id.exists' => 'The selected author does not exist.',
            'writer_name.required' => 'The writer name is required.',
            'image.image' => 'The file must be an image.',
            'image.max' => 'The image size must not exceed 2MB.',
        ];
    }
}
