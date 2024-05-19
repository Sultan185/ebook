<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class CreatBookRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'description' => 'required|string',
            'language' => 'nullable|string',
            'publication_year' => 'nullable|integer',
            'author_id' => 'required|string',
            'category_id' => 'required|string',
            'pdf' => 'required|mimes:pdf,doc,docx|max:2048',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

    }
}
