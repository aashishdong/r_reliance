<?php

namespace Modules\Books\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $bookId = $this->route('book');
        
        return [
            'book_name' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'class' => 'required|string|max:50',
            'subject' => 'required|string|max:100',
            'isbn' => 'nullable|string|max:50|unique:books,isbn,' . $bookId,
            'publication_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'curriculum_alignment' => 'nullable|string',
            'key_features' => 'nullable|string',
            'language' => 'nullable|string|max:100',
            'total_pages' => 'nullable|integer|min:1',
            'cover_image.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'book_name.required' => 'Book name is required.',
            'author_id.required' => 'Please select an author.',
            'author_id.exists' => 'Selected author does not exist.',
            'class.required' => 'Class is required.',
            'subject.required' => 'Subject is required.',
            'isbn.unique' => 'This ISBN already exists.',
            'cover_image.*.image' => 'Cover image must be an image file.',
            'cover_image.*.max' => 'Cover image must not exceed 2MB.',
        ];
    }
}
