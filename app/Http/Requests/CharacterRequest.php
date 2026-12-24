<?php

namespace App\Http\Requests;

class CharacterRequest extends ApiRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => [$this->presence(), 'string', 'max:255'],
            'description' => [$this->presence(), 'string', 'max:5000'],
            'book_ids' => ['sometimes', 'array', 'max:100'],
            'book_ids.*' => ['integer', 'distinct', 'exists:books,id'],
            'story_ids' => ['sometimes', 'array', 'max:100'],
            'story_ids.*' => ['integer', 'distinct', 'exists:stories,id'],
        ];
    }
}
