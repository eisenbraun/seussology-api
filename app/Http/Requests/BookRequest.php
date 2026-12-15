<?php

namespace App\Http\Requests;

use App\Models\Book;

class BookRequest extends ApiRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => [$this->presence(), 'string', 'max:255'],
            'title_sort' => $this->isPartial() ? ['sometimes', 'string', 'max:255'] : ['nullable', 'string', 'max:255'],
            'year_published' => [$this->presence(), 'integer', 'between:1900,2100'],
            'description' => [$this->presence(), 'string', 'max:5000'],
            'book_cover' => ['sometimes', 'nullable', 'url', 'max:255'],
        ];
    }

    /**
     * Validated data, with title_sort derived from the title when a full write leaves it out.
     *
     * @return array<string, mixed>
     */
    public function bookData(): array
    {
        $data = $this->validated();

        if (! $this->isPartial() && empty($data['title_sort'])) {
            $data['title_sort'] = Book::sortTitle($data['title']);
        }

        return $data;
    }
}
