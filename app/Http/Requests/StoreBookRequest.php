<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'isbn' => ['required','string','max:32','unique:books,isbn'],
            'title' => ['required','string','max:255'],
            'author' => ['required','string','max:255'],
            'genre' => ['nullable','string','max:100'],
            'publication_year' => ['nullable','integer','between:1901,2155'],
            'publisher' => ['nullable','string','max:255'],
            'pages' => ['nullable','integer','min:1','max:10000'],
            'cover_image' => ['nullable','url','max:1000'],
            'description' => ['nullable','string'],
            'available_copies' => ['required','integer','min:0'],
            'total_copies' => ['required','integer','min:0','gte:available_copies'],
            'synopsis' => ['nullable','string'],
            'file_url' => ['nullable','url','max:2048'],
        ];
    }
}
